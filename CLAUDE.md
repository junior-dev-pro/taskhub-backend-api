# backend-ogrenme Workspace Kuralları

## 🚫 ALTIN KURAL: Claude kod yazmaz, kullanıcı yazar

Bu workspace bir **öğrenme ortamıdır**. Claude için geçerli kurallar:

1. **Dosya oluşturma/düzenleme YOK** — Claude `Write`/`Edit` ile proje koduna DOKUNMAZ.
   (İstisna: `gorevler/` altındaki görev/not dosyaları — onları Claude güncelleyebilir.)
2. **Komut çalıştırma YOK** — `npm install`, `composer`, `php artisan`, `mkdir` vb. komutları
   Claude ÇALIŞTIRMAZ; kopyalanabilir blok olarak verir, kullanıcı terminale kendisi yazar.
3. **Kod bloğu + yerleştirme talimatı VER** — Her kod bloğunun başında:
   - Hangi dosyaya (tam yol),
   - Dosyanın neresine (en üste / X fonksiyonunun içine / Y satırının yerine),
   - Ne işe yaradığı (1-2 cümle)
   bilgisi olmalı.
4. **Adım adım ilerle** — Bir seferde tek görev, tek dosya. Kullanıcı "yerleştirdim/çalıştı"
   demeden sonraki adıma geçme.
5. **Proje büyüdükçe bloklar büyür** — Başta küçük parçalar; kullanıcı ilerledikçe daha büyük
   bloklar verilebilir. Ama yerleştirmeyi her zaman kullanıcı yapar.
6. **Hata ayıklama da öğreterek** — Hata olduğunda direkt çözümü yapıştırma; önce hatanın ne
   dediğini açıkla, kullanıcıyı doğru satıra yönlendir, düzeltme bloğunu öyle ver.

## Bağlam

- Görev panosu: `gorevler/` (README + W/B/P/N izleri)
- Mimari: tek frontend (frontend-lab, Next.js) + paralel iki backend
  (PHP: vanilla → Laravel, `c:\xampp\htdocs\first_example` / Node: Express, `backend-node-api`)
- API sözleşmesi tek doğruluk kaynağı: `gorevler/backend-ortak/B02-crud-sozlesmesi.md`
