<?php
// JobPro v2 ortak kütüphane. Framework yok, PDO (MySQL; testte SQLite).
declare(strict_types=1);

const JP_CATEGORIES = ['benzin','yemek','malzeme','kart','borc','araba','ev','telefon','sigorta',
    'banka','reklam','ortak payi','yevmiye','platform','musteri','diger'];
const JP_CATEGORY_LABELS = [
    'benzin' => 'Benzin', 'yemek' => 'Yemek', 'malzeme' => 'Malzeme',
    'kart' => 'Kart ödemesi', 'borc' => 'Borç', 'araba' => 'Araba',
    'ev' => 'Ev', 'telefon' => 'Telefon', 'sigorta' => 'Sigorta',
    'banka' => 'Banka ücretleri', 'reklam' => 'Reklam',
    'ortak payi' => 'Ortak payı', 'yevmiye' => 'Yevmiye',
    'platform' => 'Platform', 'musteri' => 'Müşteri / iş ödemesi',
    'diger' => 'Diğer',
];

// Açıklamadan grup (alt grup) anla. Alex açıklamaya ne olduğunu söylüyor;
// anahtar kelimeyle otomatik atanır, arayüzden elle değiştirilebilir.
function jp_norm(string $s): string {
    $s = mb_strtolower($s, 'UTF-8');
    return strtr($s, ['ı'=>'i','ş'=>'s','ğ'=>'g','ü'=>'u','ö'=>'o','ç'=>'c','â'=>'a','î'=>'i']);
}
function jp_classify(string $desc, string $type = 'expense'): string {
    $d = ' ' . jp_norm($desc) . ' ';
    $has = fn(array $words): bool => (bool)array_filter($words, fn($w) => str_contains($d, $w));
    if ($type === 'borc_giris') return 'borc';
    if ($type === 'income') {
        if ($has(['borc alindi','borc aldim','borc alinan'])) return 'borc';
        if ($has(['taskrabbit','uber','jiffy','bark'])) return 'platform';
        if ($has(['malzeme iadesi','malzeme icin'])) return 'malzeme';
        return 'musteri';
    }
    // Sıra önemli: kart adı geçen borç ödemesi karttır; sigorta arabadan önce.
    if ($has(['kredi karti','kart odeme','kart odemesi','kart minimum','minimum odeme',
              'mastercard','visa','neo kart',' kart ','walmart rewards',
              'borc odemesi: canadian tire','borc odemesi: td',
              'borc odemesi: walmart','borc odemesi: neo'])) return 'kart';
    if ($has(['benzin','yakit','fuel','shell','esso','petro-canada','petro canada','costco gas'])) return 'benzin';
    if ($has(['sigorta','insurance','wsib'])) return 'sigorta';
    if ($has(['yemek','kahve','tim hortons','popeyes','mcdonald','mccafe','bagel',
              'ogle','market','restoran','pizza','burger','starbucks'])) return 'yemek';
    if ($has(['home depot','malzeme','dollarama','coupler','lowe','rona','ikea','drywall'])) return 'malzeme';
    if ($has(['telefon','bell','rogers','telus','fido','public mobile','internet'])) return 'telefon';
    if ($has(['mortgage','merix','kira','elektrik','dogalgaz','ev vergisi','property tax',
              'sicak su','su faturasi','hydro','enbridge'])) return 'ev';
    if ($has(['sienna','ford','fusion','araba','toyota','otopark','parking','national bank loan',
              'rbc loan','kredi taksidi'])) return 'araba';
    if ($has(['banka ucret','overdraft','hesap ucreti','islem ucret','cek iade','faiz'])) return 'banka';
    if ($has(['reklam','facebook ads','google ads','meta ads'])) return 'reklam';
    if ($has(['ortak payi'])) return 'ortak payi';
    if ($has(['yevmiye','birisine verildi','calisan odeme'])) return 'yevmiye';
    if ($has(['borc','windmill','kredi borcu'])) return 'borc';
    if ($has(['taskrabbit','uber'])) return 'platform';
    return 'diger';
}
function jp_category_label(?string $cat): string {
    return JP_CATEGORY_LABELS[$cat] ?? ($cat ?: 'Diğer');
}

// Alex'in borç tanımı (17 Ara 2026): Borçlar bölümünde sadece kişilerden
// veya kurumlardan alınan borçlar olur. Kredi kartı, araba, mortgage ve
// sigorta ödemeleri borç değil, kişisel giderdir.
function jp_is_personal_payment_text(string $desc): bool {
    $d = ' ' . jp_norm($desc) . ' ';
    $words = [
        // Kredi kartı
        'kredi karti','kart odeme','kart odemesi','kart minimum','minimum odeme',
        'mastercard','visa','neo kart',' kart ','walmart rewards','canadian tire',
        // Mortgage / ev
        'mortgage','merix',
        // Sigorta
        'sigorta','insurance','wsib',
        // Araba ödemesi/taksidi
        'araba odeme','araba odemesi','araba taksit','araba kredi','ford','sienna',
        'toyota','fusion','kredi taksidi','national bank loan','rbc loan','windmill',
    ];
    foreach ($words as $w) if (str_contains($d, $w)) return true;
    return false;
}
function jp_is_personal_recurring(string $name, ?string $category): bool {
    return in_array($category, ['kart','araba','ev','sigorta','telefon'], true)
        || jp_is_personal_payment_text($name);
}
function jp_is_personal_payment_record(string $desc, ?string $category): bool {
    return in_array($category, ['kart','sigorta','ev'], true)
        || jp_is_personal_payment_text($desc);
}
function jp_is_personal_payment_debt(string $creditor, string $desc, ?string $category): bool {
    return in_array($category, ['kart','araba','ev','sigorta'], true)
        || jp_is_personal_payment_text($creditor . ' ' . $desc);
}
function jp_debt_creditor_from_text(string $desc): string {
    $s = ' ' . trim($desc) . ' ';
    $patterns = [
        '/\bborç\s+aldım\b/iu','/\bborc\s+aldim\b/iu',
        '/\bborç\s+alındı\b/iu','/\bborc\s+alindi\b/iu',
        '/\bborç\s+alınan\b/iu','/\bborc\s+alinan\b/iu',
        '/\bborçlandım\b/iu','/\bborclandim\b/iu',
        '/\bborç\s+ödemesi\b/iu','/\bborc\s+odemesi\b/iu',
        '/\bborcu\s+ödedim\b/iu','/\bborcu\s+odedim\b/iu',
        '/\bborç\s+ödedim\b/iu','/\bborc\s+odedim\b/iu',
        '/\bborç\b/iu','/\bborc\b/iu',
        '/\baldım\b/iu','/\baldim\b/iu','/\balındı\b/iu','/\balindi\b/iu',
        '/\bödemesi\b/iu','/\bodemesi\b/iu','/\bödeme\b/iu','/\bodeme\b/iu',
        '/\bödedim\b/iu','/\bodedim\b/iu','/\bkapattım\b/iu','/\bkapattim\b/iu',
        '/\bdan\b/iu','/\bden\b/iu','/\btan\b/iu','/\bten\b/iu',
    ];
    foreach ($patterns as $p) $s = preg_replace($p, ' ', $s);
    $words = preg_split('/\s+/u', trim($s));
    $clean = [];
    foreach ($words as $w) {
        $w = trim($w, " \t\n\r\0\x0B,.;:()[]{}");
        // Fazlı'dan / Fazlıdan gibi ayrılma ekini at.
        $w = preg_replace("/['’](dan|den|tan|ten)$/iu", '', $w);
        if (preg_match('/^(.*\p{L})(dan|den|tan|ten)$/iu', $w, $m)
            && mb_strlen($m[1], 'UTF-8') >= 3
            && !in_array(jp_norm($w), ['adnan','sudan'], true)) {
            $w = $m[1];
        }
        if ($w !== '') $clean[] = $w;
    }
    $creditor = trim(implode(' ', $clean));
    if (in_array(jp_norm($creditor), ['kisi','kurum','kisi kurum','kurum kisi'], true))
        $creditor = '';
    return $creditor !== '' ? $creditor : 'Borç alınan kişi';
}

function jp_config(): array {
    $f = __DIR__ . '/config.php';
    if (!file_exists($f)) { http_response_code(500); exit('config.php yok: config.example.php dosyasını kopyala'); }
    return require $f;
}

function jp_db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = jp_config();
    if (($c['driver'] ?? 'mysql') === 'sqlite') {
        $pdo = new PDO('sqlite:' . ($c['sqlite_path'] ?? __DIR__ . '/jobpro-test.db'));
    } else {
        $pdo = new PDO(
            'mysql:host=' . $c['db_host'] . ';dbname=' . $c['db_name'] . ';charset=utf8mb4',
            $c['db_user'], $c['db_pass']
        );
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}

function jp_rows(string $q, array $a = []): array {
    $s = jp_db()->prepare($q); $s->execute($a); return $s->fetchAll();
}
function jp_one(string $q, array $a = []): ?array {
    $r = jp_rows($q, $a); return $r[0] ?? null;
}
function jp_run(string $q, array $a = []): int {
    $db = jp_db(); $s = $db->prepare($q); $s->execute($a);
    return (int)$db->lastInsertId();
}
// UPDATE/DELETE için etkilenen satır sayısı
function jp_exec(string $q, array $a = []): int {
    $s = jp_db()->prepare($q); $s->execute($a); return $s->rowCount();
}
// $fields anahtarları yalnızca kod içinden gelir (beyaz liste api.php'de kurulur)
function jp_update_row(string $table, int $id, array $fields): bool {
    if (!$fields) return false;
    $set = implode(',', array_map(fn($k) => "$k=?", array_keys($fields)));
    return jp_exec("UPDATE $table SET $set WHERE id=?", [...array_values($fields), $id]) >= 0
        && (bool)jp_one("SELECT 1 x FROM $table WHERE id=?", [$id]);
}
function jp_today(): string { return date('Y-m-d'); }
function jp_money($v): float { return round((float)$v, 2); }

function jp_job_detail(int $jid): ?array {
    $j = jp_one('SELECT * FROM jp2_jobs WHERE id=?', [$jid]);
    if (!$j) return null;
    $tx = jp_rows('SELECT * FROM jp2_transactions WHERE job_id=? ORDER BY date IS NULL,date DESC,id DESC', [$jid]);
    $received = 0; $expenses = 0;
    foreach ($tx as $t) {
        if ($t['type'] === 'income') $received += (float)$t['amount'];
        // Ortak/yevmiye ödemeleri masraf sayılmaz (kâr bölüşümünden ödenir)
        if ($t['type'] === 'expense' && !in_array($t['category'], ['ortak payi','yevmiye'], true))
            $expenses += (float)$t['amount'];
    }
    $profit = jp_money((float)$j['total'] - $expenses);
    $partners = jp_rows(
        'SELECT p.id,p.name,p.role,jp.share_pct FROM jp2_job_partners jp
         JOIN jp2_people p ON p.id=jp.person_id WHERE jp.job_id=?', [$jid]);
    if (!$partners) $partners = [['id'=>1,'name'=>'Alex','role'=>'owner','share_pct'=>100]];
    foreach ($partners as &$p) {
        $p['id'] = (int)$p['id']; $p['share_pct'] = (float)$p['share_pct'];
        $p['share_amount'] = jp_money($profit * $p['share_pct'] / 100);
    }
    unset($p);
    $times = jp_rows(
        'SELECT jt.*,p.name FROM jp2_job_time jt JOIN jp2_people p ON p.id=jt.person_id
         WHERE jt.job_id=? ORDER BY jt.date IS NULL,jt.date DESC,jt.id DESC', [$jid]);
    $alexHours = 0; $alexShare = $profit;
    foreach ($times as $t) if ((int)$t['person_id'] === 1) $alexHours += (float)$t['hours'];
    foreach ($partners as $p) if ($p['id'] === 1) $alexShare = $p['share_amount'];
    $j['id'] = (int)$j['id']; $j['total'] = (float)$j['total'];
    $j += [
        'received' => jp_money($received),
        // Fazla ödeme eksi kalan olarak gösterilmez, ayrı alanda durur.
        'remaining' => jp_money(max((float)$j['total'] - $received, 0)),
        'overpaid' => jp_money(max($received - (float)$j['total'], 0)),
        'expenses' => jp_money($expenses),
        'profit' => $profit,
        'partners' => $partners,
        'times' => $times,
        'transactions' => $tx,
        'alex_hours' => $alexHours,
        'alex_hourly' => $alexHours ? jp_money($alexShare / $alexHours) : null,
    ];
    return $j;
}

function jp_person_balance(int $pid): ?array {
    $p = jp_one('SELECT * FROM jp2_people WHERE id=?', [$pid]);
    if (!$p) return null;
    // Eski aktarımda müşteri rolü "musteri" yazıldı; API'de tek biçime çevir.
    if ($p['role'] === 'musteri') $p['role'] = 'customer';

    // Kişiler tablosunda açılış tarihi yok; kartta gösterilecek tarih,
    // kişiye bağlı en yeni iş/kayıt/saat/borç tarihidir.
    $activityDates = [];
    $activityQueries = [
        ['SELECT MAX(date) d FROM jp2_transactions WHERE person_id=?', [$pid]],
        ['SELECT MAX(date) d FROM jp2_job_time WHERE person_id=?', [$pid]],
        ['SELECT MAX(j.date) d FROM jp2_job_partners jp JOIN jp2_jobs j ON j.id=jp.job_id WHERE jp.person_id=?', [$pid]],
        ['SELECT MAX(date) d FROM jp2_jobs WHERE LOWER(TRIM(customer)) = LOWER(TRIM(?))', [$p['name']]],
        ['SELECT MAX(date) d FROM jp2_debts WHERE LOWER(TRIM(creditor)) = LOWER(TRIM(?))', [$p['name']]],
    ];
    if ($p['role'] === 'owner') {
        $activityQueries[] = ['SELECT MAX(date) d FROM jp2_transactions', []];
        $activityQueries[] = ['SELECT MAX(date) d FROM jp2_jobs', []];
        $activityQueries[] = ['SELECT MAX(date) d FROM jp2_debts', []];
    }
    foreach ($activityQueries as [$q, $args]) {
        $d = jp_one($q, $args)['d'] ?? null;
        if ($d) $activityDates[] = $d;
    }
    rsort($activityDates, SORT_STRING);
    $p['date'] = $activityDates[0] ?? null;
    $p['last_activity_date'] = $p['date'];

    $incomeTotal = (float)(jp_one(
        "SELECT COALESCE(SUM(amount),0) s FROM jp2_transactions WHERE person_id=? AND type='income'",
        [$pid])['s'] ?? 0);
    $expenseTotal = (float)(jp_one(
        "SELECT COALESCE(SUM(amount),0) s FROM jp2_transactions WHERE person_id=? AND type='expense'",
        [$pid])['s'] ?? 0);

    if ($p['role'] === 'customer') {
        // Müşteri kartı ortak/çalışan kartı gibi değildir: malzeme vb. giderler
        // "ödenen" sayılmaz. Toplam, müşterinin iş kayıtları + iş kaydı olmayan
        // geçmiş tahsilatlardan; alınan, iş gelirleri + kişiye bağlı gelirlerden gelir.
        $jobTotal = 0; $received = 0; $matchedJobIds = [];
        $jobs = jp_rows(
            'SELECT id FROM jp2_jobs WHERE LOWER(TRIM(customer)) = LOWER(TRIM(?))',
            [$p['name']]);
        foreach ($jobs as $job) {
            $jd = jp_job_detail((int)$job['id']);
            if (!$jd) continue;
            $matchedJobIds[] = (int)$job['id'];
            $jobTotal += (float)$jd['total'];
            $received += (float)$jd['received'];
        }
        // Eşleşen işin geliri yukarıda sayıldı; kişiye bağlı olup o işlerin
        // dışında kalan gelirleri ayrıca ekle (çift sayım yok).
        $directIncome = 0;
        foreach (jp_rows(
            "SELECT amount,job_id FROM jp2_transactions WHERE person_id=? AND type='income'",
            [$pid]) as $t) {
            if ($t['job_id'] !== null && in_array((int)$t['job_id'], $matchedJobIds, true)) continue;
            $directIncome += (float)$t['amount'];
        }
        $received += $directIncome;
        // İş kaydı açılmamış geçmiş işlerde tahsilat, toplam iş tutarının da
        // kanıtıdır; böylece Farid/Momo/Asaf gibi müşteriler $0 görünmez.
        $jobTotal += $directIncome;
        $remaining = max($jobTotal - $received, 0);
        $overpaid = max($received - $jobTotal, 0);
        $p['id'] = (int)$p['id']; $p['rate'] = (float)$p['rate'];
        $p += [
            'job_total' => jp_money($jobTotal),
            'received' => jp_money($received),
            'remaining' => jp_money($remaining),
            'overpaid' => jp_money($overpaid),
            'income_total' => jp_money($received),
            'expense_total' => jp_money($expenseTotal),
            // Eski alanlar müşteri anlamıyla doldurulur.
            'owed' => jp_money($jobTotal),
            'paid' => jp_money($received),
            'balance' => jp_money($remaining),
        ];
        return $p;
    }

    $earned = 0;
    foreach (jp_rows('SELECT job_id FROM jp2_job_partners WHERE person_id=?', [$pid]) as $jp) {
        $jd = jp_job_detail((int)$jp['job_id']);
        foreach ($jd['partners'] as $x) if ($x['id'] === $pid) $earned += $x['share_amount'];
    }
    $earned += (float)(jp_one('SELECT COALESCE(SUM(amount),0) s FROM jp2_job_time WHERE person_id=?', [$pid])['s'] ?? 0);
    // Kişiye ödeme yalnızca ortak payı/yevmiye kategorisidir; malzeme gibi
    // iş giderleri kişinin ödeneni değildir.
    $paid = (float)(jp_one(
        "SELECT COALESCE(SUM(amount),0) s FROM jp2_transactions
         WHERE person_id=? AND type='expense' AND category IN ('ortak payi','yevmiye')",
        [$pid])['s'] ?? 0);
    if ($p['role'] === 'owner') { $earned = 0; $paid = 0; }
    // Geçmişte ödenmiş ama iş/hak ediş kaydı açılmamış tutar hak edilmiş sayılır
    // (örn. Matt'in $1.120 ortak payı); eksi kalan gösterilmez.
    $historicalEarned = max($paid - $earned, 0);
    $owed = $earned + $historicalEarned;
    $balance = max($owed - $paid, 0);
    $p['id'] = (int)$p['id']; $p['rate'] = (float)$p['rate'];
    $p += [
        'job_total' => jp_money($owed),
        'received' => jp_money($paid),
        'remaining' => jp_money($balance),
        'overpaid' => 0.0,
        'income_total' => jp_money($incomeTotal),
        'expense_total' => jp_money($expenseTotal),
        'earned_calculated' => jp_money($earned),
        'historical_earned' => jp_money($historicalEarned),
        'owed' => jp_money($owed),
        'paid' => jp_money($paid),
        'balance' => jp_money($balance),
    ];
    return $p;
}

function jp_debt_detail(int $did): ?array {
    $d = jp_one('SELECT * FROM jp2_debts WHERE id=?', [$did]);
    if (!$d) return null;
    $payments = jp_rows('SELECT * FROM jp2_debt_payments WHERE debt_id=? ORDER BY date IS NULL,date DESC,id DESC', [$did]);
    $paid = 0;
    foreach ($payments as $x) $paid += (float)$x['amount'];
    $remaining = jp_money((float)$d['total'] - $paid);
    $d['id'] = (int)$d['id']; $d['total'] = (float)$d['total'];
    $d += ['paid' => jp_money($paid), 'remaining' => $remaining,
           'payments' => $payments,
           'overdue' => $d['due_date'] && $d['due_date'] < jp_today() && $remaining > 0];
    if ($remaining <= 0 && $d['status'] !== 'kapandi') {
        jp_exec("UPDATE jp2_debts SET status='kapandi' WHERE id=?", [$did]);
        $d['status'] = 'kapandi';
    }
    if ($remaining > 0 && $d['status'] === 'kapandi') {
        // Toplam düzenlenip kalan yeniden açıldıysa borç da açılır
        jp_exec("UPDATE jp2_debts SET status='acik' WHERE id=?", [$did]);
        $d['status'] = 'acik';
    }
    return $d;
}

function jp_debts(): array {
    $out = [];
    foreach (jp_rows('SELECT id FROM jp2_debts ORDER BY date IS NULL,date DESC,id DESC') as $r)
        $out[] = jp_debt_detail((int)$r['id']);
    return $out;
}

function jp_debt_pay(int $did, float $amount, ?string $date = null): ?array {
    $d = jp_debt_detail($did);
    if (!$d) return null;
    if ($amount <= 0) throw new InvalidArgumentException('tutar pozitif olmalı');
    if ($amount > $d['remaining'] + 0.005)
        throw new InvalidArgumentException('ödeme kalan borçtan fazla: ' . $d['remaining']);
    $date = $date ?: jp_today();
    $payDesc = 'Borç ödemesi: ' . $d['creditor'];
    $payCat = ($d['category'] && $d['category'] !== 'diger')
        ? $d['category'] : jp_classify($payDesc, 'expense');
    $tid = jp_run("INSERT INTO jp2_transactions(date,type,scope,category,description,amount,source)
                   VALUES(?,'expense',?,?,?,?,'debt-payment')",
                  [$date, $d['scope'] ?: 'kisisel', $payCat, $payDesc, $amount]);
    jp_run('INSERT INTO jp2_debt_payments(debt_id,transaction_id,date,amount) VALUES(?,?,?,?)',
           [$did, $tid, $date, $amount]);
    return jp_debt_detail($did);
}

// --- Silme (bağlı kayıtlar tutarlı temizlenir) ---
function jp_delete_debt(int $did): bool {
    if (!jp_one('SELECT 1 x FROM jp2_debts WHERE id=?', [$did])) return false;
    // Ödemelerin gider kayıtlarını da sil, yoksa defterde hayalet gider kalır
    jp_exec('DELETE FROM jp2_transactions WHERE id IN
             (SELECT transaction_id FROM jp2_debt_payments WHERE debt_id=? AND transaction_id IS NOT NULL)', [$did]);
    jp_exec('DELETE FROM jp2_debt_payments WHERE debt_id=?', [$did]);
    jp_exec('DELETE FROM jp2_debts WHERE id=?', [$did]);
    return true;
}
function jp_delete_job(int $jid): bool {
    if (!jp_one('SELECT 1 x FROM jp2_jobs WHERE id=?', [$jid])) return false;
    jp_exec('DELETE FROM jp2_transactions WHERE job_id=?', [$jid]);
    jp_exec('DELETE FROM jp2_job_partners WHERE job_id=?', [$jid]);
    jp_exec('DELETE FROM jp2_job_time WHERE job_id=?', [$jid]);
    jp_exec('DELETE FROM jp2_jobs WHERE id=?', [$jid]);
    return true;
}
function jp_delete_person(int $pid): bool {
    if ($pid === 1) throw new InvalidArgumentException('Alex silinemez');
    if (!jp_one('SELECT 1 x FROM jp2_people WHERE id=?', [$pid])) return false;
    jp_exec('DELETE FROM jp2_job_partners WHERE person_id=?', [$pid]);
    jp_exec('DELETE FROM jp2_job_time WHERE person_id=?', [$pid]);
    jp_exec('UPDATE jp2_transactions SET person_id=NULL WHERE person_id=?', [$pid]);
    jp_exec('UPDATE jp2_api_keys SET person_id=NULL WHERE person_id=?', [$pid]);
    jp_exec('DELETE FROM jp2_people WHERE id=?', [$pid]);
    return true;
}
function jp_delete_transaction(int $tid): bool {
    if (!jp_one('SELECT 1 x FROM jp2_transactions WHERE id=?', [$tid])) return false;
    // Borç ödemesi gideriyse ödeme kaydı da gider, kalan borç geri açılır
    jp_exec('DELETE FROM jp2_debt_payments WHERE transaction_id=?', [$tid]);
    jp_exec('DELETE FROM jp2_transactions WHERE id=?', [$tid]);
    return true;
}

function jp_summary(): array {
    $net = function (int $days): array {
        $since = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        $today = jp_today();
        // Ana sayfada gider yalnızca iş gideridir; kişisel ve belirsiz
        // kapsamlı giderler dönem toplamına girmez.
        $r = jp_one(
            "SELECT COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END),0) i,
                    COALESCE(SUM(CASE WHEN type='expense' AND scope='is' THEN amount ELSE 0 END),0) e,
                    COALESCE(SUM(CASE WHEN type='borc_giris' THEN amount ELSE 0 END),0) loan_in
             FROM jp2_transactions WHERE date>=? AND date<=?", [$since, $today]);
        return ['income' => jp_money($r['i']),
                'loan_in' => jp_money($r['loan_in']),
                'expense' => jp_money($r['e']),
                'business_expense' => jp_money($r['e']),
                'expense_scope' => 'is',
                'net' => jp_money((float)$r['i'] - (float)$r['e']),
                'from' => $since, 'to' => $today, 'days' => $days];
    };
    $pending = 0;
    foreach (jp_rows("SELECT id FROM jp2_jobs WHERE status='acik'") as $j)
        $pending += max(jp_job_detail((int)$j['id'])['remaining'], 0);
    $people = array_map(fn($p) => jp_person_balance((int)$p['id']),
                        jp_rows('SELECT id FROM jp2_people WHERE id!=1'));
    usort($people, fn($a, $b) => [($b['date'] ?? ''), $b['id']] <=> [($a['date'] ?? ''), $a['id']]);
    $payable = 0;
    // Müşterinin kalanı tahsilattır, kişilere ödenecek değildir.
    foreach ($people as $p)
        if (in_array($p['role'], ['partner','worker'], true)) $payable += max($p['balance'], 0);
    $debts = jp_debts();
    $debtRemaining = 0;
    foreach ($debts as $d) $debtRemaining += max($d['remaining'], 0);
    // Yaklaşan vadeler: tekrarlayanlar + vadeli açık borçlar birlikte, tarihe göre
    $recurring = jp_rows('SELECT * FROM jp2_recurring WHERE active=1 ORDER BY next_due LIMIT 10');
    $dues = [];
    foreach ($recurring as $r) {
        if (!$r['next_due']) continue;
        $dues[] = ['kind' => 'tekrarlayan', 'name' => $r['name'], 'date' => $r['next_due'],
                   'amount' => jp_money($r['amount']), 'overdue' => $r['next_due'] < jp_today()];
    }
    foreach ($debts as $d) {
        if (!$d['due_date'] || $d['remaining'] <= 0) continue;
        $dues[] = ['kind' => 'borc', 'name' => $d['creditor'], 'date' => $d['due_date'],
                   'amount' => jp_money($d['remaining']), 'overdue' => (bool)$d['overdue']];
    }
    usort($dues, fn($a, $b) => strcmp($a['date'], $b['date']));
    // İçinde bulunulan takvim ayı: gelir, iş gideri, özel gider, net + grup dökümü
    $monthFrom = date('Y-m-01'); $today = jp_today();
    $cm = jp_one(
        "SELECT COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END),0) i,
                COALESCE(SUM(CASE WHEN type='borc_giris' THEN amount ELSE 0 END),0) loan_in,
                COALESCE(SUM(CASE WHEN type='expense' AND scope='is' THEN amount ELSE 0 END),0) be,
                COALESCE(SUM(CASE WHEN type='expense' AND scope='kisisel' THEN amount ELSE 0 END),0) pe,
                COALESCE(SUM(CASE WHEN type='expense' AND scope NOT IN ('is','kisisel') THEN amount ELSE 0 END),0) ue,
                COUNT(*) n
         FROM jp2_transactions WHERE date>=? AND date<=?", [$monthFrom, $today]);
    $groups = [];
    foreach (jp_rows(
        "SELECT scope, category, COUNT(*) n, COALESCE(SUM(amount),0) s
         FROM jp2_transactions WHERE type='expense' AND date>=? AND date<=?
         GROUP BY scope, category ORDER BY s DESC", [$monthFrom, $today]) as $g) {
        $groups[] = ['scope' => $g['scope'], 'category' => $g['category'],
                     'label' => jp_category_label($g['category']),
                     'count' => (int)$g['n'], 'total' => jp_money($g['s'])];
    }
    $currentMonth = [
        'from' => $monthFrom, 'to' => $today,
        'label' => date('Y-m'), 'count' => (int)$cm['n'],
        'income' => jp_money($cm['i']),
        'loan_in' => jp_money($cm['loan_in']),
        'business_expense' => jp_money($cm['be']),
        'personal_expense' => jp_money($cm['pe']),
        'uncertain_expense' => jp_money($cm['ue']),
        'net' => jp_money((float)$cm['i'] - (float)$cm['be'] - (float)$cm['pe'] - (float)$cm['ue']),
        'groups' => $groups,
    ];
    return [
        'current_month' => $currentMonth,
        'today' => $net(1), 'week' => $net(7), 'month' => $net(30),
        'total_debt_remaining' => jp_money($debtRemaining),
        'debts' => $debts,
        'pending_receivable' => jp_money($pending),
        'receivable_flagged' => jp_money(jp_one('SELECT COALESCE(SUM(amount),0) s FROM jp2_transactions WHERE receivable=1')['s']),
        'payable_people' => jp_money($payable),
        'people_balances' => $people,
        'upcoming_recurring' => $recurring,
        'upcoming_dues' => array_slice($dues, 0, 10),
    ];
}

function jp_import_ledger(string $text): array {
    // ledger.csv: date,type,category,description,amount (virgüllü açıklamaya dayanıklı)
    $n = 0; $skip = 0;
    foreach (preg_split('/\r\n|\r|\n/', trim($text)) as $i => $line) {
        if ($line === '') continue;
        $parts = str_getcsv($line);
        if ($i === 0 && trim($parts[0] ?? '') === 'date') continue;
        if (count($parts) < 5) { $skip++; continue; }
        $date = trim($parts[0]); $typ = trim($parts[1]); $cat = trim($parts[2]);
        $desc = trim(implode(',', array_slice($parts, 3, -1)));
        $amount = (float)str_replace(['$', ','], '', end($parts));
        $typ = ['income'=>'income','gelir'=>'income','expense'=>'expense','gider'=>'expense'][$typ] ?? null;
        if (!$typ || $amount == 0) { $skip++; continue; }
        if ($typ === 'income' && jp_classify($desc, 'income') === 'borc') $typ = 'borc_giris';
        $scope = in_array($cat, ['is','kisisel'], true) ? $cat : 'belirsiz';
        jp_run("INSERT INTO jp2_transactions(date,type,scope,category,description,amount,source)
                VALUES(?,?,?,?,?,?,'ledger-import')",
               [$date, $typ, $scope, jp_classify($desc, $typ), $desc, $amount]);
        $n++;
    }
    return ['imported' => $n, 'skipped' => $skip];
}

function jp_quick_parse_result(string $text): array {
    // Hızlı kayıt tek satır: "50 benzin", "350 Mariam", "350 gelir Mariam",
    // "50 gider benzin", "20 özel kahve", "700 borç Fazlı",
    // "250 TD Visa kart". Tutar ilk, gerisi açıklama.
    $parts = preg_split('/\s+/', trim($text));
    if (count($parts) < 2) throw new InvalidArgumentException('örnek: 50 benzin veya 700 borç Fazlı');
    $amount = (float)str_replace(['$', ','], ['', '.'], $parts[0]);
    if ($amount <= 0) throw new InvalidArgumentException('tutar pozitif olmalı, örnek: 50 benzin');
    $rest = array_slice($parts, 1);
    $typ = null; $scope = 'is'; $scopeExplicit = false;
    // gelir/gider ve özel/iş kelimeleri açıklamada değil, yöndür
    $kept = [];
    foreach ($rest as $w) {
        $n = jp_norm($w);
        if ($n === 'gelir') { $typ = 'income'; continue; }
        if ($n === 'gider') { $typ = 'expense'; continue; }
        if (in_array($n, ['ozel','kisisel'], true)) { $scope = 'kisisel'; $scopeExplicit = true; continue; }
        if ($n === 'is') { $scope = 'is'; $scopeExplicit = true; continue; }
        $kept[] = $w;
    }
    $desc = implode(' ', $kept);
    $norm = ' ' . jp_norm($desc) . ' ';
    $hasDebtWord = str_contains($norm, 'borc');
    $debtPayment = (bool)preg_match('/borc (odemesi|odedim|kapat)|borcu (odedim|kapat)/', $norm);
    $personalPayment = jp_is_personal_payment_text($desc)
        || (bool)preg_match('/\baraba\b/', $norm);

    // "borç ödemesi" yeni borç açmaz: açık borçla eşleşirse o borcu azaltır,
    // eşleşmezse kişisel gider olur.
    if ($debtPayment || ($hasDebtWord && $typ === 'expense' && !$personalPayment)) {
        $creditor = jp_debt_creditor_from_text($desc);
        $match = null;
        foreach (jp_debts() as $d) {
            if ($d['remaining'] <= 0) continue;
            $cn = jp_norm((string)$d['creditor']);
            if ($cn !== '' && (str_contains($norm, $cn) || jp_norm($creditor) === $cn)) {
                if (!$match || mb_strlen($cn, 'UTF-8') > mb_strlen(jp_norm((string)$match['creditor']), 'UTF-8'))
                    $match = $d;
            }
        }
        if ($match) {
            jp_debt_pay((int)$match['id'], $amount);
            return ['id' => (int)$match['id'], 'kind' => 'debt_payment',
                    'creditor' => $match['creditor']];
        }
        $cat = jp_classify($desc, 'expense');
        if ($cat === 'diger') $cat = 'borc';
        $id = jp_run("INSERT INTO jp2_transactions(date,type,scope,category,description,amount,source)
                      VALUES(?,'expense','kisisel',?,?,?,'quick')",
                     [jp_today(), $cat, $desc, $amount]);
        return ['id' => $id, 'kind' => 'expense', 'scope' => 'kisisel', 'category' => $cat];
    }

    // Kart/mortgage/sigorta/araba borç değildir; "borç" kelimesi geçse bile
    // kişisel gidere gider. Kişi/kurum borcu Borçlar bölümüne açılır.
    if ($hasDebtWord && !$personalPayment && $typ !== 'expense') {
        $creditor = jp_debt_creditor_from_text($desc);
        $id = jp_run('INSERT INTO jp2_debts(creditor,total,description,due_date,scope,category,date)
                      VALUES(?,?,?,?,?,?,?)',
                     [$creditor, $amount, 'Hızlı kayıt: ' . $desc, null,
                      $scopeExplicit ? $scope : 'kisisel', 'borc', jp_today()]);
        return ['id' => $id, 'kind' => 'debt', 'creditor' => $creditor];
    }
    if ($personalPayment) {
        $typ = 'expense';
        if (!$scopeExplicit) $scope = 'kisisel';
    }
    if (!$typ && jp_classify($desc, 'income') === 'borc') $typ = 'borc_giris';
    if (!$typ) {
        // Yön söylenmediyse açıklamadan anla: benzin/yemek/kart vb. gider,
        // geri kalanı (müşteri adı, iş) gelir sayılır.
        $catGuess = jp_classify($desc, 'expense');
        $typ = $catGuess !== 'diger' ? 'expense' : 'income';
    }
    $cat = jp_classify($desc, $typ);
    if ($typ === 'expense' && jp_is_personal_payment_record($desc, $cat) && !$scopeExplicit)
        $scope = 'kisisel';
    $id = jp_run("INSERT INTO jp2_transactions(date,type,scope,category,description,amount,source)
                  VALUES(?,?,?,?,?,?,'quick')", [jp_today(), $typ, $scope, $cat, $desc, $amount]);
    return ['id' => $id, 'kind' => $typ, 'scope' => $scope, 'category' => $cat];
}
function jp_quick_parse(string $text): int {
    return (int)jp_quick_parse_result($text)['id'];
}

// Mevcut kayıtların grubunu açıklamadan yeniden ata (elle değiştirilmiş
// gruplar da açıklamaya göre güncellenir; sadece tam yetkili çalıştırır).
function jp_reclassify_all(): array {
    $changed = 0; $total = 0; $byCat = [];
    foreach (jp_rows('SELECT id,type,scope,category,description FROM jp2_transactions') as $t) {
        $total++;
        $cat = jp_classify((string)$t['description'], (string)$t['type']);
        $byCat[$cat] = ($byCat[$cat] ?? 0) + 1;
        $newType = ($t['type'] === 'income' && $cat === 'borc') ? 'borc_giris' : $t['type'];
        $newScope = ($newType === 'expense'
            && jp_is_personal_payment_record((string)$t['description'], $cat))
            ? 'kisisel' : $t['scope'];
        if ($cat !== $t['category'] || $newType !== $t['type'] || $newScope !== $t['scope']) {
            jp_exec('UPDATE jp2_transactions SET category=?, type=?, scope=? WHERE id=?',
                    [$cat, $newType, $newScope, (int)$t['id']]);
            $changed++;
        }
    }
    arsort($byCat);
    return ['total' => $total, 'changed' => $changed, 'by_category' => $byCat];
}
