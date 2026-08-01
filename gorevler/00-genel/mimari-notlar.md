# 🏛️ Mimari Notlar — Tek Frontend, İki Backend

## Genel resim

```
                    ┌─────────────────────────────┐
                    │   frontend-lab (Next.js 16)  │
                    │   React 19 + HeroUI          │
                    │   TanStack Query + axios     │
                    └──────────────┬──────────────┘
                                   │  HTTP (JSON)
                  NEXT_PUBLIC_API_URL ile yönlendirilir
                                   │
              ┌────────────────────┴────────────────────┐
              ▼                                          ▼
   ┌────────────────────┐                    ┌────────────────────┐
   │  backend-php        │                    │  backend-node       │
   │  (XAMPP / Apache)   │                    │  (Express)          │
   │  Aşama 1: vanilla   │                    │  Port 4000          │
   │  Aşama 2: Laravel   │                    │                     │
   └─────────┬──────────┘                    └──────────┬─────────┘
             │                                          │
             └──────────────┬───────────────────────────┘
                            ▼
                  ┌────────────────────┐
                  │  PostgreSQL (:5432) │
                  │  veritabanı: ogrenme│
                  │  tablo: users       │
                  └────────────────────┘
```

## Neden bu mimari?

- **Tek sözleşme, iki implementasyon:** Frontend hiç değişmeden, sadece `NEXT_PUBLIC_API_URL`
  değişerek farklı bir backend'e bağlanabiliyor. Bu, "API sözleşmesi" kavramını somutlaştırır.
- **Karşılaştırmalı öğrenme:** Aynı CRUD'u iki dilde yazınca; routing, validation, ORM,
  hata yönetimi gibi konuların her ekosistemde nasıl çözüldüğünü yan yana görürsün.
- **Ortak veritabanı:** İki backend de aynı PostgreSQL `users` tablosunu kullanır. Böylece
  hangi backend'den eklersen ekle, frontend aynı veriyi görür.

## Bileşen sorumlulukları (izolasyon)

| Bileşen | Ne yapar | Neye bağlı |
|---------|----------|------------|
| frontend-lab | UI, kullanıcı etkileşimi, veri gösterimi | Backend API (HTTP) |
| backend-php | users CRUD HTTP API | PostgreSQL |
| backend-node | users CRUD HTTP API | PostgreSQL |
| PostgreSQL | kalıcı veri | — |

## Önemli kararlar

1. **API sözleşmesi tek kaynaktır** (`backend-ortak/B02`). Her iki backend de bu kontrata
   birebir uyar; aksi halde frontend'i değiştirmen gerekir ki bu da karşılaştırmayı bozar.
2. **CORS şart:** Frontend `:3000`, backend'ler `:80` / `:4000` → farklı origin.
   Her backend CORS başlıklarını doğru vermeli (`backend-ortak/B03` ve iz-bazlı CORS görevleri).
3. **PHP iki aşamalı:** Önce vanilla PHP (P01-P03) ile mekanizmayı elle kur, sonra Laravel'e
   (P04-P06) geç. Laravel'e geçince aynı sözleşmeyi koruyacağız.

## Veritabanı şeması (ilk hedef)

```sql
CREATE TABLE users (
  id         INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  role       VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NOT NULL UNIQUE,
  created_at TIMESTAMPTZ DEFAULT now()
);
```

> `role` alanı, frontend'deki mevcut `src/types/user.ts` tipinde olduğu için şemaya dahil
> edildi. Frontend tipini (`id, name, role, email`) bu şemayla **hizalı** tut.
