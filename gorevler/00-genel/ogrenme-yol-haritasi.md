# 🧭 Öğrenme Yol Haritası

Görevler bağımlılığa göre sıralı. Her aşamada **önce öğren, sonra uygula, sonunda doğrula**.

## Faz 0 — Temel (herkesten önce)

| Sıra | Görev | Konu |
|------|-------|------|
| 1 | `backend-ortak/B01` | REST API tasarımının temelleri |
| 2 | `backend-ortak/B02` | **users API sözleşmesi** (kritik kilometre taşı) |

> ⛔ B02 bitmeden hiçbir backend kodu yazma. Sözleşme tüm izleri bağlar.

## Faz 1 — Üç iz paralel açılır

B02 bittikten sonra aşağıdaki üç iz **bağımsız** ilerleyebilir. İstersen sırayla, istersen
gününe göre birinden diğerine geçerek çalış.

### 🎨 Web izi (frontend-lab)
```
W01 API katmanı → W02 TanStack Query → W03 Form & validasyon
   → W04 State yönetimi (loading/error/empty/optimistic) → W05 Env & CORS
```

### 🐘 PHP izi (önce vanilla, sonra Laravel)
```
P01 Vanilla yapı + router → P02 Vanilla users CRUD → P03 CORS & JSON
   → P04 Laravel'e geçiş (kurulum + dosya yapısı)
   → P05 Laravel users API (Eloquent + Resource)
   → P06 Laravel validation & hata yönetimi
```

### 🟢 Node izi
```
N01 Express kurulum → N02 users CRUD → N03 CORS & env → N04 Doğrulama & hata katmanı
```

## Faz 2 — Birleştirme

| Görev | Konu |
|-------|------|
| `backend-ortak/B03` | Validasyon & hata sözleşmesini iki backend'de eşitle |
| `backend-ortak/B04` | PostgreSQL şema + her iki backend'i aynı tabloya bağla |
| `web/W05` | Frontend'i `.env` ile PHP ↔ Node arasında geçirip karşılaştır |

## Önerilen ilk hafta planı

| Gün | Hedef |
|-----|-------|
| 1 | B01 + B02 (sözleşmeyi netleştir) |
| 2 | B04 (PostgreSQL kurulum + users tablosu) + P01 |
| 3 | P02 + P03 (vanilla PHP CRUD çalışır halde) |
| 4 | W01 + W02 (frontend PHP backend'e bağlanır) |
| 5 | W03 + W04 (form, state) |
| 6 | N01 + N02 (Node backend ayağa kalkar) |
| 7 | W05 ile PHP ↔ Node geçişini test et, karşılaştır |

> Laravel izi (P04-P06) ilk hafta sonrası, vanilla PHP'yi sindirince başlamak için ideal.

## İlerleme takibi

Bu satırı her görev bitince elle güncelle:

- [ ] Faz 0 tamam (B01, B02)
- [ ] Web izi tamam (W01-W05)
- [ ] PHP vanilla tamam (P01-P03)
- [ ] PHP Laravel tamam (P04-P06)
- [ ] Node izi tamam (N01-N04)
- [ ] Faz 2 birleştirme tamam (B03, B04, W05)
