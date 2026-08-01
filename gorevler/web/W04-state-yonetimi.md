# W04 — State Yönetimi (loading / error / empty / optimistic)

## 🎯 Amaç
Uygulamanın her durumunu (yükleniyor, hata, boş, dolu) düzgün göster ve mutation'larda
optimistic update ile anlık hissettir. Mevcut `UserCardSkeleton`, `ErrorState`, `EmptyState`
bileşenlerini gerçekten devreye al.

## 📚 Bilinmesi gerekenler
- **Dört temel UI durumu:** her veri çeken ekranın düşünmesi gereken haller:
  `isLoading` → skeleton · `isError` → hata · veri boş → empty · veri var → liste.
- **Optimistic update:** Sunucu cevabını beklemeden UI'ı güncelle, hata olursa geri al (rollback).
  Algılanan hızı ciddi artırır. TanStack Query bunu `onMutate` / `onError` / `onSettled` ile yapar.
- Mevcut bileşenler: `UserCardSkeleton.tsx`, `ErrorState.tsx`, `EmptyState.tsx`, `UserCard.tsx`.

## ✅ Görevler
- [ ] `page.tsx`'te `useUsers`'ın durumlarını dallandır:
  ```tsx
  if (isLoading) return <UserCardSkeleton />;      // veya birkaç skeleton
  if (isError)   return <ErrorState onRetry={refetch} />;
  if (!users?.length) return <EmptyState />;
  return users.map((u) => <UserCard key={u.id} user={u} />);
  ```
- [ ] `ErrorState`'e "Tekrar dene" butonu (`refetch`) bağla
- [ ] Skeleton'u liste uzunluğu kadar (örn. 3 adet) göster
- [ ] (İleri) `useDeleteUser`'a optimistic update ekle:
  ```ts
  onMutate: async (id) => {
    await qc.cancelQueries({ queryKey: ["users"] });
    const prev = qc.getQueryData(["users"]);
    qc.setQueryData(["users"], (old=[]) => old.filter(u => u.id !== id));
    return { prev };
  },
  onError: (_e,_id,ctx) => qc.setQueryData(["users"], ctx.prev),  // rollback
  onSettled: () => qc.invalidateQueries({ queryKey: ["users"] }),
  ```

## 🧪 Doğrulama
- [ ] Backend kapalıyken → `ErrorState` + retry çalışıyor mu?
- [ ] Boş tabloda → `EmptyState` görünüyor mu?
- [ ] Sayfa ilk açılışında → skeleton görünüp sonra liste geliyor mu?
- [ ] Optimistic delete → kayıt **anında** kalkıyor, hata olursa geri geliyor mu?

## 🔗 Bağımlılıklar
**W02** sonrası. Optimistic kısım W02'deki mutation'lara dayanır.
