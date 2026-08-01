# N05 — Node: Auth (login + JWT middleware)

## 🎯 Amaç
B05 sözleşmesini Express tarafında uygula: `POST /login` ile token üret, yazma route'larını
JWT middleware ile koru. PHP (P07) ile **aynı `JWT_SECRET`** → tek token iki backend'de geçer.

## 📚 Bilinmesi gerekenler
- **Paketler:** `jsonwebtoken` (token üret/doğrula), `bcrypt` (şifre hash). `npm i jsonwebtoken bcrypt`.
- **Middleware mantığı:** Express'te middleware = "route'tan önce çalışan ara katman".
  Auth middleware token'ı kontrol eder; geçerliyse `next()` (devam), değilse `res.status(401)`.
- **Token üretme:** `jwt.sign({ id, email }, process.env.JWT_SECRET, { expiresIn: "1h" })`.
- **Token doğrulama:** `jwt.verify(token, process.env.JWT_SECRET)` — geçersiz/expired'da hata fırlatır (try/catch).

## ✅ Görevler
- [ ] `npm i jsonwebtoken bcrypt`
- [ ] `users` tablosuna `password` (hash) — P07 ile aynı DB, aynı sütun (ortak PostgreSQL)
- [ ] `POST /login` route:
  - email+password al → DB'den kullanıcı → `bcrypt.compare`
  - doğruysa `jwt.sign(...)` → `{ token, user }`; yanlışsa **401**
- [ ] `auth` middleware (`middleware/auth.js`):
  - `Authorization: Bearer <token>` header'ından token al → `jwt.verify` → `req.user` set et → `next()`
  - yoksa/geçersizse `res.status(401).json({ error: "..." })`
- [ ] Yazma route'larına uygula: `router.post("/users", auth, ...)`, put, delete (GET açık kalsın)
- [ ] `.env`: `JWT_SECRET` (PHP ile **aynı**) + CORS `Authorization` header izni (N03'e ekle)

## 🧪 Doğrulama
- [ ] `POST /login` → token; yanlış bilgi → 401
- [ ] Token'sız `DELETE /users/:id` → 401; token'lı → 204
- [ ] **Çapraz test:** PHP'den (P07) alınan token Node'da da kabul ediliyor mu? (aynı secret kanıtı)

## 🔗 Bağımlılıklar
**B05** (sözleşme) + **N02/N03** (CRUD+CORS). Frontend tarafı **W06**.
