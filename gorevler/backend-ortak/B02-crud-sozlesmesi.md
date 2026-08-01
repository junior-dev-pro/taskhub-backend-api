# B02 — users API Sözleşmesi ⭐ (Kritik Kilometre Taşı)

## 🎯 Amaç
Frontend ile **her iki backend'in** birebir uyacağı tek bir API kontratını sabitle.
Bu sözleşme bittikten sonra web/php/node izleri bağımsız ilerleyebilir.

> ⛔ Bu görev bitmeden backend kodu yazma. Sözleşme = tek doğruluk kaynağı.

## 📚 Bilinmesi gerekenler
- **Sözleşme (contract):** İstemci ve sunucunun anlaştığı URL, metod, gövde ve cevap formatı.
- Frontend `src/types/user.ts` zaten `{ id, name, role, email }` tipini kullanıyor —
  sözleşme bununla **hizalı** olmalı, yoksa frontend kodunu değiştirmen gerekir.

## 📜 Sözleşme

Base URL ortama göre değişir (frontend `NEXT_PUBLIC_API_URL` ile yönlendirir):
- PHP: `http://localhost/first_example`
- Node: `http://localhost:4000`

### Veri modeli (User)
```json
{
  "id": 1,
  "name": "Yağmur Özcan",
  "role": "Frontend Developer",
  "email": "yagmur@gmail.com"
}
```

### Endpoint'ler

| # | Metod + URL | Açıklama | Başarı | Hata |
|---|-------------|----------|--------|------|
| 1 | `GET /users` | Tüm kullanıcılar | 200 → `User[]` | 500 |
| 2 | `GET /users/{id}` | Tek kullanıcı | 200 → `User` | 404, 500 |
| 3 | `POST /users` | Yeni kullanıcı | 201 → `User` | 400, 409, 422 |
| 4 | `PUT /users/{id}` | Güncelle | 200 → `User` | 400, 404, 409, 422 |
| 5 | `DELETE /users/{id}` | Sil | 204 → (boş) | 404, 500 |

### İstek gövdesi (POST / PUT)
```json
{
  "name": "Yeni Kişi",
  "role": "QA Engineer",
  "email": "yeni@gmail.com"
}
```
> `id` ve `created_at` sunucu tarafından üretilir; istemci göndermez.

### Hata cevabı formatı (tüm hatalarda ortak)
```json
{
  "error": {
    "message": "Email zaten kayıtlı",
    "fields": { "email": "Bu email kullanımda" }
  }
}
```
> `fields` sadece validasyon (422) hatalarında dolu; diğer hatalarda yok/boş olabilir.

## ✅ Görevler
- [ ] Bu sözleşmeyi gözden geçir, kendi ürün ihtiyacına göre alan ekle/çıkar (örn. `role` opsiyonel mi?)
- [ ] Frontend `src/types/user.ts` ile sözleşmenin **birebir** uyduğunu doğrula
- [ ] Sözleşmeyi "dondur" — değişiklik gerekirse bu dosyayı güncelle ve üç izi de haberdar et
- [ ] (Ürün) İleride gerekecek alanları (telefon, avatar?) "v2" başlığı altına not düş, şimdi ekleme (YAGNI)

## 🧪 Doğrulama
- [ ] 5 endpoint'in her birinin metod + URL + başarı kodu net mi?
- [ ] Hata formatı tek tip mi? (Frontend tek bir hata-gösterme mantığı yazabilsin)

## 🔗 Bağımlılıklar
**B01** sonrası. Bu görev → W01, P01, N01'in tamamını besler.
