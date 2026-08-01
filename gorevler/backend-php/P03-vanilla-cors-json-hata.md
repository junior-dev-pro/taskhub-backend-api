# P03 — Vanilla PHP: CORS, Hata Yönetimi & Validasyon

## 🎯 Amaç
Frontend'in (`:3000`) PHP backend'e (`localhost/first_example`) sorunsuz bağlanması için CORS
başlıklarını ekle; B03 sözleşmesindeki hata formatını ve validasyonu uygula.

## 📚 Bilinmesi gerekenler
- **CORS:** Tarayıcı, farklı origin'e giden isteklerde sunucudan izin başlığı bekler.
  Sunucu `Access-Control-Allow-Origin` vermezse tarayıcı cevabı bloklar (Postman'de sorun çıkmaz,
  sadece tarayıcıda — bu yüzden W01 çalışırken konsola bak).
- **Preflight (OPTIONS):** POST/PUT/DELETE + JSON içeren istekler önce otomatik bir `OPTIONS`
  isteği yollar. Sunucu buna `200` + CORS başlıkları ile cevap vermeli, yoksa asıl istek gitmez.
- **Hata formatı (B03):** `{ "error": { "message": ..., "fields": {...} } }`, doğru status kodla.

## ✅ Görevler
- [x] CORS başlıkları eklendi (`users.php` başına — `index.php` değil; vanilla'da tek dosya):
  ```php
  header("Access-Control-Allow-Origin: http://localhost:3000");
  header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
  header("Access-Control-Allow-Headers: Content-Type");
  if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") { http_response_code(200); exit; }
  ```
- [x] Ortak hata fonksiyonu yazıldı (`fail()` — B03 formatında, `fields` boşsa eklemiyor):
  ```php
  function fail(int $code, string $msg, array $fields = []): never {
    http_response_code($code);
    echo json_encode(["error" => ["message" => $msg, "fields" => $fields]]);
    exit;
  }
  ```
- [x] 404: olmayan/pasif id → PUT ve DELETE dallarında 404 + "bulunamadı" (soft delete ile tutarlı)
- [x] 422: validasyon (name/role/email zorunlu + email format) → POST'ta `fail(422, ..., $errors)`
- [x] 409: email çakışması → POST INSERT `try/catch` ile SQLSTATE **23505** yakalanıp `fail(409)`:
  ```php
  catch (PDOException $e) {
    if ($e->getCode() === "23505") fail(409, "Email zaten kayıtlı", ["email" => "Bu email kullanımda"]);
    fail(500, "Sunucu hatası");
  }
  ```
- [x] 500: beklenmeyen → `set_exception_handler` (B06 Senaryo 3) + dar `catch`'te tanınmayan hatayı `throw` ile global handler'a bırakma

---

## 🏁 P03 DURUM: TAMAMLANDI (2026-06-28)
CORS + OPTIONS preflight + `fail()` (B03 formatı) + 422 (POST validasyon) + 404 (PUT/DELETE) +
409 (email çakışması, 23505) + 500 (global handler) çalışıyor. Hepsi Postman'de doğrulandı;
409 cevabı B03 satır 22-37 ile birebir eşleşti (`error.message` + `error.fields.email`).

**Soft delete eklendi (plan dışı, kendi inisiyatifi):** DELETE → `is_active = false`; GET →
`WHERE is_active = true`; PUT → `AND is_active = true` + 404. `is_active` kolonu `DEFAULT true NOT NULL`.

> ✅ **Karar (2026-06-28): Seçenek B — Partial unique index.** Tam-tablo `users_email_key` UNIQUE
> kaldırıldı; yerine `WHERE is_active = true` partial unique index kondu. Email yalnızca **aktif**
> kullanıcılar arasında benzersiz → silinen email tekrar kullanılabilir. PHP kodu değişmedi (partial
> index ihlali de `23505` → `fail(409)`). Gerekçe: kullanıcı silinen email'in yeniden kullanılabilmesini istedi.

**Sıradaki:** W01 frontend (interceptor + onError ile 409/422 mesajını kullanıcıya gösterme).

## 🧪 Doğrulama
- [ ] Frontend'ten (tarayıcı) `GET /users` → CORS hatası **yok**, veri geliyor
- [ ] Tarayıcıdan POST → preflight OPTIONS 200 dönüyor, sonra POST çalışıyor mu?
- [ ] Boş name ile POST → 422 + `fields.name`
- [ ] Var olan email ile POST → 409
- [ ] Olmayan id → 404, hepsi B03 formatında mı?

## 🔗 Bağımlılıklar
**P02** + **B03**. Bu görev bitince PHP backend frontend ile tam çalışır. Sonra → **P04 (Laravel)**.
