# N04 — Node.js: Validasyon & Hata Katmanı

## 🎯 Amaç
B03 sözleşmesindeki validasyon kurallarını ve ortak hata formatını Express'te uygula.
Hedef: Node backend'in **aynı geçersiz isteğe** PHP ile **aynı status + aynı JSON** dönmesi.

## 📚 Bilinmesi gerekenler
- **Validasyon yaklaşımı:** Küçük projede elle kontrol yeterli; büyürse `zod` veya
  `express-validator` değerlendir. Öğrenme için önce elle, mantığı gör.
- **Ortak error middleware:** Express'te `(err, req, res, next)` imzalı 4-argümanlı middleware
  tüm hataları tek yerde yakalar — `next(err)` ile oraya fırlatırsın. (PHP'deki `fail()` + try/catch
  merkezîleştirmesinin Express karşılığı.)
- **pg UNIQUE hatası:** Çakışan email → `err.code === "23505"` (unique_violation) → 409'a çevir.
  PHP'de de aynı SQLSTATE'i (23505) yakaladın — kod aynı çünkü standardı DB belirliyor, dil değil.

## ✅ Görevler
- [ ] Basit validasyon fonksiyonu (B03 kuralları: name/role 2-120, email format):
  ```js
  const validate = (body) => {
    const fields = {};
    if (!body.name || body.name.length < 2)  fields.name  = "İsim en az 2 karakter";
    if (!body.role || body.role.length < 2)  fields.role  = "Rol zorunlu";
    if (!/^[^@]+@[^@]+\.[^@]+$/.test(body.email || "")) fields.email = "Geçerli email girin";
    return fields;
  };
  ```
- [ ] store/update'te: hata varsa `422` + B03 formatı:
  ```js
  if (Object.keys(fields).length) return res.status(422).json({ error: { message: "Doğrulama hatası", fields } });
  ```
- [ ] Ortak error middleware ekle (en sona): bilinmeyen → 500, `23505` → 409
- [ ] 404: olmayan id → `{ error: { message: "Kullanıcı bulunamadı" } }`
- [ ] Bütün hata cevaplarının B03 formatında olduğunu garanti et

## 🧪 Doğrulama
- [ ] Boş name ile POST → 422 + `fields.name` (PHP ile **aynı** çıktı mı?)
- [ ] Var olan email → 409
- [ ] Olmayan id → 404
- [ ] **Karşılaştır:** Aynı 3 geçersiz isteği hem PHP hem Node'a at → status + gövde aynı mı?
      (B03'ün asıl amacı buydu)

## 🔗 Bağımlılıklar
**N02** + **N03** + **B03**. Bu görev bitince Node backend frontend ile tam çalışır.
