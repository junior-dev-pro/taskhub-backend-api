# P07 — PHP: Auth (login + JWT koruma)

## 🎯 Amaç
B05 sözleşmesini PHP tarafında uygula: `POST /login` ile token üret, yazma endpoint'lerini
token kontrolüyle koru.

## 📚 Bilinmesi gerekenler
- **Vanilla PHP'de JWT:** Elle imza/doğrulama riskli; `firebase/php-jwt` kütüphanesi standart
  (Composer ile). Laravel'e geçildiyse → **Laravel Sanctum** (token auth için resmi, daha kolay).
- **Şifre:** `password_hash($p, PASSWORD_DEFAULT)` ile hash; `password_verify($girilen, $hash)` ile kontrol.
- **Token okuma:** İstemci `Authorization: Bearer <token>` gönderir; PHP'de
  `$_SERVER['HTTP_AUTHORIZATION']` (Apache'de bazen ek ayar gerekir) ile okunur.

## ✅ Görevler
- [ ] Composer kur (P04'te zaten gerekiyordu) → `composer require firebase/php-jwt`
- [ ] `users` tablosuna `password` sütunu + en az 1 test kullanıcısına hash'li şifre
- [ ] `login.php` (veya router'da `/login`):
  - body'den email+password al → DB'den kullanıcıyı çek → `password_verify`
  - doğruysa JWT üret (payload: id, email, exp) → `{token, user}` dön
  - yanlışsa **401**
- [ ] `auth.php` helper: `Authorization` header'ından token'ı al, `JWT::decode` ile doğrula,
  geçersizse 401 + exit. `users.php`'de **POST/PUT/DELETE** dallarının başında çağır.
- [ ] `.env`'e `JWT_SECRET` (Node ile **aynı** değer) + CORS'a `Authorization` header izni
- [ ] (Laravel yolu) Sanctum kurulumu, `auth:sanctum` middleware ile route koruma

## 🧪 Doğrulama
- [ ] `curl POST /login` doğru bilgiyle → token; yanlışla → 401
- [ ] Token'sız `DELETE` → 401; token'lı `DELETE` → 204
- [ ] Token'ı bozup gönder → 401

## 🔗 Bağımlılıklar
**B05** (sözleşme) + **P02/P03** (CRUD+CORS). Vanilla için **P04** (Composer). Frontend tarafı **W06**.
