# JobPro v2 (PHP + MySQL, 16 Ara 2026)

Yeni JobPro. taskergenius.com/jobpro altında (Bluehost) çalışacak şekilde
frameworksüz PHP (PDO) + MySQL ile yazıldı. Python prototipindeki
(`~/workspace/jobpro-yeni/`) tüm özellikler taşındı.

## Özellikler
- İşler: tek/ortaklı, sınırsız ortak + pay oranı, toplam/alınan/kalan,
  masraf sonrası kâr paylara bölünür (ortak payı/yevmiye ödemesi masraf sayılmaz)
- Kişiler: ortak/çalışan, günlük yevmiye veya saatlik; hak edilen/ödenen/kalan
- Alex saatleri: tarih + başlama/bitiş, iş başına saatlik kazanç
- Gelir/gider: iş/kişisel, işe bağlı/işsiz, kategori, müşteriden alınacak
  bayrağı, kısmi ödeme
- Tekrarlayanlar + vade listesi, "ödendi" akışı
- Borçlarım: kime ne kadar borç, vade/gecikme, kısmi ödeme (ödeme gider
  işlenir, kalan otomatik azalır, bitince kapanır); ana ekranda toplam kalan
- Ana ekran: bugün/hafta/30 gün net, bekleyen tahsilat, kişilere ödenecek
- Hızlı kayıt: `350 gelir Mariam`
- Ajan API'si: anahtarlı REST, kişi bazlı yetki (ortak ajanı sadece ortak
  olduğu işleri görür/girer, kişisel kayıtları göremez)
- Türkçe telefon arayüzü, şifreli giriş

## Kurulum (Bluehost, Alex onayıyla)
1. **Eski program yedeğe alınır, silinmez:** mevcut `jobpro/` klasörü
   `jobpro-eski-yedek/` altına olduğu gibi kopyalanır/taşınır, eski
   veritabanına dokunulmaz. Yedek doğrulanmadan geçiş yapılmaz.
2. cPanel'de MySQL veritabanı + kullanıcı açılır (veya mevcut DB kullanılır;
   tablolar `jp2_` ön ekli olduğu için eskilerle karışmaz).
3. `schema.sql` phpMyAdmin'de çalıştırılır (jp2_ tabloları + Alex kaydı).
4. Bu klasördeki dosyalar yeni `jobpro/` altına yüklenir.
5. `config.example.php` → `config.php` kopyalanır, gerçek DB bilgileri ve
   güçlü arayüz şifresi girilir. **config.php GitHub'a commit edilmez.**
6. Tarayıcıda açılır; ilk API çağrısında admin anahtarı `.api_key_admin`
   dosyasına yazılır (webden erişimi .htaccess engeller; anahtarı alıp
   dosyayı silmek en güvenlisi).
7. Defter aktarımı: `POST api.php?r=/import-ledger` ile `{"csv":"..."}`
   (iki kez çalıştırma, kayıtlar ikiye katlanır).
8. Sorun olursa eski program yedekten aynen geri alınır.

Geçiş ancak Alex onayıyla; önce ayrı adreste/klasörde test, sonra yönlendirme.

## API
Her istekte başlık: `X-Api-Key: <anahtar>` (veya arayüz giriş çerezi).
Adres biçimi: `api.php?r=/summary` — .htaccess ile `/api/summary` de olur.

| Uç | Açıklama |
|---|---|
| `GET /summary` | bugün/hafta/30 gün net, tahsilat, ödenecek, vadeler (tam yetki) |
| `GET/POST /jobs` | iş listesi / yeni iş. Ortaklı: `"partners":[{"person_id":2,"share_pct":50},{"person_id":1,"share_pct":50}]` |
| `GET /jobs/<id>` | toplam/alınan/kalan, masraf, kâr, paylar, Alex saati + saatlik |
| `POST /jobs/<id>/time` | `{"person_id":1,"date":"2026-12-16","start":"09:00","end":"17:00"}` veya çalışan `{"person_id":3,"days":1}` / `{"hours":6}` |
| `POST /jobs/<id>/close` | işi kapat |
| `GET/POST /people` | kişiler + bakiye; yeni kişi `rate_type: daily|hourly`, `rate` |
| `GET/POST /transactions` | gelir/gider; `job_id` boş = işsiz, `scope: is|kisisel`, `receivable:true`, `person_id` + kategori `ortak payi`/`yevmiye` = kişiye ödeme |
| `POST /quick` | `{"text":"350 gelir Mariam"}` |
| `GET/POST /recurring`, `POST /recurring/<id>/paid` | tekrarlayanlar |
| `POST /api-keys` | yeni anahtar; kişi bazlı: `{"label":"ortak ajanı","person_id":2}`, tam yetki: `{"full":true}` |
| `POST /import-ledger` | `{"csv":"..."}` defter aktarımı |
| `GET/POST /debts` | borç listesi (toplam/ödenen/kalan/vade/gecikme) / yeni borç `{"creditor":"Fazlı","total":700}` |
| `GET /debts/<id>` | borç detayı + ödemeler |
| `POST /debts/<id>/pay` | `{"amount":200}` kısmi ödeme; gider işlenir, kalan azalır |

Başka ajana devir: admin anahtarını ona ver, kaldığın yerden devam eder.
Veri programda durur, ajana bağlı değilsin.

## Yerel test
`config.php` içinde `'driver' => 'sqlite'` yaparsan MySQL'siz çalışır
(şema otomatik kurulmaz; test scripti tabloları kurar). Üretimde `mysql`.

## Eksikler
- Arayüzde ortaklı iş açma ve kişiye ödeme formu yok (API'den yapılır).
- Vade bildirimi yok; vadeler ana ekranda listelenir.
- Tekrarlayanlar elle girilir.

## Borçlarım — başlangıç örnekleri (Alex onayıyla eklenir, otomatik seed yok)
```bash
# Fazlı $700
curl -X POST "$BASE/api.php?r=/debts" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"creditor":"Fazlı","total":700,"description":"Arkadaş borcu"}'
# İsimsiz arkadaş $300
curl -X POST "$BASE/api.php?r=/debts" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"creditor":"Arkadaş","total":300,"description":"Arkadaş borcu"}'
# Canadian Tire kart minimumu $523,26 (gecikmiş, vade 15 Ara 2026)
curl -X POST "$BASE/api.php?r=/debts" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"creditor":"Canadian Tire","total":523.26,"description":"Kart minimumu","due_date":"2026-12-15","category":"kart"}'
# TD Visa minimumu $130,70 (vade 21 Ara 2026)
curl -X POST "$BASE/api.php?r=/debts" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"creditor":"TD Visa","total":130.70,"description":"Kart minimumu","due_date":"2026-12-21","category":"kart"}'
# Ödeme örneği (kısmi): 1 no'lu borca $200
curl -X POST "$BASE/api.php?r=/debts/1/pay" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"amount":200}'
```

## GitHub Actions deploy (16 Ara 2026)
Workflow: `.github/workflows/deploy-jobpro-v2.yml`
- `jobpro-v2` dalına push → FTP (ftps) ile `jobpro-test/` klasörüne deploy.
- `main`'e merge/push → FTP ile `jobpro/` klasörüne deploy. Canlı iş
  `production-v2` environment'ına bağlıdır; merge'den önce
  Settings > Environments > production-v2 altında **Required reviewers
  (Alex)** tanımlanmalıdır, yoksa merge anında deploy başlar.
- `config.php` workflow'da secret'lardan üretilir, repo'ya commit edilmez.
  `schema.sql`, `README.md`, `config.example.php` deploy'a dahil değildir
  (şema phpMyAdmin'de bir kez çalıştırılır).
- **Çakışma uyarısı:** Eski `.github/workflows/deploy.yml` main push'unda
  hâlâ çalışır ve eski kodu canlıya yükler. Merge öncesi o workflow
  devre dışı bırakılmalı/güncellenmelidir.

### Secret'lar
Eski workflow (`deploy.yml`) `production` environment secret'larını
kullanıyor: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`,
`FTP_DEPLOY_DIR`, `APP_URL`, `APP_TIMEZONE`, `APP_ROOT_PATH`, `DB_HOST`,
`DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `MIGRATE_TOKEN`,
`GEMINI_API_KEY`, `GEMINI_MODEL`, `AI_PROVIDER`. Environment secret'ları
başka environment'dan okunamaz; değerler görülemez/kopyalanamaz.

Yeni workflow için Alex'in yapması gerekenler:
1. Settings > Environments altında `jobpro-test` ve `production-v2`
   environment'larını aç; `production-v2`'ye Required reviewers ekle.
2. Her iki environment'a şu secret'ları gir:
   - `FTP_PASSWORD` — taskerhidir@taskergenius.com FTP şifresi
     (bilinmiyorsa cPanel > FTP Accounts'tan resetle).
     `FTP_SERVER`/`FTP_USERNAME` opsiyonel; boşsa workflow
     ftp.atsizglobal.com / taskerhidir@taskergenius.com kullanır.
   - `DB_NAME` = `atsizglo_jobprov2`
   - `DB_USER` = `atsizglo_jobprov2`
   - `DB_PASSWORD` — bu kullanıcının şifresi (bilinmiyorsa cPanel >
     MySQL Databases'ten resetle; eski workflow'daki adı `DB_PASS` idi,
     yeni workflow `DB_PASSWORD` bekler).
   - `APP_PASSWORD` — arayüz giriş şifresi, güçlü bir şifre seç.
   - `DB_HOST` opsiyonel; boşsa `localhost`.
3. `schema.sql`'i phpMyAdmin'de `atsizglo_jobprov2` üzerinde bir kez çalıştır.
