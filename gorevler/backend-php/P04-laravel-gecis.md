# P04 — Laravel'e Geçiş: Kurulum & Dosya Yapısı

## 🎯 Amaç
Vanilla PHP ile mekanizmayı gördükten sonra Laravel'e geç. Bu görevde sadece kurulum + dosya
yapısını tanı; users API'sini P05'te yazacaksın. Aynı B02 sözleşmesini koruyacağız.

## 📚 Bilinmesi gerekenler
- **Neden Laravel?** Routing, validation, ORM (Eloquent), migration, hata yönetimi gibi
  vanilla'da **elle** yazdığın her şeyi hazır ve standart şekilde verir. P01-P03'te elle
  yaptıklarını Laravel'de tek satırlarla karşılaştıracaksın — öğrenmenin "aha" anı burası.
- **Composer:** PHP'nin paket yöneticisi (npm'in PHP karşılığı). Laravel composer ile kurulur.
- **`php artisan serve`:** Laravel'in dahili geliştirme sunucusu (varsayılan `:8000`).
  XAMPP Apache'ye gerek kalmadan çalışır.
- **Önemli klasörler:**
  | Yol | Ne |
  |-----|-----|
  | `routes/api.php` | API rotaları |
  | `app/Models/` | Eloquent modelleri |
  | `app/Http/Controllers/` | Controller'lar |
  | `database/migrations/` | Şema tanımları (kod olarak) |
  | `.env` | Yapılandırma (DB bilgileri vb.) |

## ✅ Görevler
- [ ] Composer kurulu mu kontrol et: `composer --version` (yoksa getcomposer.org'dan kur)
- [ ] Laravel projesi oluştur (öneri: `backend-ogrenme` altına, frontend'in yanına):
  ```powershell
  cd C:\Users\ozcnn\Desktop\calismalarim\backend-ogrenme
  composer create-project laravel/laravel backend-laravel
  ```
- [ ] `backend-laravel/.env`'de DB ayarla (B04 ile aynı `ogrenme` PostgreSQL DB'si):
  ```
  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=ogrenme
  DB_USERNAME=postgres
  DB_PASSWORD=kurulumda_belirledigin_sifre
  ```
- [ ] `php artisan serve` → `http://127.0.0.1:8000` açılıyor mu?
- [ ] Klasör yapısını gez: `routes/`, `app/Models`, `app/Http/Controllers`, `database/migrations`
- [ ] (Karar) Laravel portu `:8000` → frontend W05 `.env.local`'de bu portu kullanacaksın

## 🧪 Doğrulama
- [ ] `php artisan serve` çalışıyor, varsayılan Laravel karşılama sayfası geliyor mu?
- [ ] `php artisan migrate` hata vermeden DB'ye bağlanıyor mu? (DB ayarları doğru mu testi)

## 🔗 Bağımlılıklar
**P01-P03** (vanilla'yı sindirdikten sonra). Sonra → **P05**.

## 📝 Not
Vanilla `first_example` projeni **silme** — karşılaştırma için referans olarak kalsın.
Laravel ayrı bir klasörde (`backend-laravel`) yaşayacak.
