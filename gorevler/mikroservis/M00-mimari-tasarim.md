# M00 — Mikroservis Mimari Tasarımı (E-ticaret)

> **Durum:** Tasarım onaylandı (2026-07-05). Uygulama artımlı: Aşama 1'den başlanır.
> **Not:** Bu izde Claude **kod bloğu yazmaz** — kullanıcı her satırı kendi yazar; Claude
> gereksinim/kavram/yönlendirme verir ve gözden geçirir.

## 🎯 Amaç
Tek iş alanını (e-ticaret) **3 bağımsız mikroservise** böl, her birine **ayrı PostgreSQL
veritabanı** ver, servisleri **HTTP ile** konuştur ve servisler arası iletişimi test et.
Aynı anda 3 ekosistem öğrenilir: Node (minimal), Laravel (hazır), vanilla PHP (elle).

## 🗺️ Servisler

| Servis | Teknoloji | Port | Sorumluluk | Kendi DB'si |
|--------|-----------|------|------------|-------------|
| **Auth**   | vanilla PHP    | 80   | register + login, JWT **üretir** | `auth_db` (email, password_hash, user_id) |
| **Users**  | Node/Express   | 4000 | Kullanıcı profili (isim, adres, telefon) | `users_db` (id, name, address...) |
| **Orders** | Laravel        | 8000 | Ürün kataloğu + siparişler | `shop_db` (products, orders) |

**Altın kural:** Hiçbir servis başka servisin DB'sine bağlanmaz. İhtiyaç → o servisi HTTP ile çağır.

## 🔀 Servisler arası akışlar

### Akış 1 — Kayıt (Auth → Users)
1. Frontend → Auth: `POST /register {email, password}`
2. Auth: `auth_db`'ye email+hash yazar, `user_id` üretir
3. Auth → Users: `POST /users {user_id, name}`  ← servisler arası çağrı
4. Users: `users_db`'ye profili yazar
5. Auth → Frontend: `201 {user_id}`

### Akış 2 — Sipariş (JWT doğrulama + Orders → Users)
1. Frontend → Auth: `POST /login` → JWT döner
2. Frontend → Orders: `POST /orders` (Header: `Authorization: Bearer <JWT>`)
3. Orders: JWT imzasını paylaşılan `JWT_SECRET` ile **doğrular** (Auth'a sormaz — stateless)
4. Orders → Users: `GET /users/{id}` ← kullanıcı var mı / adresi ne?
5. Users → Orders: `200 {id, name, address}`
6. Orders: `shop_db`'ye siparişi yazar (adresi Users'tan aldı — single source of truth)
7. Orders → Frontend: `201 {order_id}`

## 🧱 Middleware zinciri (her serviste aynı fikir, farklı kurulum)

Sıra: **CORS → JSON parse → Logger → Auth(JWT) → Validation → Handler → Error handler**

| Katman | Node/Express | Laravel | vanilla PHP |
|--------|--------------|---------|-------------|
| CORS | `cors` paketi | `HandleCors` (hazır) | header elle |
| JSON | `express.json()` | otomatik | `json_decode` elle |
| Auth | kendi `authMiddleware` | `middleware('auth')` | kendi fonksiyon |
| Validation | kendi / `zod` | Form Request (hazır) | kendi fonksiyon |
| Hata | 4 argümanlı error middleware | Handler sınıfı (hazır) | try/catch elle |

**Kural:** Auth, Validation'dan **önce** gelir (geçersiz token'ı doğrulamaya uğraşmadan 401).
**Kural:** Her servisler-arası HTTP çağrısı bir **timeout** + **hata dalı** içerir.

## 🚦 Artımlı kurulum sırası
- **Aşama 0:** Bu spec + port/DB planı ✅
- **Aşama 1:** Users (Node) — N01→N04, tek başına CRUD + `/health`
- **Aşama 2:** Auth (vanilla PHP) — register/login + JWT üretimi + Auth→Users bağı
- **Aşama 3:** Orders (Laravel) — products+orders + JWT doğrulama + Orders→Users bağı
- **Aşama 4:** Dayanıklılık + uçtan uca test (servis çökme senaryoları)

## 🔌 Port & DB planı
| Servis | Port | Veritabanı |
|--------|------|------------|
| Users (Node) | 4000 | `users_db` |
| Auth (PHP)   | 80   | `auth_db` |
| Orders (Laravel) | 8000 | `shop_db` |
| PostgreSQL | 5432 | (3 ayrı DB) |

## ⚖️ Açık kararlar (sonra netleşecek)
- Dayanıklılık: Users çökerse Orders ne yapsın? (timeout+hata / cache / "beklemede" sipariş)
- JWT içeriği: hangi claim'ler (`sub`, `exp`, `email`?)
- Servis-servis kimlik: iç çağrılar da JWT mi taşısın, yoksa iç ağ güveni mi?

## 🔗 Bağımlılıklar
Mevcut `backend-node/N01..N05`, `backend-php/P01..P07`, `backend-ortak/B02,B04,B05` görevleri
bu izin yapı taşları. Bu dosya onları e-ticaret mikroservis bağlamında birleştirir.
