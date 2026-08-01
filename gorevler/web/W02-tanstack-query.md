# W02 — TanStack Query (mutation & cache)

## 🎯 Amaç
Mevcut `useUsers` sadece veri **okuyor**. Veri **değiştiren** işlemler (oluştur/güncelle/sil)
için mutation'ları ekle ve cache'i doğru yönet.

## 📚 Bilinmesi gerekenler
- **Query vs Mutation:** Query = okuma (GET), otomatik cache + yeniden fetch. Mutation = yazma
  (POST/PUT/DELETE), elle tetiklenir (`mutate()`).
- **Cache invalidation:** Mutation başarılı olunca `queryClient.invalidateQueries({ queryKey: ["users"] })`
  ile listeyi tazele — böylece yeni kayıt anında görünür.
- **queryKey** cache'in kimliğidir. `["users"]` listeyi, `["users", id]` tek kaydı temsil eder.
- Mevcut `src/hooks/useUsers.ts` sadece `useQuery` içeriyor.

## ✅ Görevler
- [ ] `src/hooks/useUsers.ts` içine create mutation ekle:
  ```ts
  import { useMutation, useQueryClient } from "@tanstack/react-query";
  import { createUser } from "@/services/users.service";

  export const useCreateUser = () => {
    const qc = useQueryClient();
    return useMutation({
      mutationFn: createUser,
      onSuccess: () => qc.invalidateQueries({ queryKey: ["users"] }),
    });
  };
  ```
- [ ] Aynı kalıpla `useUpdateUser` ve `useDeleteUser` ekle
- [ ] `CreateUserModal.tsx`'i `useCreateUser` ile bağla (form submit → `mutate(body)`)
- [ ] React Query Devtools'u aç (paket zaten kurulu) ve cache'i gözlemle

## 🧪 Doğrulama
- [ ] Yeni kullanıcı ekle → liste **otomatik** güncelleniyor mu? (invalidate çalışıyor mu)
- [ ] Devtools'ta `users` query'sinin "stale → fetching → fresh" geçişini gör
- [ ] Sil → kayıt listeden kalkıyor mu?

## 🔗 Bağımlılıklar
**W01** sonrası. İleri seviye optimistic update → **W04**.
