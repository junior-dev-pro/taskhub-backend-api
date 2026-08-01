# B05 — Auth: Kimlik Doğrulama & Yetkilendirme (kavram çapası)

## 🎯 Amaç
"API'ye kim erişebilir + kim ne yapabilir" sorusunu çözmek. Bu dosya, B02 gibi **tek doğruluk
kaynağı**: üç uç da (web/php/node) buradaki auth sözleşmesine uyar. Şu an API tamamen açık
(curl ile herkes silebiliyor) — bunu kapatıyoruz.

## 📚 Bilinmesi gerekenler

### İki ayrı kavram (karıştırma!)
- **Authentication (kimlik doğrulama) = "Sen kimsin?"** → login (email + şifre) ile kanıtlanır.
  Başarısızsa **401 Unauthorized**.
- **Authorization (yetkilendirme) = "Bunu yapmaya hakkın var mı?"** → kimliğin belli ama yetkin
  yok olabilir (örn. normal kullanıcı başkasını silemez). Başarısızsa **403 Forbidden**.
- `401` = "kim olduğunu bilmiyorum / giriş yap"; `403` = "kim olduğunu biliyorum ama izin yok".

### JWT (bu projenin seçimi)
- **Neden JWT?** "Tek frontend + iki backend" mimarisinde **stateless** token ideal: PHP ve Node
  aynı `JWT_SECRET`'i paylaşırsa, frontend'in aldığı tek token **iki backend'de de** geçerli olur.
  (Alternatif: session+cookie — sunucuda durum tutar, çok-backend'de paylaşımı zahmetli.)
- **JWT nedir?** Sunucunun imzaladığı, içinde kullanıcı bilgisi (id, email) taşıyan, kurcalanamayan
  bir metin. 3 parça: `header.payload.signature` (base64). İmza secret ile atılır; secret olmadan
  kimse geçerli token üretemez.
- **Akış:**
  ```
  1. POST /login {email, password}  → sunucu şifreyi doğrular → JWT üretir → döner
  2. Frontend token'ı saklar
  3. Her korumalı istekte:  Authorization: Bearer <token>
  4. Backend middleware token'ı doğrular → geçerliyse devam, değilse 401
  ```

### Şifre güvenliği (MUTLAK kural)
- Şifre DB'ye **asla düz metin** yazılmaz → **hash**'lenir (PHP `password_hash`, Node `bcrypt`).
- Login'de `password_verify` / `bcrypt.compare` ile karşılaştırılır. Hash geri çözülemez; sadece
  "aynı mı" diye bakılır.

## ✅ Görevler (sözleşme — üç uç da buna uyar)
- [ ] `users` tablosuna `password` (hash) sütunu ekle (migration)
- [ ] **Endpoint sözleşmesi:**
  - `POST /login` → body `{email, password}` → 200 `{token, user}` | 401 (yanlış bilgi)
  - `POST /register` (opsiyonel) → yeni kullanıcı + hash
  - Korumalı endpoint'ler (POST/PUT/DELETE /users) → `Authorization: Bearer <token>` ister,
    yoksa/geçersizse **401**
- [ ] **Karar:** Hangi endpoint'ler korumalı? Öneri: GET (liste) herkese açık kalsın,
  **yazma işlemleri (POST/PUT/DELETE) auth ister.** (İleride rol bazlı 403 eklenebilir.)
- [ ] `JWT_SECRET` her iki backend'in `.env`'inde **aynı** olsun (token paylaşımı için)
- [ ] CORS'a `Authorization` header izni eklenmeli:
  `Access-Control-Allow-Headers: Content-Type, Authorization`

## 🧪 Doğrulama
- [ ] Token'sız `DELETE /users?id=1` → **401** (artık curl ile herkes silemiyor)
- [ ] `POST /login` doğru bilgiyle → token dönüyor mu?
- [ ] Dönen token'ı `Authorization: Bearer` ile gönder → DELETE çalışıyor mu?
- [ ] Yanlış şifre → 401; bozuk/expired token → 401

## 🔗 Bağımlılıklar
CRUD (P02/N02) + CORS (P03/N03) çalışıyor olmalı. Uygulamalar: **P07** (PHP), **N05** (Node),
**W06** (frontend). Bu dosya hepsinin ortak sözleşmesi.

## ⚠️ Production notları
- `JWT_SECRET` uzun, rastgele, gizli; `.env`'de, repoya değil.
- Token süresi (`exp`) koy (örn. 1 saat) — sızsa bile sonsuza dek geçerli olmasın.
- HTTPS şart (token düz HTTP'de dinlenebilir).
- Token saklama yeri (frontend) bir güvenlik kararı → W06'da ele alınır (localStorage vs httpOnly cookie).
