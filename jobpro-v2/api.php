<?php
// JobPro v2 REST API. Kullanım: api.php?r=/summary  (X-Api-Key başlığı veya giriş çerezi)
// Bluehost'ta .htaccess ile /api/summary biçimi de çalışır.
declare(strict_types=1);
require __DIR__ . '/lib.php';
date_default_timezone_set('America/Toronto');

function jp_json($obj, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store'); // ana ekran toplamları bayat gelmesin
    echo json_encode($obj, JSON_UNESCAPED_UNICODE);
    exit;
}

// İlk kurulum: admin anahtarı yoksa üret, .api_key_admin dosyasına yaz
function jp_ensure_admin_key(): void {
    if (jp_one('SELECT 1 x FROM jp2_api_keys WHERE full_access=1')) return;
    $key = 'jp_' . rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '=');
    jp_run('INSERT INTO jp2_api_keys(key_hash,label,full_access) VALUES(?,?,1)',
           [hash('sha256', $key), 'admin']);
    $f = __DIR__ . '/.api_key_admin';
    file_put_contents($f, $key . "\n"); @chmod($f, 0600);
}

// [full, person_id] veya null. Arayüz çerezi tam yetki; API anahtarı kişiyle sınırlı olabilir.
function jp_auth(): ?array {
    $c = jp_config();
    $cookie = $_COOKIE['jp_auth'] ?? '';
    if ($cookie !== '' && hash_equals(hash('sha256', (string)$c['app_password']), $cookie))
        return [true, null];
    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
    if ($key !== '') {
        $r = jp_one('SELECT * FROM jp2_api_keys WHERE key_hash=?', [hash('sha256', $key)]);
        if ($r) return [(bool)$r['full_access'], $r['person_id'] !== null ? (int)$r['person_id'] : null];
    }
    return null;
}
function jp_can_job(array $auth, int $jid): bool {
    if ($auth[0]) return true;
    return (bool)jp_one('SELECT 1 x FROM jp2_job_partners WHERE job_id=? AND person_id=?', [$jid, $auth[1]]);
}

$route = $_GET['r'] ?? ('/' . trim(str_replace(dirname($_SERVER['SCRIPT_NAME']), '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), '/'));
$route = '/' . trim($route, '/');
$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];
if (!$body && $_POST) $body = $_POST;
// PUT/PATCH/DELETE doğrudan desteklenir; engelleyen sunucular için
// POST + {"_method":"DELETE"} biçimi de kabul edilir.
if ($method === 'POST' && in_array(strtoupper((string)($body['_method'] ?? '')), ['PUT','PATCH','DELETE'], true))
    $method = strtoupper((string)$body['_method']);
// Düzenleme gövdesinden beyaz listedeki alanları tipleriyle al
function jp_pick(array $body, array $spec): array {
    $out = [];
    foreach ($spec as $k => $type) {
        if (!array_key_exists($k, $body)) continue;
        $v = $body[$k];
        $out[$k] = match ($type) {
            'float' => (float)$v,
            'int' => (int)$v,
            'int?' => ($v === null || $v === '') ? null : (int)$v,
            'date?' => ($v === null || $v === '') ? null : (string)$v,
            'bool' => !empty($v) ? 1 : 0,
            default => (string)$v,
        };
    }
    return $out;
}

// Giriş veritabanı gerektirmez: şifre config.php'deki app_password ile
// karşılaştırılır. Bu yüzden login, DB'ye dokunan her şeyden ÖNCE işlenir;
// schema.sql henüz çalıştırılmamış olsa bile giriş cevap verir.
if ($route === '/login' && $method === 'POST') {
    $c = jp_config();
    if (($body['password'] ?? '') === $c['app_password']) {
        setcookie('jp_auth', hash('sha256', (string)$c['app_password']),
                  ['expires' => time() + 86400 * 30, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        jp_json(['ok' => true]);
    }
    jp_json(['error' => 'Şifre yanlış'], 401);
}

// Diğer uçlar DB ister. Tablolar yoksa (schema.sql çalıştırılmadıysa)
// HTML 500 yerine anlaşılır JSON hata dön.
try {
    jp_ensure_admin_key();
} catch (Throwable $e) {
    jp_json(['error' => 'Veritabanı hazır değil: schema.sql phpMyAdmin\'de çalıştırılmalı. Detay: ' . $e->getMessage()], 500);
}

$auth = jp_auth();
if (!$auth) jp_json(['error' => 'yetki yok'], 401);
$full = $auth[0];
$needFull = function () use ($full) { if (!$full) jp_json(['error' => 'sadece tam yetki'], 403); };

try {
    if ($method === 'GET' && $route === '/summary') { $needFull(); jp_json(jp_summary()); }

    if ($method === 'GET' && $route === '/jobs') {
        $out = [];
        foreach (jp_rows('SELECT id FROM jp2_jobs ORDER BY date IS NULL,date DESC,id DESC') as $j)
            if (jp_can_job($auth, (int)$j['id'])) $out[] = jp_job_detail((int)$j['id']);
        jp_json($out);
    }
    if ($method === 'POST' && $route === '/jobs') {
        $needFull();
        $jid = jp_run('INSERT INTO jp2_jobs(title,customer,total,date) VALUES(?,?,?,?)',
            [$body['title'], $body['customer'] ?? '', (float)($body['total'] ?? 0), $body['date'] ?? jp_today()]);
        foreach ($body['partners'] ?? [] as $p) {
            // MySQL/SQLite uyumlu upsert
            jp_run('DELETE FROM jp2_job_partners WHERE job_id=? AND person_id=?', [$jid, (int)$p['person_id']]);
            jp_run('INSERT INTO jp2_job_partners VALUES(?,?,?)', [$jid, (int)$p['person_id'], (float)$p['share_pct']]);
        }
        jp_json(jp_job_detail($jid), 201);
    }
    if (preg_match('#^/jobs/(\d+)$#', $route, $m) && $method === 'GET') {
        $jid = (int)$m[1];
        if (!jp_can_job($auth, $jid)) jp_json(['error' => 'bu işe yetkin yok'], 403);
        $jd = jp_job_detail($jid);
        jp_json($jd ?: ['error' => 'yok'], $jd ? 200 : 404);
    }
    if (preg_match('#^/jobs/(\d+)$#', $route, $m) && in_array($method, ['PUT','PATCH'], true)) {
        $needFull();
        $jid = (int)$m[1];
        if (!jp_one('SELECT 1 x FROM jp2_jobs WHERE id=?', [$jid])) jp_json(['error' => 'yok'], 404);
        $f = jp_pick($body, ['title'=>'str','customer'=>'str','total'=>'float','date'=>'date?','status'=>'str']);
        if (isset($f['status']) && !in_array($f['status'], ['acik','kapali'], true))
            jp_json(['error' => 'status acik|kapali olmalı'], 400);
        if ($f) jp_update_row('jp2_jobs', $jid, $f);
        if (isset($body['partners']) && is_array($body['partners'])) {
            jp_exec('DELETE FROM jp2_job_partners WHERE job_id=?', [$jid]);
            foreach ($body['partners'] as $p)
                jp_run('INSERT INTO jp2_job_partners VALUES(?,?,?)',
                       [$jid, (int)$p['person_id'], (float)$p['share_pct']]);
        }
        jp_json(jp_job_detail($jid));
    }
    if (preg_match('#^/jobs/(\d+)$#', $route, $m) && $method === 'DELETE') {
        $needFull();
        $ok = jp_delete_job((int)$m[1]);
        jp_json($ok ? ['ok' => true] : ['error' => 'yok'], $ok ? 200 : 404);
    }
    if (preg_match('#^/jobs/(\d+)/time$#', $route, $m) && $method === 'POST') {
        $jid = (int)$m[1];
        if (!jp_can_job($auth, $jid)) jp_json(['error' => 'yetki yok'], 403);
        $pid = (int)$body['person_id'];
        $person = jp_one('SELECT * FROM jp2_people WHERE id=?', [$pid]);
        if (!$person) jp_json(['error' => 'kişi yok'], 404);
        $hours = (float)($body['hours'] ?? 0); $days = (float)($body['days'] ?? 0);
        $start = $body['start'] ?? ''; $end = $body['end'] ?? '';
        if ($start && $end && !$hours)
            $hours = round((strtotime($end) - strtotime($start)) / 3600, 2);
        $amount = 0;
        if ($pid !== 1)
            $amount = ($person['rate_type'] === 'daily' && $days)
                ? jp_money($days * (float)$person['rate'])
                : jp_money($hours * (float)$person['rate']);
        $tid = jp_run('INSERT INTO jp2_job_time(job_id,person_id,date,start_time,end_time,hours,days,amount)
                       VALUES(?,?,?,?,?,?,?,?)',
                      [$jid, $pid, $body['date'] ?? jp_today(), $start, $end, $hours, $days, $amount]);
        jp_json(['id' => $tid, 'hours' => $hours, 'amount' => $amount], 201);
    }
    if (preg_match('#^/jobs/(\d+)/close$#', $route, $m) && $method === 'POST') {
        $needFull();
        jp_run("UPDATE jp2_jobs SET status='kapali' WHERE id=?", [(int)$m[1]]);
        jp_json(['ok' => true]);
    }
    if ($method === 'GET' && $route === '/people') {
        if (!$full) { $pb = jp_person_balance((int)$auth[1]); jp_json($pb ? [$pb] : []); }
        $people = array_map(fn($p) => jp_person_balance((int)$p['id']), jp_rows('SELECT id FROM jp2_people'));
        usort($people, fn($a, $b) => [($b['date'] ?? ''), $b['id']] <=> [($a['date'] ?? ''), $a['id']]);
        jp_json($people);
    }
    if ($method === 'POST' && $route === '/people') {
        $needFull();
        $role = ($body['role'] ?? 'worker') === 'musteri' ? 'customer' : ($body['role'] ?? 'worker');
        if (!in_array($role, ['customer','partner','worker'], true))
            jp_json(['error' => 'role customer|partner|worker olmalı'], 400);
        $rateType = $body['rate_type'] ?? 'daily';
        if (!in_array($rateType, ['daily','hourly'], true))
            jp_json(['error' => 'rate_type daily|hourly olmalı'], 400);
        $pid = jp_run('INSERT INTO jp2_people(name,role,rate_type,rate) VALUES(?,?,?,?)',
            [$body['name'], $role, $rateType, (float)($body['rate'] ?? 0)]);
        jp_json(jp_person_balance($pid), 201);
    }
    if (preg_match('#^/people/(\d+)$#', $route, $m) && $method === 'GET') {
        if (!$full && (int)$auth[1] !== (int)$m[1]) jp_json(['error' => 'yetki yok'], 403);
        $pb = jp_person_balance((int)$m[1]);
        jp_json($pb ?: ['error' => 'yok'], $pb ? 200 : 404);
    }
    if (preg_match('#^/people/(\d+)$#', $route, $m) && in_array($method, ['PUT','PATCH'], true)) {
        $needFull();
        $pid = (int)$m[1];
        if (!jp_one('SELECT 1 x FROM jp2_people WHERE id=?', [$pid])) jp_json(['error' => 'yok'], 404);
        $f = jp_pick($body, ['name'=>'str','role'=>'str','rate_type'=>'str','rate'=>'float']);
        if ($pid === 1) unset($f['role']); // Alex'in rolü değişmez
        if (($f['role'] ?? '') === 'musteri') $f['role'] = 'customer';
        if (isset($f['role']) && !in_array($f['role'], ['customer','partner','worker'], true))
            jp_json(['error' => 'role customer|partner|worker olmalı'], 400);
        if (isset($f['rate_type']) && !in_array($f['rate_type'], ['daily','hourly'], true))
            jp_json(['error' => 'rate_type daily|hourly olmalı'], 400);
        if ($f) jp_update_row('jp2_people', $pid, $f);
        jp_json(jp_person_balance($pid));
    }
    if (preg_match('#^/people/(\d+)$#', $route, $m) && $method === 'DELETE') {
        $needFull();
        $ok = jp_delete_person((int)$m[1]);
        jp_json($ok ? ['ok' => true] : ['error' => 'yok'], $ok ? 200 : 404);
    }
    if ($method === 'GET' && $route === '/transactions') {
        $needFull();
        // Filtre: ?from=2026-12-01&to=2026-12-31&scope=is|kisisel|belirsiz
        //         &category=benzin&type=income|expense|borc_giris&q=arama
        $where = []; $args = [];
        if (!empty($_GET['from'])) { $where[] = 't.date>=?'; $args[] = $_GET['from']; }
        if (!empty($_GET['to'])) { $where[] = 't.date<=?'; $args[] = $_GET['to']; }
        if (!empty($_GET['scope'])) { $where[] = 't.scope=?'; $args[] = $_GET['scope']; }
        if (!empty($_GET['category'])) { $where[] = 't.category=?'; $args[] = $_GET['category']; }
        if (!empty($_GET['type'])) { $where[] = 't.type=?'; $args[] = $_GET['type']; }
        if (!empty($_GET['q'])) { $where[] = 't.description LIKE ?'; $args[] = '%' . $_GET['q'] . '%'; }
        // person_name/job_title: ana sayfa toplamından listeye inince
        // "kimden ne kadar alınmış" görünsün diye.
        $sql = 'SELECT t.*, p.name AS person_name, j.title AS job_title'
             . ' FROM jp2_transactions t'
             . ' LEFT JOIN jp2_people p ON p.id=t.person_id'
             . ' LEFT JOIN jp2_jobs j ON j.id=t.job_id'
             . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
             . ' ORDER BY t.date IS NULL,t.date DESC,t.id DESC';
        $rows = jp_rows($sql, $args);
        foreach ($rows as &$r) $r['category_label'] = jp_category_label($r['category']);
        unset($r);
        jp_json($rows);
    }
    if ($method === 'POST' && $route === '/transactions/reclassify') {
        $needFull();
        jp_json(jp_reclassify_all());
    }
    if ($method === 'GET' && $route === '/categories') {
        $needFull();
        $out = [];
        foreach (JP_CATEGORIES as $c) $out[] = ['key' => $c, 'label' => jp_category_label($c)];
        jp_json($out);
    }
    if ($method === 'POST' && $route === '/transactions') {
        $jid = $body['job_id'] ?? null;
        if (!$full && !($jid && jp_can_job($auth, (int)$jid)))
            jp_json(['error' => 'sadece ortak olduğun işe kayıt girebilirsin'], 403);
        if (!in_array($body['type'] ?? '', ['income','expense','borc_giris'], true))
            jp_json(['error' => 'type income|expense|borc_giris olmalı'], 400);
        // Grup boş/"otomatik"/"diger" ise açıklamadan anlaşılır; elle seçilen korunur
        $cat = $body['category'] ?? '';
        if ($cat === '' || $cat === 'otomatik' || $cat === 'diger')
            $cat = jp_classify((string)($body['description'] ?? ''), (string)$body['type']);
        $scope = $body['scope'] ?? 'is';
        // Kart, mortgage, sigorta ve araba ödemesi borç değil kişisel giderdir.
        if ($body['type'] === 'expense'
            && jp_is_personal_payment_record((string)($body['description'] ?? ''), $cat))
            $scope = 'kisisel';
        $tid = jp_run('INSERT INTO jp2_transactions(date,type,scope,category,description,amount,job_id,person_id,receivable)
                       VALUES(?,?,?,?,?,?,?,?,?)',
            [$body['date'] ?? jp_today(), $body['type'], $scope,
             $cat, $body['description'] ?? '', (float)$body['amount'],
             $jid ?: null, $body['person_id'] ?? null, !empty($body['receivable']) ? 1 : 0]);
        jp_json(['id' => $tid, 'category' => $cat, 'category_label' => jp_category_label($cat)], 201);
    }
    if (preg_match('#^/transactions/(\d+)$#', $route, $m) && $method === 'GET') {
        $needFull();
        $t = jp_one('SELECT * FROM jp2_transactions WHERE id=?', [(int)$m[1]]);
        jp_json($t ?: ['error' => 'yok'], $t ? 200 : 404);
    }
    if (preg_match('#^/transactions/(\d+)$#', $route, $m) && in_array($method, ['PUT','PATCH'], true)) {
        $needFull();
        $tid = (int)$m[1];
        $existing = jp_one('SELECT * FROM jp2_transactions WHERE id=?', [$tid]);
        if (!$existing) jp_json(['error' => 'yok'], 404);
        $f = jp_pick($body, ['date'=>'date?','type'=>'str','scope'=>'str','category'=>'str',
                              'description'=>'str','amount'=>'float','job_id'=>'int?',
                              'person_id'=>'int?','receivable'=>'bool']);
        if (isset($f['type']) && !in_array($f['type'], ['income','expense','borc_giris'], true))
            jp_json(['error' => 'type income|expense|borc_giris olmalı'], 400);
        if (isset($f['scope']) && !in_array($f['scope'], ['is','kisisel','belirsiz'], true))
            jp_json(['error' => 'scope is|kisisel|belirsiz olmalı'], 400);
        $resultType = $f['type'] ?? $existing['type'];
        $resultDesc = $f['description'] ?? $existing['description'];
        $resultCat = $f['category'] ?? $existing['category'];
        if ($resultType === 'expense'
            && jp_is_personal_payment_record((string)$resultDesc, $resultCat))
            $f['scope'] = 'kisisel';
        if ($f) jp_update_row('jp2_transactions', $tid, $f);
        // Borç ödemesi gideri düzenlendiyse ödeme kaydını da eşitle
        if (isset($f['amount']) || isset($f['date']))
            jp_exec('UPDATE jp2_debt_payments SET amount=COALESCE(?,amount), date=COALESCE(?,date)
                     WHERE transaction_id=?', [$f['amount'] ?? null, $f['date'] ?? null, $tid]);
        jp_json(jp_one('SELECT * FROM jp2_transactions WHERE id=?', [$tid]));
    }
    if (preg_match('#^/transactions/(\d+)$#', $route, $m) && $method === 'DELETE') {
        $needFull();
        $ok = jp_delete_transaction((int)$m[1]);
        jp_json($ok ? ['ok' => true] : ['error' => 'yok'], $ok ? 200 : 404);
    }
    if ($method === 'POST' && $route === '/quick') {
        $needFull();
        jp_json(jp_quick_parse_result((string)$body['text']), 201);
    }
    if ($method === 'GET' && $route === '/recurring') {
        $needFull();
        jp_json(jp_rows('SELECT * FROM jp2_recurring ORDER BY next_due IS NULL,next_due DESC,id DESC'));
    }
    if ($method === 'POST' && $route === '/recurring') {
        $needFull();
        $rcat = $body['category'] ?? '';
        if ($rcat === '' || $rcat === 'otomatik' || $rcat === 'diger')
            $rcat = jp_classify((string)$body['name'], 'expense');
        $rscope = $body['scope'] ?? 'kisisel';
        if (jp_is_personal_recurring((string)$body['name'], $rcat)) $rscope = 'kisisel';
        $rid = jp_run('INSERT INTO jp2_recurring(name,amount,category,scope,interval_days,next_due)
                       VALUES(?,?,?,?,?,?)',
            [$body['name'], (float)$body['amount'], $rcat,
             $rscope, (int)($body['interval_days'] ?? 30), $body['next_due'] ?? null]);
        jp_json(['id' => $rid], 201);
    }
    if (preg_match('#^/recurring/(\d+)$#', $route, $m) && $method === 'GET') {
        $needFull();
        $r = jp_one('SELECT * FROM jp2_recurring WHERE id=?', [(int)$m[1]]);
        jp_json($r ?: ['error' => 'yok'], $r ? 200 : 404);
    }
    if (preg_match('#^/recurring/(\d+)$#', $route, $m) && in_array($method, ['PUT','PATCH'], true)) {
        $needFull();
        $rid = (int)$m[1];
        $existing = jp_one('SELECT * FROM jp2_recurring WHERE id=?', [$rid]);
        if (!$existing) jp_json(['error' => 'yok'], 404);
        $f = jp_pick($body, ['name'=>'str','amount'=>'float','category'=>'str','scope'=>'str',
                              'interval_days'=>'int','next_due'=>'date?','active'=>'bool']);
        if (isset($f['scope']) && !in_array($f['scope'], ['is','kisisel','belirsiz'], true))
            jp_json(['error' => 'scope is|kisisel|belirsiz olmalı'], 400);
        $resultName = $f['name'] ?? $existing['name'];
        $resultCat = $f['category'] ?? $existing['category'];
        if (jp_is_personal_recurring((string)$resultName, $resultCat))
            $f['scope'] = 'kisisel';
        if ($f) jp_update_row('jp2_recurring', $rid, $f);
        jp_json(jp_one('SELECT * FROM jp2_recurring WHERE id=?', [$rid]));
    }
    if (preg_match('#^/recurring/(\d+)$#', $route, $m) && $method === 'DELETE') {
        $needFull();
        $ok = jp_exec('DELETE FROM jp2_recurring WHERE id=?', [(int)$m[1]]) > 0;
        jp_json($ok ? ['ok' => true] : ['error' => 'yok'], $ok ? 200 : 404);
    }
    if (preg_match('#^/recurring/(\d+)/paid$#', $route, $m) && $method === 'POST') {
        $needFull();
        $r = jp_one('SELECT * FROM jp2_recurring WHERE id=?', [(int)$m[1]]);
        if (!$r) jp_json(['error' => 'yok'], 404);
        jp_run("INSERT INTO jp2_transactions(date,type,scope,category,description,amount,source)
                VALUES(?,'expense',?,?,?,?,'recurring')",
               [jp_today(), $r['scope'], $r['category'], $r['name'], $r['amount']]);
        $nd = date('Y-m-d', strtotime($r['next_due'] . ' +' . (int)$r['interval_days'] . ' days'));
        jp_run('UPDATE jp2_recurring SET next_due=? WHERE id=?', [$nd, $r['id']]);
        jp_json(['ok' => true, 'next_due' => $nd]);
    }
    if ($method === 'GET' && $route === '/debts') {
        $needFull();
        jp_json(jp_debts());
    }
    if ($method === 'POST' && $route === '/debts') {
        $needFull();
        if (empty($body['creditor']) || !isset($body['total']) || (float)$body['total'] <= 0)
            jp_json(['error' => 'creditor ve pozitif total gerekli'], 400);
        if (jp_is_personal_payment_debt((string)$body['creditor'],
                (string)($body['description'] ?? ''), $body['category'] ?? 'borc'))
            jp_json(['error' => 'Kart, araba, mortgage ve sigorta borç değildir; kişisel gider veya düzenli ödeme olarak ekleyin'], 400);
        $did = jp_run('INSERT INTO jp2_debts(creditor,total,description,due_date,scope,category,date)
                       VALUES(?,?,?,?,?,?,?)',
            [$body['creditor'], (float)$body['total'], $body['description'] ?? '',
             $body['due_date'] ?? null, $body['scope'] ?? 'kisisel',
             'borc', $body['date'] ?? jp_today()]);
        jp_json(jp_debt_detail($did), 201);
    }
    if (preg_match('#^/debts/(\d+)$#', $route, $m) && $method === 'GET') {
        $needFull();
        $d = jp_debt_detail((int)$m[1]);
        jp_json($d ?: ['error' => 'yok'], $d ? 200 : 404);
    }
    if (preg_match('#^/debts/(\d+)$#', $route, $m) && in_array($method, ['PUT','PATCH'], true)) {
        $needFull();
        $did = (int)$m[1];
        $existing = jp_one('SELECT * FROM jp2_debts WHERE id=?', [$did]);
        if (!$existing) jp_json(['error' => 'yok'], 404);
        $f = jp_pick($body, ['creditor'=>'str','total'=>'float','description'=>'str',
                              'due_date'=>'date?','scope'=>'str','category'=>'str','date'=>'date?']);
        if (isset($f['total']) && $f['total'] <= 0) jp_json(['error' => 'total pozitif olmalı'], 400);
        if (isset($f['scope']) && !in_array($f['scope'], ['is','kisisel'], true))
            jp_json(['error' => 'scope is|kisisel olmalı'], 400);
        $resultCreditor = $f['creditor'] ?? $existing['creditor'];
        $resultDesc = $f['description'] ?? $existing['description'];
        $resultCat = $f['category'] ?? $existing['category'];
        if (jp_is_personal_payment_debt((string)$resultCreditor, (string)$resultDesc, $resultCat))
            jp_json(['error' => 'Kart, araba, mortgage ve sigorta borç değildir; kişisel gider veya düzenli ödeme olarak ekleyin'], 400);
        $f['category'] = 'borc';
        if ($f) jp_update_row('jp2_debts', $did, $f);
        jp_json(jp_debt_detail($did)); // kalan/durum yeniden hesaplanır
    }
    if (preg_match('#^/debts/(\d+)$#', $route, $m) && $method === 'DELETE') {
        $needFull();
        $ok = jp_delete_debt((int)$m[1]);
        jp_json($ok ? ['ok' => true] : ['error' => 'yok'], $ok ? 200 : 404);
    }
    if (preg_match('#^/debts/(\d+)/pay$#', $route, $m) && $method === 'POST') {
        $needFull();
        $d = jp_debt_pay((int)$m[1], (float)($body['amount'] ?? 0), $body['date'] ?? null);
        jp_json($d ?: ['error' => 'yok'], $d ? 200 : 404);
    }
    if ($method === 'POST' && $route === '/api-keys') {
        $needFull();
        $key = 'jp_' . rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '=');
        jp_run('INSERT INTO jp2_api_keys(key_hash,label,person_id,full_access) VALUES(?,?,?,?)',
               [hash('sha256', $key), $body['label'] ?? '', $body['person_id'] ?? null,
                !empty($body['full']) ? 1 : 0]);
        jp_json(['api_key' => $key, 'not' => 'bu anahtar bir daha gösterilmez'], 201);
    }
    if ($method === 'POST' && $route === '/import-ledger') {
        $needFull();
        jp_json(jp_import_ledger((string)($body['csv'] ?? '')));
    }
} catch (Throwable $e) {
    jp_json(['error' => $e->getMessage()], 400);
}
jp_json(['error' => 'bulunamadı'], 404);
