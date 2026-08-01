# P01 — Vanilla PHP: Yapı, PDO & Basit Router

## 🎯 Amaç
`first_example` klasöründe (şu an sadece `index.php` var) elle bir mini REST altyapısı kur:
JSON cevap, PostgreSQL bağlantısı (PDO), ve metoda+URL'ye göre yönlendiren basit bir router.
Framework kullanmadan "altta ne olduğunu" gör.

## 📚 Bilinmesi gerekenler
- **XAMPP/Apache:** `c:\xampp\htdocs\first_example` → `http://localhost/first_example`. Apache
  `.php` dosyalarını çalıştırır; ayrı bir "dev server" başlatmana gerek yok (Node'dan farklı).
- **PDO:** PHP'nin modern, güvenli DB katmanı. **Prepared statement** ile SQL injection'ı engeller.
  PostgreSQL için DSN ön eki `pgsql:` olur (MySQL'de `mysql:` idi — tek fark bu denecek kadar taşınabilir).
- **JSON API:** `header("Content-Type: application/json")` + `echo json_encode($data)`.
- **Router mantığı:** `$_SERVER["REQUEST_METHOD"]` (GET/POST...) + URL yolu → doğru fonksiyon.
- **.htaccess rewrite:** `/users/5` gibi URL'leri tek giriş noktasına (`index.php`) yönlendirmek için.

## ✅ Görevler
- [ ] `first_example/` altında yapı oluştur:
  ```
  first_example/
  ├── index.php          # giriş noktası + router
  ├── db.php             # PDO bağlantısı
  ├── .htaccess          # tüm istekleri index.php'ye yönlendir
  └── .env               # DB bilgileri (commit etme!)
  ```
- [ ] `db.php` — PDO bağlantısı (B04'teki bilgilerle: host 127.0.0.1, port 5432, db `ogrenme`,
      user `postgres`; şifreyi `.env`'den oku):
  ```php
  <?php
  function db(): PDO {
    $pdo = new PDO("pgsql:host=127.0.0.1;port=5432;dbname=ogrenme", "postgres", "SIFREN");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
  }
  ```
  > Çalışması için `php.ini`'de `pdo_pgsql` açık olmalı (B04'te yaptın).
- [ ] `.htaccess` ile rewrite:
  ```apache
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteRule ^ index.php [QSA,L]
  ```
- [ ] `index.php` — JSON header + metod/yol ayrıştıran iskelet router yaz (CRUD'u P02'de doldur)
- [ ] Bir test endpoint'i: `GET /users` → `[]` (boş dizi) JSON dönsün

## 🧪 Doğrulama
- [ ] `http://localhost/first_example/users` → JSON `[]` dönüyor mu? (header `application/json`)
- [ ] `db()` çağrısı hata vermeden bağlanıyor mu? (basit `SELECT 1` ile dene)
- [ ] `.htaccess` çalışıyor mu? (`/users/5` → 404 değil, index.php'ye düşüyor mu)

## 🔗 Bağımlılıklar
**B02** (sözleşme) + **B04** (PostgreSQL). Sonra → **P02**.

## ⚠️ Güvenlik notu
DB bilgilerini `.env`'den oku (`parse_ini_file` veya `vlucas/phpdotenv`); `.env`'i commit etme.
`first_example/.gitignore`'a `.env` ekle.
