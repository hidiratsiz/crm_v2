# JobPro v2 (PHP + MySQL, 16 Ara 2026)

Yeni JobPro. taskergenius.com/jobpro altında (Bluehost) çalışacak şekilde
frameworksüz PHP (PDO) + MySQL ile yazıldı. Python prototipindeki
(`~/workspace/jobpro-yeni/`) tüm özellikler taşındı.

## Özellikler
- İşler: tek/ortaklı, sınırsız ortak + pay oranı, toplam/alınan/kalan,
  masraf sonrası kâr paylara bölünür (ortak payı/yevmiye ödemesi masraf sayılmaz)
- Kişiler: müşteri/ortak/çalışan. Müşteride toplam iş/alınan/kalan bağlı
  gelir ve iş kayıtlarından hesaplanır; ortak/çalışanda günlük yevmiye veya
  saatlik ücretle hak edilen/ödenen/kalan gösterilir. Geçmiş ortak/yevmiye
  ödemesi hak edilmiş sayılır, eksi kalan gösterilmez (fazla ödeme ayrı).
- Alex saatleri: tarih + başlama/bitiş, iş başına saatlik kazanç
- Gelir/gider: iş/özel (kişisel)/belirsiz ana grupları, altında alt gruplar
  (benzin, yemek, malzeme, kart ödemesi, borç, araba, ev, telefon, sigorta,
  banka, reklam, ortak payı, yevmiye, platform, müşteri). Grup açıklamadan
  anahtar kelimeyle otomatik atanır (`jp_classify`), elle değiştirilebilir.
  Filtre: arama, tarih aralığı (bu ay/son 30 gün/tümü), iş-özel, gelir-gider,
  grup; toplamlar filtreye göre güncellenir. Liste ana grup > alt grup
  açılır-kapanır başlıklarla, içinde tarihe göre en yeni üstte.
- Ana ekran: içinde bulunulan ayın toplamı (gelir, iş gideri, özel gider,
  belirsiz varsa o da, net) + ayın grup dökümü; altında bugün/son hafta/
  son 30 gün (gider sadece iş).
- Ana sayfadaki her toplam tıklanabilir: tıklayınca ilgili sekme, o toplamın
  dönem + tür + grup filtresi otomatik uygulanmış açılır (bu ay/bugün/son
  hafta/son 30 gün gelir, iş/özel/belirsiz gider, alt gruplar, net, borç
  girişi; bekleyen tahsilat → İşler, kişilere ödenecek → Kişiler, toplam
  kalan borç ve borç vadeleri → Borçlarım, tekrarlayan vadeler →
  Tekrarlayan). Listede kayıtlar kişi/iş adıyla görünür, üstte başlık +
  "Ana sayfaya dön" ve filtreyi temizleme düğmesi vardır. Dönem neti
  listede de aynı tanımla süzülür (gelir - yalnızca iş gideri).
- Borç girişi (`type: borc_giris`): eski aktarım kayıtlarında alınan borç
  listede görünür ama gelir ve net toplamlarına katılmaz.
- Tekrarlayanlar + vade listesi, "ödendi" akışı. Kredi kartı minimumları,
  araba ödemeleri, mortgage ve sigortalar borç değildir; düzenli ödemelerde
  kişisel gider olarak işaretlenir.
- Borçlarım: sadece kişilerden veya kurumlardan alınan borçlar. Kime ne
  kadar borç, vade/gecikme, kısmi ödeme (ödeme gider işlenir, kalan otomatik
  azalır, bitince kapanır). Kart, araba, mortgage ve sigorta borç olarak
  açılamaz.
- Ana ekran: bugün/son 1 hafta/son 1 ay gelir, yalnızca iş gideri ve net
  (kişisel/belirsiz giderler hariç), bekleyen tahsilat, kişilere ödenecek
- Hızlı kayıt tek satır: `50 benzin`, `350 Mariam`, `20 özel kahve`,
  `700 borç Fazlı`, `250 TD Visa kart` (eski `350 gelir Mariam` biçimi de
  çalışır; yön/grup açıklamadan anlaşılır). "Borç" geçen kayıt Borçlar
  bölümüne gider; kart/mortgage/sigorta/araba ödemesi kişisel gider olur.
  "Borç ödemesi Fazlı" açık borcu azaltır.
- Ajan API'si: anahtarlı REST, kişi bazlı yetki (ortak ajanı sadece ortak
  olduğu işleri görür/girer, kişisel kayıtları göremez)
- Türkçe telefon arayüzü, şifreli giriş
- Listeleme + düzenleme + silme: borçlar, işler, kişiler, gelir/gider,
  tekrarlayanlar (silmede onay sorulur; bağlı kayıtlar tutarlı temizlenir,
  Alex silinemez). Tüm kartlarda tarih görünür ve listeler tarihe göre
  en yeni üstte sıralanır; kişilerde tarih son bağlı işlem, tekrarlayanlarda
  sonraki vade tarihidir. Ana ekran vadeleri borç + tekrarlayan birlikte,
  en yakın vade üstte gösterir.

## Kurulum (Bluehost, Alex onayıyla)
1. **Eski program yedeğe alınır, silinmez:** mevcut `jobpro/` klasörü
   `jobpro-eski-yedek/` altına olduğu gibi kopyalanır/taşınır, eski
   veritabanına dokunulmaz. Yedek doğrulanmadan geçiş yapılmaz.
2. cPanel'de MySQL veritabanı + kullanıcı açılır (veya mevcut DB kullanılır;
   tablolar `jp2_` ön ekli olduğu için eskilerle karışmaz).
3. `schema.sql` phpMyAdmin'de çalıştırılır (jp2_ tabloları + Alex kaydı).
   **Not (16 Ara 2026):** Giriş (login) veritabanı gerektirmez, şifre
   config'den kontrol edilir; ama giriş sonrası tüm ekranlar DB ister.
   schema çalıştırılmadan giriş yapılsa bile ana ekran
   "Veritabanı hazır değil: schema.sql çalıştırılmalı" hatası gösterir.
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
| `GET /summary` | bugün/son 7 gün/son 30 gün gelir + yalnızca iş gideri (`business_expense`) + net, tahsilat, ödenecek, vadeler (tam yetki) |
| `GET/POST /jobs` | iş listesi / yeni iş. Ortaklı: `"partners":[{"person_id":2,"share_pct":50},{"person_id":1,"share_pct":50}]` |
| `GET /jobs/<id>` | toplam/alınan/kalan, masraf, kâr, paylar, Alex saati + saatlik |
| `POST /jobs/<id>/time` | `{"person_id":1,"date":"2026-12-16","start":"09:00","end":"17:00"}` veya çalışan `{"person_id":3,"days":1}` / `{"hours":6}` |
| `POST /jobs/<id>/close` | işi kapat |
| `GET/POST /people` | kişiler + bakiye; `role: customer|partner|worker` (eski `musteri` de kabul), `rate_type: daily|hourly`, `rate`. Müşteride `job_total/received/remaining/overpaid`, ortak/çalışanda `owed/paid/balance` |
| `GET/POST /transactions` | gelir/gider; filtre `?from=&to=&scope=&category=&type=&q=`; `job_id` boş = işsiz, `scope: is|kisisel|belirsiz`, kategori boş/`otomatik` ise açıklamadan atanır, `receivable:true`, `person_id` + kategori `ortak payi`/`yevmiye` = kişiye ödeme |
| `POST /transactions/reclassify` | tüm kayıtların grubunu açıklamadan yeniden ata |
| `GET /categories` | grup listesi (anahtar + Türkçe etiket) |
| `POST /quick` | `{"text":"50 benzin"}`, `{"text":"700 borç Fazlı"}` (borç açar) veya `{"text":"250 TD Visa kart"}` (kişisel gider) |
| `GET/POST /recurring`, `POST /recurring/<id>/paid` | tekrarlayanlar; kart/araba/mortgage/sigorta kişisel gider işaretlenir |
| `POST /api-keys` | yeni anahtar; kişi bazlı: `{"label":"ortak ajanı","person_id":2}`, tam yetki: `{"full":true}` |
| `POST /import-ledger` | `{"csv":"..."}` defter aktarımı |
| `GET/POST /debts` | kişi/kurum borçları listesi (toplam/ödenen/kalan/vade/gecikme) / yeni borç `{"creditor":"Fazlı","total":700}`; kart/araba/mortgage/sigorta reddedilir |
| `GET /debts/<id>` | borç detayı + ödemeler |
| `POST /debts/<id>/pay` | `{"amount":200}` kısmi ödeme; gider işlenir, kalan azalır |
| `PUT/PATCH /jobs/<id>`, `/people/<id>`, `/transactions/<id>`, `/recurring/<id>`, `/debts/<id>` | düzenle (kısmi alan gönderilebilir; işte `partners` da güncellenir) |
| `DELETE /jobs/<id>`, `/people/<id>`, `/transactions/<id>`, `/recurring/<id>`, `/debts/<id>` | sil (bağlı kayıtlar temizlenir; borç silinince ödeme giderleri, iş silinince bağlı gelir/gider de gider) |

PUT/PATCH/DELETE engellenirse aynı uçlara `POST` + `{"_method":"DELETE"}`
biçimi de kabul edilir.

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
# Kart ödemesi borç değildir: düzenli ödeme / kişisel gider olarak eklenir.
# TD Visa kart ödemesi $250 (vade 21 Ara 2026)
curl -X POST "$BASE/api.php?r=/recurring" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"name":"TD Visa kart ödemesi","amount":250,"category":"kart","scope":"kisisel","interval_days":30,"next_due":"2026-12-21"}'
# Ödeme örneği (kısmi): 1 no'lu borca $200
curl -X POST "$BASE/api.php?r=/debts/1/pay" -H "X-Api-Key: $KEY" -H 'Content-Type: application/json' \
  -d '{"amount":200}'
```

## GitHub Actions deploy (16 Ara 2026, eski secret'lar)
Workflow: `.github/workflows/deploy-jobpro-v2.yml`
- `jobpro-v2` dalına push → FTP (ftps) ile `jobpro-test/` klasörüne deploy.
- `main`'e merge/push → FTP ile `jobpro/` klasörüne deploy.
  **Merge = Alex onayı; onaysız merge yapılmaz.**
- **Alex kararı: eski secret'lar kullanılır.** İki iş de mevcut
  `production` environment'ına bağlıdır; yeni environment açılmaz.
  FTP bilgileri eski secret'lardan gelir: `FTP_SERVER`, `FTP_USERNAME`,
  `FTP_PASSWORD`. `DB_HOST` de eski secret.
  - Not: `production` environment'ında Required reviewers veya
    deployment-branch kısıtı varsa test deploy da onay bekleyebilir ya da
    dal kısıtına takılabilir. Settings > Environments > production
    kontrol edilmeli.
- Yeni veritabanı farklı olduğu için `DB_NAME`/`DB_USER` secret'ları
  **kullanılmaz** (onlar eski DB'yi gösterir); workflow'da sabit yazılır:
  `atsizglo_jobprov2` / `atsizglo_jobprov2`.
- `config.php` workflow'da secret'lardan üretilir, repo'ya commit edilmez.
  `schema.sql`, `README.md`, `config.example.php` deploy'a dahil değildir
  (şema phpMyAdmin'de bir kez çalıştırılır).
- **Çakışma uyarısı:** Eski `.github/workflows/deploy.yml` main push'unda
  hâlâ çalışır ve eski kodu canlıya yükler. Merge öncesi o workflow
  devre dışı bırakılmalı/güncellenmelidir.

### Kalan tek çakışma: yeni DB kullanıcısının şifresi
Yeni kullanıcı `atsizglo_jobprov2` şifresi eski `DB_PASS` secret'ından
farklı. İki çözümden biri:
1. **Tek yeni secret (önerilen):** `production` environment'ına
   `DB_PASS_V2` adında secret ekle, değeri yeni kullanıcının şifresi
   (bilinmiyorsa cPanel > MySQL Databases'ten resetleyip o değeri gir).
   Workflow `DB_PASS_V2` varsa onu, yoksa eski `DB_PASS`'i kullanır.
2. **Sıfır yeni secret:** cPanel'de `atsizglo_jobprov2` kullanıcısının
   şifresini eski `DB_PASS` değeriyle aynı yap. (Secret değeri GitHub'da
   görünmez; şifreyi biliyorsan bu yol çalışır, bilmiyorsan 1. yol.)

### Arayüz şifresi (APP_PASSWORD)
- `APP_PASSWORD` secret'ı girilirse arayüz şifresi o olur (önerilen,
  tek yeni secret daha).
- Girilmezse workflow mevcut `MIGRATE_TOKEN` secret'ını arayüz şifresi
  olarak kullanır; böylece sıfır yeni secret ile de çalışır ama giriş
  şifren migrate token'ınla aynı olur.

### Alex'in hâlâ yapması gereken minimum şeyler
1. Workflow dosyasını GitHub'a ekle (Deli'nin GitHub App'inde workflows
   yazma izni yok): repo > `jobpro-v2` dalı > `.github/workflows/`
   altına `deploy-jobpro-v2.yml` dosyasını web arayüzünden oluştur/yapıştır.
   (Alternatif: GitHub App'e workflows izni ver, Deli push etsin.)
2. `production` environment'ına `DB_PASS_V2` secret'ını ekle
   (veya yukarıdaki 2. yol). İstersen `APP_PASSWORD` da ekle.
3. `schema.sql`'i phpMyAdmin'de `atsizglo_jobprov2` üzerinde bir kez çalıştır.
4. Merge öncesi eski `deploy.yml`'i devre dışı bırak.

<!-- deploy tetikleme: DB_PASS_V2 + schema sonrasi test deploy, 2026-12-16 -->

<!-- deploy tetikleme: 16 Ara 2026 APP_PASSWORD guncellendi -->

<!-- deploy tetikleme: APP_PASSWORD production environment guncellemesi sonrasi, 16 Ara 2026 -->

## Arayüz sadeleştirme (17 Ara 2026)
Telefon öncelikli köklü görsel iyileştirme: 5 sekme (Ana, Kayıtlar,
Borçlar, İşler, Diğer; kişiler ve düzenli ödemeler Diğer altında),
ana sayfada bu ay net büyük + gelir/iş gideri/özel gider kartları,
her ekranda + butonuyla hızlı kayıt, formlar katlanmış, sade Türkçe,
gelir yeşil / gider kırmızı / borç sarı, yüklenme ve boş durumlar,
yapışkan grup başlıkları. İşlevler aynı: filtre, düzenle/sil,
gruplama, tıklanabilir toplamlar.
