# P02 — Vanilla PHP: users CRUD

## 🎯 Amaç
P01'deki router üzerine B02 sözleşmesindeki 5 endpoint'i elle implemente et. PDO prepared
statement ile PostgreSQL'e bağlan. "Mutlu yol"u (geçerli istekler) çalıştır; hata yolları → P03.

## 📚 Bilinmesi gerekenler
- **Prepared statement:** `$stmt = $pdo->prepare("... WHERE id = ?"); $stmt->execute([$id]);`
  Kullanıcı verisini asla SQL string'ine elle yapıştırma (injection riski).
- **İstek gövdesini okuma:** JSON body → `json_decode(file_get_contents("php://input"), true)`.
- **Status kod:** `http_response_code(201)` vb.
- **RETURNING (PG'ye özgü):** `INSERT ... RETURNING id, name, role, email` ile eklenen satırı
  aynı sorguda geri alırsın — MySQL'deki `lastInsertId()` + ikinci SELECT derdine gerek yok.

## ✅ Görevler (B02 sözleşmesine birebir)
- [x] `GET /users` → tüm kayıtlar, `200` + `User[]` ✅ (bkz. aşağıdaki uygulama günlüğü)
- [ ] `GET /users/{id}` → tek kayıt, `200` + `User` (yoksa 404 → P03'te netleştir)
- [ ] `POST /users` → ekle, `201` + oluşan `User`:
  ```php
  $stmt = db()->prepare(
    "INSERT INTO users (name, role, email) VALUES (?, ?, ?) RETURNING id, name, role, email"
  );
  $stmt->execute([$body["name"], $body["role"], $body["email"]]);
  http_response_code(201);
  echo json_encode($stmt->fetch());
  ```
- [ ] `PUT /users/{id}` → güncelle, `200` + güncel `User`
- [ ] `DELETE /users/{id}` → sil, `204` (boş gövde)
- [ ] Her cevabın `Content-Type: application/json` döndüğünden emin ol
- [ ] Dönen JSON'un alanları **tam olarak** `{ id, name, role, email }` olsun (frontend tipiyle aynı)

Örnek (GET /users):
```php
$stmt = db()->query("SELECT id, name, role, email FROM users ORDER BY id");
http_response_code(200);
echo json_encode($stmt->fetchAll());
```

## 🧪 Doğrulama (Thunder Client / Postman ile)
- [ ] `GET /users` → B04'te eklenen 3 kullanıcı geliyor mu?
- [ ] `POST /users` (geçerli body) → 201 + yeni kayıt, `GET` ile listede görünüyor mu?
- [ ] `PUT /users/{id}` → alanlar güncelleniyor mu?
- [ ] `DELETE /users/{id}` → 204, sonra `GET /users/{id}` → (P03'te) 404
- [ ] Frontend W01 ile bağlan → kullanıcılar gerçek DB'den listeleniyor mu?

## 🔗 Bağımlılıklar
**P01** sonrası. Hata yolları + CORS → **P03**.

---

## 📝 Uygulama günlüğü (gerçekte ne yaptık)

> Not: Plandaki `db()` router yerine daha basit bir yapı kurduk:
> `db.php` bağlantıyı döndürür, `users.php` metoda göre dallanır. Öğrenme için bu daha şeffaf.

### ✅ GET /users — `users.php` (blok blok)

**Blok 1 — Cevabın tipini ilan et**
```php
header('Content-Type: application/json; charset=utf-8');
```
- Tarayıcıya/istemciye "ben sana JSON göndereceğim, HTML değil" der.
- En başta, tek yerde söyleriz; tüm metotlar (GET/POST/...) bu başlığı paylaşır.
- `charset=utf-8` → Türkçe karakterler (Yağmur, Ayşe) bozulmasın.

**Blok 2 — Bağlantıyı al**
```php
$pdo = require __DIR__ . '/db.php';
```
- `db.php` çalışır, `.env`'i okur, PostgreSQL'e bağlanır ve `$pdo` nesnesini **return** eder.
- Burada o nesneyi yakalıyoruz. Bağlantı mantığı `db.php`'de; `users.php` onu sadece kullanır (tek sorumluluk).

**Blok 3 — Hangi HTTP metodu geldi?**
```php
$method = $_SERVER['REQUEST_METHOD'];
```
- Aynı adres (`/users.php`) GET/POST/PUT/DELETE alabilir. `$_SERVER['REQUEST_METHOD']` hangisi olduğunu söyler.
- REST'in temeli: **kaynak aynı (users), eylemi metot belirler.**

**Blok 4 — GET dalı: listele**
```php
case 'GET':
    $users = $pdo->query("SELECT id, name, role, email FROM users ORDER BY id")->fetchAll();
    echo json_encode($users, JSON_UNESCAPED_UNICODE);
    break;
```
- `query()` → sabit (kullanıcı verisi içermeyen) SELECT'i çalıştırır.
- `SELECT *` değil, sütunları **tek tek** yazdık: `created_at`'i frontend'e göndermeyiz; ileride şifre gibi alan eklenirse `*` onu sızdırırdı.
- `fetchAll()` → tüm satırları dizi olarak alır (db.php'de FETCH_ASSOC ayarladık → `['id'=>1,'name'=>...]`).
- `json_encode(..., JSON_UNESCAPED_UNICODE)` → diziyi JSON metnine çevirir; flag Türkçe karakterleri `ç` gibi kaçırmadan düz yazar.

**Blok 5 — Desteklenmeyen metot: 405**
```php
default:
    http_response_code(405);
    echo json_encode(['error' => "$method metodu desteklenmiyor"]);
```
- POST/PUT/DELETE'i henüz yazmadık. Gelirlerse sessiz kalmıyoruz → **405 Method Not Allowed**.
- Status kodu API'nin "konuşma dili": istemci 405'i görünce "bu metot burada geçersiz" anlar.

**Doğrulama:** `http://localhost:8080/first_example/users.php` → 3 kullanıcı JSON döndü ✅

### ✅ POST /users — `users.php` (blok blok)

**Verilen kararlar:** name+role+email üçü zorunlu · email formatı `filter_var` ile kontrol ·
tekrar email (UNIQUE/409) → P03'e bırakıldı.

**Blok 1 — Gövdeyi oku**
```php
$body = json_decode(file_get_contents("php://input"), true);
```
- `php://input` = ham istek gövdesi akışı (GET'te boş, POST'ta dolu). axios JSON'u burada belirir.
- `json_decode(..., true)` → JSON metnini **ilişkisel diziye** çevirir (`$body['name']` erişimi için `true` şart).
- `$_POST` kullanmadık: o sadece form-encoded veriyi parse eder, JSON'u değil.

**Blok 2 — Guard clause (geçersizse 400 + break)**
```php
if (empty($body['name']) || empty($body['role']) || empty($body['email'])
    || !filter_var($body['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'name, role ve geçerli bir email zorunludur'], JSON_UNESCAPED_UNICODE);
    break;
}
```
- `||` ile zincir: alanlardan biri boş **veya** email formatı bozuksa içeri gir.
- `empty()` → "anahtar yok" + "boş string"i birlikte yakalar. `||` kısa devre: email boşsa `filter_var` hiç çalışmaz.
- **400** = istemci hatası (sen bozuk veri yolladın), 500 değil.
- **`break;` kritik** → `switch`'ten çık, aşağıdaki INSERT'e akma.
- ⚠️ İlk denemede INSERT yanlışlıkla `if` İÇİNE konmuştu (geçersiz veriyi ekleyip sonra 400 dönüyordu).
  Ders: `if` bloğu = "geçersiz yol"; INSERT `if`'ten SONRA olmalı (oraya sadece geçerli veri ulaşır).

**Blok 3 — Prepared statement ile ekle**
```php
$stmt = $pdo->prepare(
  "INSERT INTO users (name, role, email) VALUES (?, ?, ?) RETURNING id, name, role, email");
$stmt->execute([$body['name'], $body['role'], $body['email']]);
```
- `?` yer tutucu + `execute([...])` → değerler SQL'den **ayrı kanaldan** gider = SQL injection imkânsız.
  String birleştirme (`"... '$body[name]' ..."`) ASLA yapılmaz.
- `RETURNING` (PG'ye özgü) → eklenen satırı (DB'nin ürettiği id dahil) aynı sorguda geri verir.

**Blok 4 — 201 + oluşan kaydı döndür**
```php
http_response_code(201);
echo json_encode($stmt->fetch(), JSON_UNESCAPED_UNICODE);
break;
```
- **201 Created** = "başarılı VE yeni kaynak oluştu" (200'den daha dürüst).
- `$stmt->fetch()` → RETURNING'in verdiği tek satırı alır.

**Doğrulama:**
- `Invoke-RestMethod -Method Post ... -Body '{...}'` → `id:4` ile yeni kayıt döndü ✅
- `curl.exe -i -X POST ... -d '{eksik}'` → `HTTP/1.1 400 Bad Request` + hata mesajı ✅
- Not: `Invoke-RestMethod` 4xx'te exception fırlatır; hata gövdesini görmek için `curl.exe -i` kullanıldı.

### ✅ PUT /users?id=N — güncelle

**Yeni konu: URL'den id okuma.** Vanilla PHP'de query string yöntemi (`?id=5`):
```php
$id = $_GET['id'] ?? null;
if (!$id) { http_response_code(400); echo json_encode([...]); break; }
```
- `$_GET['id']` → `?id=5`'ten 5'i alır. `?? null` → parametre yoksa warning yerine null (sonra guard yakalar).
- (Gerçek REST `/users/5` path ister; o Apache rewrite gerektirir → **Laravel'de (P05)** hazır gelecek. Şimdilik query string.)

**UPDATE (POST'tan farkları):**
```php
$stmt = $pdo->prepare("UPDATE users SET name=?, role=?, email=? WHERE id=? RETURNING id, name, role, email");
$stmt->execute([$body['name'], $body['role'], $body['email'], $id]);
http_response_code(200);                 // 201 değil — var olanı güncelledik
echo json_encode($stmt->fetch(), JSON_UNESCAPED_UNICODE);
```
- `WHERE id = ?` **hayati**: olmazsa UPDATE tüm tabloyu değiştirir.
- `execute`'a **4** değer: 3 SET + 1 WHERE. Sıra `?`'lerle birebir.
- **200** (POST'ta 201). Body okuma + validasyon POST'un aynısı (tekrar görünür — ileride fonksiyona çıkarılabilir).
- **Doğrulama:** `Invoke-RestMethod -Method Put ...?id=4 -Body '{...}'` → 200 + güncel kayıt; tarayıcı GET'te id=4 değişmiş ✅

### ✅ DELETE /users?id=N — sil (404 dahil)

Kullanıcı plandan ileri gidip **404 yolunu** da ekledi (P03'ten öne çekildi):
```php
$id = $_GET['id'] ?? null;
if (!$id) { http_response_code(400); ...; break; }

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ? RETURNING id");
$stmt->execute([$id]);
$deleted = $stmt->fetch();

if ($deleted) {
    http_response_code(204);             // silindi, gövde boş (echo YOK)
} else {
    http_response_code(404);             // o id'de kayıt yoktu
    echo json_encode(['error' => "id'si $id olan kullanıcı bulunamadı"], JSON_UNESCAPED_UNICODE);
}
break;
```
- `DELETE ... RETURNING id` → silinen satırın id'sini verir; **hiç silinmediyse** `fetch()` false → o id yoktu → **404**.
- **204 No Content**: başarılı + kasıtlı boş gövde (silinen kayıt zaten yok, dönecek şey yok).
- DELETE body okumaz: hedef `id` URL'den gelir, taşınacak veri yok.
- **Idempotent:** aynı DELETE tekrarı hata vermez (2. kez 404 döner, çökmez).
- **Doğrulama:** ekle→sil→`HTTP 204`; aynı id tekrar sil→`HTTP 404` + mesaj ✅

---

### ✅ GET dinamik filtre (?id, ?role) + injection fix — "koşul dizisi" deseni

Kullanıcının kendi senaryosu (B06 Senaryo 2). Önce yanlış (string birleştirme) yapıldı, sonra düzeltildi:
```php
$conditions = [];  $params = [];
$id   = $_GET['id']   ?? null;   // ?? null → "undefined key" uyarısını önler (Senaryo 1)
$role = $_GET['role'] ?? null;

if (!empty($id) && is_numeric($id)) { $conditions[] = "id = ?";   $params[] = $id; }
if (!empty($role))                  { $conditions[] = "role = ?"; $params[] = $role; }

$where = $conditions ? "WHERE " . implode(" AND ", $conditions) : "";
$stmt  = $pdo->prepare("SELECT id, name, role, email FROM users $where ORDER BY id");
$stmt->execute($params);
```
- **Injection fix:** `" id = '".$id."'"` (string birleştirme) → `"id = ?"` + `$params[]`. Değer ayrı kanaldan.
- **`1=1` kaldırıldı → `implode(" AND ", $conditions)`:** ayıraç sadece elemanlar ARASINA girer →
  baştaki AND sorunu yok. Filtre yoksa `$where=""` → `WHERE` hiç eklenmez (tüm liste).
- **Genişletme bedava:** yeni filtre = 2 satır (`$conditions[]` + `$params[]`); SQL gövdesi değişmez.
- **🐞 Yaşanan hata:** `"WHERE"` (boşluksuz) → `WHEREid=$1` → "syntax error at or near =". Ders:
  dinamik SQL'de kelime sınırı boşlukları en sık hata; hata mesajı üretilen SQL'i gösterir (var_dump ile de görülür).

## 🏁 P02 DURUM: TAMAMLANDI
4 metot + validasyon (400) + bulunamadı (404) çalışıyor. Test araçları: `Invoke-RestMethod`
(mutlu yol), `curl.exe -i` (status kodu/hata gövdesi görmek için — IRM 4xx'te exception atar).
**Sıradaki:** P03 (CORS — frontend'in bu API'ye erişebilmesi) + W01 (frontend-lab bağlama).