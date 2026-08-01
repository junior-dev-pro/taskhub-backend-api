# W05 — Env Yönetimi & Backend Geçişi (PHP ↔ Node)

## 🎯 Amaç
Hardcoded `baseURL`'i ortam değişkenine taşı; tek satır değiştirerek frontend'i PHP ve Node
backend'leri arasında geçirebil. Bu, "tek frontend, iki backend" karşılaştırmasının can damarı.

## 📚 Bilinmesi gerekenler
- **Next.js env kuralı:** Tarayıcıya gidecek değişkenler **`NEXT_PUBLIC_`** ön ekiyle başlamalı.
  Öneksiz değişkenler yalnızca sunucu tarafında görünür.
- **`.env.local`** repoya commit edilmez (gizli); **`.env.example`** commit edilir (şablon).
  Bu, global kuralındaki "`.env` asla commit etme" prensibinin uygulaması.
- Env değişikliğinden sonra **dev server'ı yeniden başlat** — Next env'i başlangıçta okur.
- **CORS (frontend açısından):** İstek farklı origin'e gidince (`:3000` → `:4000`/`:80`),
  backend izin başlığı vermezse tarayıcı isteği bloklar. Çözüm backend'de (P03 / N03);
  burada sadece doğru origin'e istek attığını garanti et.

## ✅ Görevler
- [ ] `frontend-lab/.env.local` oluştur:
  ```
  NEXT_PUBLIC_API_URL=http://localhost/first_example
  ```
- [ ] `frontend-lab/.env.example` oluştur (aynı anahtar, örnek değerle) ve **bunu** commit et
- [ ] `.gitignore`'da `.env.local` olduğundan emin ol (Next şablonu ekler)
- [ ] `src/lib/axios.ts`'i güncelle:
  ```ts
  export const api = axios.create({
    baseURL: process.env.NEXT_PUBLIC_API_URL,
    headers: { "Content-Type": "application/json" },
  });
  ```
- [ ] Node'a geçiş testi: `.env.local`'i `http://localhost:4000` yap, dev server'ı yeniden başlat
- [ ] (Ürün notu) İki backend'i kıyasla: cevap süresi, hata formatı tutarlılığı, kurulum kolaylığı

## 🧪 Doğrulama
- [ ] `.env.local` PHP iken → veriler PHP backend'den geliyor mu? (Network'te `localhost/first_example`)
- [ ] `.env.local` Node iken (+ restart) → aynı UI, Node'dan veri geliyor mu? (`localhost:4000`)
- [ ] CORS hatası konsola düşüyor mu? Düşüyorsa ilgili backend CORS görevine dön (P03 / N03)

## 🔗 Bağımlılıklar
**W01** sonrası. Tam karşılaştırma için her iki backend'in (P02/P03 ve N02/N03) hazır olması gerekir.
