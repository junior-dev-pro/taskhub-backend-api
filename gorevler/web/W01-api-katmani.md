# W01 — API Katmanı (gerçek backend'e bağlan)

## 🎯 Amaç
`users.service.ts` şu an **mock data** dönüyor. Gerçek backend'e bağlan ve API katmanını
sağlamlaştır. Bittiğinde frontend, çalışan bir backend'den (PHP veya Node) kullanıcı çekecek.

## 📚 Bilinmesi gerekenler
- **Katman ayrımı:** `lib/axios.ts` (HTTP istemci) → `services/*.service.ts` (endpoint çağrıları)
  → `hooks/*` (React Query) → bileşenler. Her katman tek işten sorumlu. Bileşen asla doğrudan
  `axios` çağırmaz; service üzerinden gider.
- **Mevcut durum** (`src/lib/axios.ts`): `baseURL` hardcoded `http://localhost:8000`.
  Bunu env'e taşıyacağız (W05), şimdilik doğru port'a çevir.
- **Mevcut durum** (`src/services/users.service.ts`): gerçek çağrı yorumda, mock dönüyor.

## ✅ Görevler
- [ ] `src/lib/axios.ts` → `baseURL`'i çalışan backend'ine göre ayarla
      (PHP: `http://localhost/first_example`, Node: `http://localhost:4000`)
- [ ] `src/services/users.service.ts` → mock'u kaldır, gerçek çağrıyı aç:
  ```ts
  import { api } from "@/lib/axios";
  import type { User } from "@/types/user";

  export const getUsers = async (): Promise<User[]> => {
    const { data } = await api.get<User[]>("/users");
    return data;
  };
  ```
- [ ] (Ürün) Kalan endpoint'leri ekle — sözleşme B02'ye göre:
  ```ts
  export const getUser   = async (id: number)            => (await api.get<User>(`/users/${id}`)).data;
  export const createUser = async (body: Omit<User,"id">) => (await api.post<User>("/users", body)).data;
  export const updateUser = async (id: number, body: Omit<User,"id">) => (await api.put<User>(`/users/${id}`, body)).data;
  export const deleteUser = async (id: number)            => { await api.delete(`/users/${id}`); };
  ```
- [ ] axios interceptor ekle (hata mesajını B02 formatından okumak için):
  ```ts
  api.interceptors.response.use(
    (res) => res,
    (err) => Promise.reject(err.response?.data?.error ?? { message: "Beklenmeyen hata" })
  );
  ```

## 🧪 Doğrulama
- [ ] Backend çalışırken `npm run dev` → ana sayfada gerçek kullanıcılar görünüyor mu?
- [ ] Network sekmesinde `GET /users` 200 dönüyor mu?
- [ ] Backend'i kapat → hata state'i (`ErrorState`) tetikleniyor mu?

## 🔗 Bağımlılıklar
**B02** (sözleşme) + en az bir backend'in GET /users'ı çalışıyor olmalı (P02 veya N02).

---

## 📝 Uygulama günlüğü (GET bağlantısı yapıldı — PHP backend)

### ✅ baseURL'i .env'e taşıdık (production mantığı)
- **Karar:** Hardcode yerine en baştan `.env`. Sebep: adres ortama göre değişir (dev `localhost:8080`,
  prod `https://...`); kod sabit kalsın, ortam değişsin.
- `frontend-lab/.env.local`:
  ```ini
  NEXT_PUBLIC_API_URL=http://localhost:8080/first_example
  ```
- `src/lib/axios.ts`:
  ```ts
  baseURL: process.env.NEXT_PUBLIC_API_URL,
  ```
- **`NEXT_PUBLIC_` öneki şart:** Next.js env'i varsayılan sunucuda tutar; tarayıcı kodu (axios)
  erişecekse bu önek gerekir. → sadece SIR OLMAYAN değerler için (adres ✔, şifre �’).
- **Restart şart:** `NEXT_PUBLIC_*` build zamanı gömülür; `.env.local` değişince `npm run dev` yeniden.
- **dev/prod:** dev → `.env.local`; prod → hosting panelinin env'i (repoya değil). create-next-app
  `.gitignore`'a `.env*` zaten ekli.

### ✅ getUsers gerçek API'ye bağlandı
```ts
import { api } from "@/lib/axios";
import type { User } from "@/types/user";
export const getUsers = async (): Promise<User[]> => {
  const { data } = await api.get<User[]>("/users.php");
  return data;
};
```
- baseURL + `/users.php` = `http://localhost:8080/first_example/users.php`.
- `<User[]>` generic → `data` tipli gelir. user.ts tipi API JSON'uyla birebir (B02 sözleşmesi).
- **useUsers hook'una dokunulmadı** — katman ayrımının ödülü: servisi değiştirdik, üst katman etkilenmedi.
- Endpoint vanilla PHP olduğu için `/users.php` (dosya tabanlı). Laravel'e (P05) geçince `/users` olacak.

### 🐞 Yaşanan hata + ders
- İlk denemede frontend hâlâ **3 mock kullanıcı** gösterdi. Tahmin yerine kanıt topladık:
  DB'de id=4 vardı + `users.service.ts` hâlâ mock döndürüyordu → **dosya kaydedilmemişti**.
- Mock'taki 3 isim seed ile aynıydı, o yüzden isimden anlaşılmıyordu; **ayırt edici = id=4 "Guncellenmis Ad"**.
- Ders: "ne olmalı" diye varsayma; "gerçekte ne var" (DB + dosya içeriği) diye bak.
- Kaydedince → 4 kullanıcı geldi. **Uçtan uca akış çalışıyor ✅**

### ✅ Kullanıcı EKLEME — tam mutation döngüsü (React Query)

**Bağımlılık zinciri (alttan yukarı kuruldu):** servis → hook → bileşen.

**1. Servis** (`users.service.ts`):
```ts
export const createUser = async (body: Omit<User, "id">): Promise<User> => {
  const { data } = await api.post<User>("/users.php", body);
  return data;
};
```
- `Omit<User,"id">` = `{name, role, email}` — id göndermeyiz, DB üretir. TS bunu zorlar.

**2. Hook** (`useUsers.ts`) — `useMutation` + cache invalidation:
```ts
export const useCreateUser = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: createUser,
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ["users"] }),
  });
};
```
- `useQuery` = okuma (otomatik), `useMutation` = yazma (mutate() ile tetiklenir).
- **`invalidateQueries(["users"])`** = işin sihri: `useUsers`'ın anahtarıyla AYNI → "liste bayatladı"
  → GET otomatik tekrar → yeni kayıt belirir. Elle "listeye ekle" YOK.

**3. Bileşen** (`CreateUserModal.tsx`):
```tsx
const { mutate: createUser, isPending } = useCreateUser();
// Kaydet butonu:
isDisabled={isPending}
onPress={() => createUser({ name, role, email }, {
  onSuccess: () => { setName(""); setRole(""); setEmail(""); setIsOpen(false); },
})}
// metin: {isPending ? "Kaydediliyor..." : "Kaydet"}
```
- **İki onSuccess, iki sorumluluk:** hook'taki → cache (veri); bileşendeki → modal kapat/temizle (UI).
- `isPending` → istek sürerken buton kilitli (çift kayıt engeli).

**🐞 Yaşanan hatalar + ders:**
- "Export useCreateUser doesn't exist" / "createUser hata" → bağımlılık zinciri **alttan** kurulmalı:
  modal hook'u, hook servisi import eder; en alt halka (servis) yoksa üst halkalar derlenmez.
- **Port kirliliği (Cannot GET /):** `localhost:3002`'de IPv4'te ayrı bir `api` süreci vardı; tarayıcı
  IPv4'ü seçince Next yerine ona düşüp "Cannot GET /" verdi. Çözüm: Next'i boş porta (`-p 3005`) taşımak.
  CORS `*` olduğu için backend'de değişiklik gerekmedi (prod'da belirli origin olsa port değişince güncellenirdi).

**Doğrulama:** Modaldan ekle → kart **yenilemeden** belirdi (invalidation kanıtı) + API'de (`/users.php`) de görünüyor (DB'de gerçekten var) ✅

### ✅ Kullanıcı SİLME — DELETE mutation (aynı kalıp)
- **Servis:** `deleteUser = (id) => api.delete(`/users.php?id=${id}`)` → `Promise<void>` (PHP 204, gövde yok).
  Query string (`?id=`) çünkü PHP `$_GET['id']` okuyor (sözleşme uyumu).
- **Hook:** `useDeleteUser` → `useCreateUser` ile birebir aynı desen, tek fark `mutationFn: deleteUser`.
  `onSuccess` → `invalidateQueries(["users"])` → silinen kart listeden kaybolur.
- **UserCard** client component'e çevrildi (`"use client"`) çünkü hook + `onPress` + `confirm` kullanıyor:
  - `id: number` prop eklendi (hangi kullanıcı silinecek); `page.tsx` → `id={user.id}` geçiyor.
  - `key={user.id}` ≠ `id={user.id}`: key React'in iç listesi için, bileşene GEÇMEZ; id ayrı gerçek prop.
  - `confirm(...)` → silme geri alınamaz, onay sorulur (UX/güvenlik refleksi).
  - `isPending` → "Siliniyor..." + buton kilidi.
- **Doğrulama:** "Sil" → onay → kart **yenilemeden** kayboldu (invalidation kanıtı) ✅

### ✅ updateUser (PUT) — CRUD 4/4 tamamlandı (2026-06-28)
- Servis + `useUpdateUser` hook + UserCard düzenleme modu bağlandı.
- **🐞 İki bug yaşandı + ders:**
  1. Servis URL'i `'/users.php?id=${id}'` **tek/çift tırnakla** yazılmıştı → `${id}` interpolate olmadı.
     Ders: `${}` yalnızca **backtick** içinde çalışır; tek/çift tırnak düz metindir.
  2. Backend PUT 200 dönüp gövdeye `false` yazdı → `fetch()` İKİ KEZ çağrılmıştı (cursor tükenir).
     Ders: bir sonuç satırı yalnızca bir kez fetch edilir; değişkene al, onu kullan.

### ✅ axios interceptor + onError (2026-06-28)
- `lib/axios.ts` → response interceptor: hata olunca B03 `error` nesnesini (`{message, fields}`) çıkarıp
  `Promise.reject` eder; `response` yoksa (backend kapalı) genel mesaja düşer.
- `types/user.ts` → `ApiError` tipi (`fields?` opsiyonel, B03 ile birebir).
- `CreateUserModal` → `onError` ile `formError` state + kırmızı banner (409 "email kayıtlı" / 422 alan listesi).

### ✅ ErrorState testi (2026-06-28)
- `page.tsx` zaten `isLoading/isError/empty/data` dört durumu ele alıyordu. Apache durdurulup test edildi:
  React Query 3 retry sonrası `isError=true` → ErrorState göründü. ✅

## 🏁 W01 DURUM: TAMAMLANDI
Frontend gerçek PHP backend'e bağlı, CRUD 4/4 + hata gösterimi + yükleniyor/boş/hata state'leri çalışıyor.
**Sıradaki:** W02 (TanStack Query derinleştirme) / W03 (client form validasyon) / W05 (env-cors) — ya da
backend P04 (Laravel) / Node izi N01.
