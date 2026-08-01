# W03 — Form & Client-Side Validasyon

## 🎯 Amaç
`CreateUserModal`'daki formu kullanıcı dostu hale getir: anlık doğrulama, hata mesajları,
sunucudan gelen hataları (B02 formatı) forma yansıtma.

## 📚 Bilinmesi gerekenler
- **İki katmanlı validasyon:** İstemci (hızlı UX geri bildirimi) + sunucu (gerçek güvenlik, B03).
  İstemci validasyonu sunucuyu **gereksiz isteklerden** korur ama tek başına yeterli değildir.
- **Controlled input:** Değer React state'te tutulur; `value` + `onChange` ile bağlanır.
- **Sunucu hatasını forma bağlama:** 422 cevabındaki `error.fields` → ilgili input'un altına yaz.
- HeroUI input'ları `isInvalid` + `errorMessage` proplarını destekler.

## 📋 Doğrulama kuralları (B03 ile aynı)
| Alan | Kural |
|------|-------|
| name | zorunlu, 2–120 karakter |
| role | zorunlu, 2–120 karakter |
| email | zorunlu, geçerli email formatı |

## ✅ Görevler
- [ ] `CreateUserModal.tsx`'te form alanlarını controlled hale getir (name, role, email)
- [ ] Submit öncesi client validasyonu yap; hatalıysa isteği gönderme
- [ ] HeroUI `isInvalid` + `errorMessage` ile alan altı hata göster
- [ ] `useCreateUser` mutation'ının `onError`'ında sunucu `fields` hatalarını forma yansıt
- [ ] Başarılı submit'te formu sıfırla + mod'u kapat
- [ ] (Karar) Validasyon kütüphanesi: elle mi, yoksa `zod` mu? — küçük form için elle yeterli,
      büyürse `zod` + `react-hook-form` değerlendir (şimdilik YAGNI)

## 🧪 Doğrulama
- [ ] Boş email ile submit → istek gitmeden alan altında hata görünüyor mu?
- [ ] Var olan email ile submit → sunucudan 409/422 → email alanına hata düşüyor mu?
- [ ] Geçerli veri → kayıt oluşuyor, modal kapanıyor, liste güncelleniyor mu?

## 🔗 Bağımlılıklar
**W02** (mutation) sonrası. Sunucu hata testi için **B03** + bir backend'in validasyonu gerekir.
