# N03 — Node.js: CORS & Env Yönetimi

## 🎯 Amaç
Frontend'in (`:3000`) Node backend'e (`:4000`) bağlanması için CORS'u aç; yapılandırmayı
`.env`'e taşı. PHP'de elle yazdığın CORS header'larının Node karşılığını gör.

## 📚 Bilinmesi gerekenler
- **`cors` paketi:** Express'te CORS'u tek satırda çözer (vanilla PHP'de elle yazdığın header'lar
  + OPTIONS preflight'ı senin için halleder).
- **`dotenv`:** `.env` dosyasını `process.env`'e yükler. `import "dotenv/config";` en üstte.
- **Origin kısıtlama:** Üretimde `origin: "*"` yerine sadece frontend origin'ine izin ver.
- **Global kural:** `.env` commit edilmez, `.env.example` edilir.

## ✅ Görevler
- [ ] CORS middleware ekle (`server.js`, route'lardan önce):
  ```js
  import cors from "cors";
  app.use(cors({ origin: "http://localhost:3000" }));
  ```
- [ ] `dotenv` ile env oku; PORT ve DB bilgilerini `process.env`'den al:
  ```js
  import "dotenv/config";
  const PORT = process.env.PORT || 4000;
  ```
- [ ] `db.js` pool'unu env değişkenleriyle kur (DB_HOST, DB_USER, DB_NAME...)
- [ ] `.env.example` oluştur (gerçek değerler olmadan) ve **bunu** commit et
- [ ] `.gitignore`'a `node_modules` + `.env` ekle

## 🧪 Doğrulama
- [ ] Tarayıcıdan (frontend) `:4000`'e istek → CORS hatası **yok**
- [ ] Tarayıcıdan POST → preflight (OPTIONS) sorunsuz, asıl istek geçiyor mu?
- [ ] `.env`'de PORT değiştir → sunucu yeni portta kalkıyor mu? (env okunuyor kanıtı)

## 🔗 Bağımlılıklar
**N02** sonrası. Validasyon & hata formatı → **N04**.
