# B01 — REST API Tasarımının Temelleri

## 🎯 Amaç
Backend yazmadan önce REST'in ortak dilini öğren. Bu görev kod içermez; üç izin (web/php/node)
de üzerine kurulacağı kavramsal zemini oluşturur.

## 📚 Bilinmesi gerekenler

### Resource (kaynak) düşüncesi
REST'te her şey bir **kaynaktır** ve URL ile adreslenir. Fiil değil, **isim** kullanılır:

- ✅ `/users`, `/users/5`
- ❌ `/getUsers`, `/createUser`

Fiili **HTTP metodu** taşır, URL değil.

### HTTP metodları ve anlamları
| Metod | Anlam | users örneği |
|-------|-------|--------------|
| GET | Oku (yan etkisiz) | `GET /users`, `GET /users/5` |
| POST | Oluştur | `POST /users` |
| PUT | Tümünü güncelle | `PUT /users/5` |
| PATCH | Kısmi güncelle | `PATCH /users/5` |
| DELETE | Sil | `DELETE /users/5` |

### Status kodları (en kritik 8 tanesi)
| Kod | Anlam | Ne zaman |
|-----|-------|----------|
| 200 | OK | Başarılı GET/PUT/PATCH |
| 201 | Created | Başarılı POST (yeni kayıt) |
| 204 | No Content | Başarılı DELETE (gövde yok) |
| 400 | Bad Request | Geçersiz/eksik veri |
| 404 | Not Found | Kaynak yok |
| 409 | Conflict | Çakışma (örn. email zaten var) |
| 422 | Unprocessable | Validasyon hatası (Laravel'in tercihi) |
| 500 | Server Error | Beklenmeyen sunucu hatası |

### Idempotency (önemli kavram)
Aynı isteği 2 kez göndermek ek yan etki yaratmamalı:
- GET, PUT, DELETE → **idempotent**
- POST → **idempotent değil** (her seferinde yeni kayıt)

## ✅ Görevler
- [ ] Yukarıdaki tabloları kendi cümlelerinle bu dosyanın altına özetle
- [ ] `users` kaynağı için 5 endpoint'i (liste, tekil, oluştur, güncelle, sil) URL+metod olarak yaz
- [ ] Her endpoint için olası başarı ve hata status kodlarını eşle
- [ ] "Neden `/getUsers` yerine `GET /users`?" sorusuna 2 cümlelik cevap yaz

## 🧪 Doğrulama
- [ ] B02'ye geçmeden, bir arkadaşına/kendine endpoint listesini metoduyla anlatabiliyor musun?
- [ ] 201 ile 200 farkını, 400 ile 422 farkını açıklayabiliyor musun?

## 🔗 Bağımlılıklar
Yok — **ilk görev budur.**
