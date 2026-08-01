# P05 — Laravel: users API (Migration + Eloquent + Resource)

## 🎯 Amaç
B02 sözleşmesindeki users CRUD'unu Laravel ile yaz. Vanilla'da elle yaptığın her şeyin
(şema, DB erişimi, JSON formatı) Laravel karşılığını gör.

## 📚 Bilinmesi gerekenler
- **Migration:** Şemayı kod olarak tanımlar; `php artisan migrate` ile DB'ye uygular.
  (Vanilla'da pgAdmin'de elle yazdığın SQL'in yerini alır.)
- **Eloquent Model:** Tablo ↔ PHP nesnesi. `User::all()`, `User::find($id)`, `User::create([...])`.
  (PDO + prepared statement'ın yerini alır, injection'ı kendi halleder.)
- **Resource Controller + apiResource route:** Tek satırda 5 RESTful rota.
- **API Resource (opsiyonel):** Cevap JSON'unu şekillendirir — `created_at`'i gizleyip sadece
  `{ id, name, role, email }` döndürmek için kullanışlı (sözleşmeye birebir uymak için).

## ✅ Görevler
- [ ] Migration + Model + Controller'ı tek komutla üret:
  ```powershell
  php artisan make:model User -mc --api
  ```
- [ ] Migration'da kolonları tanımla (B04 şemasıyla aynı: name, role, email unique):
  ```php
  $table->id();
  $table->string('name', 120);
  $table->string('role', 120);
  $table->string('email', 190)->unique();
  $table->timestamps();
  ```
  ardından `php artisan migrate`

  > ⚠️ **Çakışma notu:** `users` tablosu B04'te elle oluşturuldu — migration "table already
  > exists" hatası verir. İki seçenek: (a) var olan tabloyu kullan, users migration'ını silip
  > migrate etme (hızlı yol), veya (b) öğrenme için doğru yol: tabloyu pgAdmin'de `DROP TABLE
  > users;` ile sil, migration ile yeniden oluştur, seed'i de Laravel seeder ile ekle. (b)'yi
  > öneriyorum — migration'ın amacı tam da "şemayı kod olarak yönetmek".
- [ ] `User` modelinde `$fillable = ['name', 'role', 'email'];`
- [ ] `routes/api.php`:
  ```php
  Route::apiResource('users', UserController::class);
  ```
- [ ] `UserController`'da 5 metodu doldur (index/show/store/update/destroy), B02 status kodlarıyla:
  - store → `201`, destroy → `204`
- [ ] (Sözleşme uyumu) Cevapta sadece `{ id, name, role, email }` dön — gerekirse `UserResource` yaz
- [ ] (Seed) B04'teki 3 kullanıcıyı seeder veya tinker ile ekle (eğer ayrı DB kullanıyorsan)

## 🧪 Doğrulama
- [ ] `php artisan route:list` → `/api/users` rotaları görünüyor mu?
- [ ] `GET http://127.0.0.1:8000/api/users` → kullanıcılar JSON geliyor mu?
- [ ] POST/PUT/DELETE → doğru status kodlar (201/200/204)?
- [ ] Cevap alanları sözleşmeyle aynı mı? (`created_at` sızmıyor mu — istemiyorsan)

## 🔗 Bağımlılıklar
**P04** sonrası. Validasyon & hata formatı → **P06**.

## ⚠️ Not — URL farkı
Laravel API rotaları `/api` ön ekiyle gelir: `/api/users`. Frontend W05'te Laravel'e geçerken
`NEXT_PUBLIC_API_URL=http://127.0.0.1:8000/api` yap (sondaki `/api`'ye dikkat).
