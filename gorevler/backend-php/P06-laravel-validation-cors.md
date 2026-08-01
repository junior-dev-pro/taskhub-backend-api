# P06 — Laravel: Validation, Hata Formatı & CORS

## 🎯 Amaç
B03 sözleşmesindeki validasyon kurallarını ve hata formatını Laravel ile uygula; frontend'in
bağlanması için CORS'u aç. Vanilla'da elle yazdığın `fail()` fonksiyonunun Laravel karşılığını gör.

## 📚 Bilinmesi gerekenler
- **Form Request / `$request->validate()`:** Validasyon kuralları tek yerde; başarısızsa Laravel
  otomatik **422** + `{ "message": ..., "errors": {...} }` döner. (Vanilla'daki elle 422'nin yerini alır.)
- **Laravel'in varsayılan hata formatı** B03'ten farklı: `errors` kullanır, sen `error.fields`
  istedin. İki seçenek: (a) frontend'i Laravel formatına uydur, (b) Laravel'i sözleşmeye uydur.
  → **Öğrenme için (b):** exception handler veya response'u sözleşmeye map et.
- **CORS:** Laravel'de `config/cors.php` ile yönetilir (vanilla'daki elle header'ların yerini alır).

## ✅ Görevler
- [ ] `store`/`update`'te validasyon (B03 kuralları):
  ```php
  $data = $request->validate([
    'name'  => 'required|string|min:2|max:120',
    'role'  => 'required|string|min:2|max:120',
    'email' => 'required|email|max:190|unique:users,email',
  ]);
  ```
- [ ] `config/cors.php` → `allowed_origins` içine `http://localhost:3000` ekle
      (ve `paths` içinde `api/*` olduğundan emin ol)
- [ ] (Sözleşme uyumu — karar) Laravel'in `422 { message, errors }` formatını B03'ün
      `error: { message, fields }` formatına çevir:
  - `app/Exceptions/Handler.php` (veya bootstrap/app.php, Laravel 11+) içinde
    `ValidationException` render'ını özelleştir, VEYA
  - Frontend interceptor'ını (W01) iki formatı da anlayacak şekilde esnet
  - **Hangisini seçtiğini bu dosyaya not düş** (tutarlılık için tek format hedefle)
- [ ] 404 (model bulunamadı) → Laravel otomatik 404 verir; cevabı sözleşmeye hizala
- [ ] Email çakışması → `unique` kuralı 422 verir; B03'te 409 dedik → kararını netleştir + uygula

## 🧪 Doğrulama
- [ ] Tarayıcıdan (frontend W05, Laravel'e bağlı) CORS hatasız çalışıyor mu?
- [ ] Boş name ile POST → 422 + alan hatası, frontend formunda görünüyor mu (W03)?
- [ ] Var olan email → seçtiğin koda (409 veya 422) göre tutarlı dönüyor mu?
- [ ] Olmayan id → 404, sözleşme formatında mı?

## 🔗 Bağımlılıklar
**P05** + **B03**. Bu görev bitince Laravel backend frontend ile tam çalışır.

## 🎓 Karşılaştırma çıktısı (öğrenme hedefi)
Bu dosyanın altına 5 satırlık bir not yaz: "Aynı şeyi vanilla PHP'de X satırda, Laravel'de Y
satırda yaptım; Laravel şunu kolaylaştırdı, şunu sakladı." Bu kıyas, framework'ü neden/ne zaman
seçeceğini öğretir.
