# B03 — Validasyon & Hata Yönetimi Sözleşmesi

## 🎯 Amaç
İki backend'in de **aynı kurallarla** doğrulama yapıp **aynı formatta** hata dönmesini sağla.
Böylece frontend tek bir hata-gösterme mantığıyla iki backend'i de yönetir.

## 📚 Bilinmesi gerekenler
- **Validasyon nerede yapılır?** Hem istemci (UX için, W03) hem sunucu (güvenlik için, burada).
  İstemci validasyonu atlanabilir; **sunucu validasyonu asla güvenilir tek savunmadır.**
- **400 vs 422:** 400 = istek bozuk/okunamıyor; 422 = istek okundu ama iş kuralı ihlali
  (örn. email formatı yanlış). Bu projede validasyon hataları için **422** kullanacağız.
- **409 Conflict:** Benzersizlik ihlali (email zaten var) için.

## 📋 Doğrulama kuralları (users)

| Alan | Kural |
|------|-------|
| name | zorunlu, 2–120 karakter |
| role | zorunlu, 2–120 karakter |
| email | zorunlu, geçerli email formatı, benzersiz (DB seviyesinde UNIQUE) |

## 📛 Hata cevabı (B02 ile aynı)
```json
{
  "error": {
    "message": "Doğrulama hatası",
    "fields": {
      "email": "Geçerli bir email girin",
      "name": "İsim en az 2 karakter olmalı"
    }
  }
}
```

- Validasyon hatası → **422**, `fields` dolu.
- Email çakışması → **409**, `fields.email` dolu.
- Bulunamadı → **404**, `fields` yok.

## ✅ Görevler
- [ ] Kuralları kendi ürün ihtiyacına göre kesinleştir (örn. role serbest metin mi, enum mu?)
- [ ] PHP izinde (vanilla P03 / Laravel P06) bu kuralları uygula
- [ ] Node izinde (N04) aynı kuralları uygula
- [ ] İki backend'in **aynı geçersiz isteğe aynı status + aynı format** döndüğünü test et

## 🧪 Doğrulama
- [ ] Boş `name` ile POST → her iki backend de 422 + `fields.name` dönüyor mu?
- [ ] Var olan email ile POST → her iki backend de 409 dönüyor mu?
- [ ] Olmayan id'ye GET → her iki backend de 404 dönüyor mu?

## 🔗 Bağımlılıklar
**B02** sonrası. PHP/Node CRUD görevleriyle (P02/P05, N02) paralel ilerler; en iyisi
CRUD'un "mutlu yol"u çalışınca buradaki hata yollarını eklemek.
