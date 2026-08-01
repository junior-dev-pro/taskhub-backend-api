# 📋 Backend Öğrenme — Görev Panosu

Bu klasör, **tek frontend (Next.js) + paralel iki backend (PHP ve Node.js)** mimarisini
hem **öğrenerek** hem de **ürün geliştirerek** ilerletmek için hazırlanmış görev panosudur.

> Ana fikir: Aynı `users` özelliğini önce frontend'de hazırla, sonra **aynı API sözleşmesini**
> hem PHP hem Node.js ile yaz. Frontend tek bir `.env` değişikliğiyle iki backend arasında geçsin.
> Böylece iki ekosistemi yan yana, somut bir örnek üzerinden öğrenirsin.

---

## 🗂️ Klasör yapısı

| Klasör | İçerik |
|--------|--------|
| `00-genel/` | Mimari notlar + sıralı öğrenme yol haritası |
| `web/` | `frontend-lab` (Next.js) görevleri — W01..W06 |
| `backend-ortak/` | Dilden bağımsız backend kavramları — B01..B06 |
| `backend-php/` | Önce vanilla PHP, sonra Laravel — P01..P07 |
| `backend-node/` | Node.js + Express backend — N01..N05 |

> **Auth izi (B05 + P07/N05/W06):** Kimlik doğrulama & yetkilendirme (JWT). CRUD + CORS
> oturduktan sonra eklenir; şu an API açık, auth ile kapatılır. B05 = ortak sözleşme.

## 🏷️ Görev kodları

- **W** = Web (frontend) · **B** = Backend ortak · **P** = PHP · **N** = Node.js
- Numara, o izdeki **önerilen sırayı** gösterir.

## 🚦 Durum lejantı

Her görev dosyasındaki `✅ Görevler` bölümünde checkbox'ları işaretleyerek ilerle:

- `- [ ]` yapılacak
- `- [x]` tamamlandı
- `- [~]` devam ediyor (elle yazılan, gayrı resmi işaret)

## 📐 Her görev dosyasının formatı

```
🎯 Amaç              → Ne yapıyoruz ve neden
📚 Bilinmesi gereken → Kavram notları (ÖĞRENME kısmı)
✅ Görevler           → Uygulanabilir, checkbox'lı adımlar (ÜRÜN kısmı)
🧪 Doğrulama          → Nasıl test edersin
🔗 Bağımlılıklar      → Hangi görevden sonra başlanmalı
```

---

## 🧭 Nereden başlamalı?

`00-genel/ogrenme-yol-haritasi.md` dosyasını aç — sıralı akış orada.
Özet kritik yol:

```
B01 → B02 (API sözleşmesi)
        ├──→ W01 → W02 → W03 → W04 → W05   (frontend)
        ├──→ P01 → P02 → P03 → P04 → P05 → P06  (PHP: vanilla → Laravel)
        └──→ N01 → N02 → N03 → N04          (Node)

B05 (auth sözleşmesi)  ← CRUD+CORS sonrası
        ├──→ W06   (frontend: login + token + interceptor)
        ├──→ P07   (PHP: login + JWT koruma)
        └──→ N05   (Node: login + JWT middleware)  [aynı JWT_SECRET → tek token iki backend]
```

> **Altın kural:** B02 (CRUD sözleşmesi) bitmeden backend kodu yazma.
> Sözleşme; URL'leri, HTTP metodlarını, JSON gövdelerini ve status kodlarını sabitler —
> üç iz de (web/php/node) bu tek kontrata uyar.

## 🔌 Port planı (çakışma olmasın diye)

| Servis | Port |
|--------|------|
| frontend-lab (Next.js) | `3000` |
| backend-php · vanilla (XAMPP/Apache) | `80` → `http://localhost/first_example` |
| backend-php · Laravel (`php artisan serve`) | `8000` → `http://127.0.0.1:8000/api` |
| backend-node (Express) | `4000` |
| PostgreSQL | `5432` |

> Önceki oturumda yaşadığın "another dev server" sorunu portla değil, Next'in
> proje-bazlı kilidiyle ilgiliydi. Burada her servis ayrı portta, çakışma olmaz.
