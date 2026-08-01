# W06 — Frontend: Auth (login + token + korumalı istekler)

## 🎯 Amaç
B05 sözleşmesini frontend'de uygula: login formu → token al → sakla → her korumalı istekte
otomatik gönder → 401 gelince login'e yönlendir.

## 📚 Bilinmesi gerekenler
- **Token nerede saklanır? (güvenlik kararı)**
  - `localStorage` → basit, ama XSS'e açık (JS okuyabilir). Öğrenme/çoğu SPA için yaygın.
  - `httpOnly cookie` → JS okuyamaz (XSS'e dayanıklı) ama CSRF önlemi + cookie ayarı gerekir.
  - **Karar (öneri):** Öğrenme için `localStorage` ile başla; production riskini not et.
- **axios interceptor (request):** Her istekten önce token'ı otomatik header'a ekler — her çağrıda
  elle yazmazsın:
  ```ts
  api.interceptors.request.use((config) => {
    const token = localStorage.getItem("token");
    if (token) config.headers.Authorization = `Bearer ${token}`;
    return config;
  });
  ```
- **axios interceptor (response):** 401 gelince otomatik logout + login'e yönlendir:
  ```ts
  api.interceptors.response.use(
    (res) => res,
    (err) => {
      if (err.response?.status === 401) { localStorage.removeItem("token"); /* redirect /login */ }
      return Promise.reject(err);
    }
  );
  ```

## ✅ Görevler
- [ ] `/login` sayfası (email + password formu)
- [ ] `useLogin` mutation → `POST /login` → dönen token'ı `localStorage`'a yaz → ana sayfaya yönlendir
- [ ] `lib/axios.ts`'e **request interceptor** ekle (token'ı otomatik `Authorization`'a koy)
- [ ] `lib/axios.ts`'e **response interceptor** ekle (401 → logout + /login'e at)
- [ ] Korumalı sayfa/aksiyonlar: token yoksa login'e yönlendir (route guard veya layout kontrolü)
- [ ] "Çıkış" butonu → token'ı sil → login'e dön

## 🧪 Doğrulama
- [ ] Login olmadan kullanıcı eklemeye çalış → 401 → login'e yönlendiriliyor mu?
- [ ] Login ol → token localStorage'da → ekleme/silme çalışıyor mu?
- [ ] Token'ı elle sil (devtools) → bir sonraki yazma isteği → otomatik login'e atıyor mu?

## 🔗 Bağımlılıklar
**B05** (sözleşme) + en az bir backend'de auth (**P07** veya **N05**) çalışıyor olmalı.
Mevcut mutation altyapısı (W01: useCreateUser vb.) üstüne kurulur.
