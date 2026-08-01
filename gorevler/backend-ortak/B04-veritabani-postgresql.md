# B04 — PostgreSQL Şema & Ortak Veritabanı

## 🎯 Amaç
İki backend'in de bağlanacağı tek PostgreSQL veritabanını ve `users` tablosunu kur.

> ⚠️ XAMPP PostgreSQL içermez — ayrıca kurulacak. Apache + PHP yine XAMPP'tan çalışır.

## 📚 Bilinmesi gerekenler
- **PostgreSQL + pgAdmin:** Resmi Windows installer pgAdmin 4'ü de kurar (phpMyAdmin'in PG
  karşılığı). Varsayılan port **5432**, süper kullanıcı **postgres** (şifreyi kurulumda sen belirlersin).
- **UNIQUE kısıtı** (email) → çakışmayı DB engeller; 409 hatasının kaynağı. PG'de ihlal
  **SQLSTATE 23505** kodu üretir (backend'lerde bunu yakalayacağız).
- **`GENERATED ALWAYS AS IDENTITY`** → MySQL'in `AUTO_INCREMENT`'inin modern SQL-standart
  karşılığı; `id`'yi DB üretir (B02 ile uyumlu).
- **`RETURNING`** → PG'ye özgü güzellik: `INSERT ... RETURNING id, name, role, email` ile
  eklenen satırı ikinci sorguya gerek kalmadan geri alırsın.

## ✅ Görevler
- [ ] PostgreSQL'i indir ve kur: https://www.postgresql.org/download/windows/ (EDB installer)
  - Kurulumda **postgres şifresi** belirle ve not al; port **5432** kalsın; pgAdmin 4 dahil olsun
- [ ] pgAdmin 4'ü aç, `postgres` şifresiyle sunucuya bağlan
- [ ] `ogrenme` veritabanını oluştur (pgAdmin: Databases → Create, encoding UTF8)
- [ ] pgAdmin'de Query Tool aç (ogrenme seçiliyken) ve tabloyu oluştur:

```sql
CREATE TABLE users (
  id         INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  role       VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NOT NULL UNIQUE,
  created_at TIMESTAMPTZ DEFAULT now()
);
```

- [ ] Frontend'deki mevcut mock 3 kullanıcıyı seed olarak ekle:

```sql
INSERT INTO users (name, role, email) VALUES
('Yağmur Özcan', 'Frontend Developer', 'yagmur@gmail.com'),
('Mehmet Yılmaz', 'Backend Developer', 'mehmet@gmail.com'),
('Ayşe Demir',   'UI Designer',        'ayse@gmail.com');
```

- [ ] (PHP hazırlığı) `c:\xampp\php\php.ini`'de şu iki satırın başındaki `;`'leri sil,
  sonra XAMPP'tan Apache'yi yeniden başlat:
  ```ini
  extension=pdo_pgsql
  extension=pgsql
  ```
- [ ] (Bağlantı bilgileri) Not al — PHP ve Node izinde kullanacaksın:
  - host: `127.0.0.1`, port: `5432`, db: `ogrenme`, user: `postgres`, password: (kurulumda belirlediğin)

## 🧪 Doğrulama
- [ ] pgAdmin Query Tool'da `SELECT * FROM users;` → 3 satır dönüyor mu?
- [ ] Aynı email'i tekrar INSERT etmeyi dene → `duplicate key ... (23505)` hatası alıyor musun? (409'un temeli)
- [ ] `php -m` çıktısında `pdo_pgsql` görünüyor mu? (PHP sürücüsü aktif kanıtı)

## 🔗 Bağımlılıklar
**B02** sonrası. P02/P05 (PHP CRUD) ve N02 (Node CRUD) bu tabloya bağlanır.

## ⚠️ Güvenlik notu (ürün tarafı)
`postgres` süper kullanıcısı geliştirme için idare eder; üretimde uygulamaya özel, kısıtlı
yetkili bir kullanıcı açılır. Şifre her zaman `.env`'de durur, repoya commit edilmez.
