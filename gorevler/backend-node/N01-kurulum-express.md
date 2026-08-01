# N01 — Node.js + Express Kurulumu & Yapı

## 🎯 Amaç
`backend-ogrenme/backend-node-api` altında Express tabanlı bir REST backend iskeleti kur.
Çalışan bir sunucu + sağlık endpoint'i + katmanlı klasör yapısı.

## 📚 Bilinmesi gerekenler
- **Express:** Node'un en yaygın minimal web framework'ü. Route + middleware mantığıyla çalışır.
  (PHP'de vanilla router'a, Laravel'e göre "ikisinin arası" — minimal ama elle kurarsın.)
- **Katmanlama:** `routes` (URL eşleme) → `controllers` (istek/cevap) → `services`/`db` (veri).
  Frontend'deki katman ayrımının backend karşılığı.
- **PostgreSQL sürücüsü:** `pg` (node-postgres) — Node'un standart PG istemcisi, promise destekli.
  ORM istersen Prisma (ileri). Placeholder sözdizimi `$1, $2...` şeklindedir (PHP'deki `?`'den farklı).
- **nodemon:** Dosya değişince sunucuyu otomatik yeniden başlatır (dev konforu).
- **ESM vs CommonJS:** `package.json`'a `"type": "module"` eklersen `import` kullanırsın.

## ✅ Görevler
- [ ] Proje oluştur:
  ```powershell
  cd C:\Users\ozcnn\Desktop\calismalarim\backend-ogrenme
  mkdir backend-node-api; cd backend-node-api
  npm init -y
  npm install express pg cors dotenv
  npm install -D nodemon
  ```
- [ ] `package.json`'a script + ESM ekle:
  ```json
  "type": "module",
  "scripts": { "dev": "nodemon src/server.js", "start": "node src/server.js" }
  ```
- [ ] Klasör yapısı:
  ```
  backend-node-api/
  ├── .env                 # PORT, DB bilgileri (commit etme!)
  ├── .env.example
  ├── .gitignore           # node_modules, .env
  └── src/
      ├── server.js        # Express app + dinleme (PORT 4000)
      ├── db.js            # pg Pool
      ├── routes/users.routes.js
      └── controllers/users.controller.js
  ```
- [ ] `src/server.js` — Express app, `express.json()`, sağlık endpoint'i `GET /health` → `{ ok: true }`
- [ ] `.env` → `PORT=4000` + B04 DB bilgileri

## 🧪 Doğrulama
- [ ] `npm run dev` → "listening on 4000" benzeri log + `GET http://localhost:4000/health` → `{ ok: true }`
- [ ] `db.js` pool'u `SELECT 1` ile bağlanabiliyor mu?

## 🔗 Bağımlılıklar
**B02** + **B04**. Sonra → **N02**.
