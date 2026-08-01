# N02 — Node.js: users CRUD

## 🎯 Amaç
B02 sözleşmesindeki 5 endpoint'i Express + pg ile yaz. PHP'de yazdığın aynı API'nin
Node karşılığı — aynı DB, aynı sözleşme.

## 📚 Bilinmesi gerekenler
- **pg parametreli sorgu:** `const { rows } = await pool.query("... WHERE id = $1", [id]);`
  `$1, $2...` placeholder ile injection'a karşı güvenli (PDO prepared statement'ın eşi).
- **async/await + router:** Her controller `async` fonksiyon; hataları `try/catch` veya ortak
  error middleware ile yakala.
- **Cevap:** `res.status(201).json(user)`. DELETE → `res.status(204).send()`.
- **RETURNING:** POST sonrası yeni kaydı almak için
  `INSERT ... RETURNING id, name, role, email` → `rows[0]` (PHP'de de aynısını yaptın — PG güzelliği).

## ✅ Görevler (B02'ye birebir)
- [ ] `routes/users.routes.js` — 5 rotayı controller'a bağla:
  ```js
  router.get("/",     ctrl.index);
  router.get("/:id",  ctrl.show);
  router.post("/",    ctrl.store);
  router.put("/:id",  ctrl.update);
  router.delete("/:id", ctrl.destroy);
  ```
- [ ] `server.js`'te mount et: `app.use("/users", usersRouter);`
- [ ] `controllers/users.controller.js` — 5 metodu pg ile doldur, B02 status kodlarıyla:
  - index → 200 `User[]`
  - show → 200 `User` / 404
  - store → 201 + oluşan `User` (`RETURNING` ile tek sorguda)
  - update → 200 + güncel `User` (`UPDATE ... RETURNING` de çalışır)
  - destroy → 204
- [ ] Dönen alanlar **tam olarak** `{ id, name, role, email }` (frontend tipiyle aynı)

Örnek (index):
```js
export const index = async (req, res) => {
  const { rows } = await pool.query("SELECT id, name, role, email FROM users ORDER BY id");
  res.status(200).json(rows);
};
```

## 🧪 Doğrulama (Thunder Client / Postman)
- [ ] `GET /users` → B04'teki 3 kullanıcı (PHP ile **aynı** veri, aynı DB!)
- [ ] POST → 201 + yeni kayıt
- [ ] PUT → güncelliyor, DELETE → 204
- [ ] Frontend W05 ile `:4000`'e geç → aynı UI, Node'dan veri geliyor mu?

## 🔗 Bağımlılıklar
**N01** sonrası. CORS & env → **N03**, validasyon & hata → **N04**.
