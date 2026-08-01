# B06 — Hata Ayıklama & Production Senaryoları (sıralı, üç stack)

## 🎯 Amaç
Bir endpoint "mutlu yolda" çalışınca iş bitmez. Gerçek dünyada gelen bozuk girdi, DB hatası,
güvenlik saldırısı gibi durumları **görmek, ayıklamak ve production'da güvenli ele almak**.
Her senaryoyu üç stack'te (vanilla PHP / Laravel / Node) yaşayacağız.

> **Çalışma biçimi (sıralı/dönüşümlü):** Her senaryonun **ilk stack'ini Claude örnekler**
> (blok + açıklama), **ikinci stack'ini SEN yazarsın** (Claude kontrol eder), üçüncüsü tartışılır.
> Böylece hem görüp hem yaparak öğrenirsin.

## 📚 Bilinmesi gerekenler — hata ayıklama araçları (stack bazlı)

| | Hızlı bakış (dev) | Loglama (prod) | Adımlı debug |
|---|---|---|---|
| **Vanilla PHP** | `var_dump()`, `die()` | `error_log()` → php log | Xdebug |
| **Laravel** | `dd()`, `dump()` | `Log::info/error()` | Xdebug + Telescope |
| **Node** | `console.log/error` | `pino`/`winston` logger | `node --inspect` / VS Code debugger |

- **`var_dump` sadece dev içindir!** Production'da response'a `var_dump` basmak = iç yapıyı/veriyi
  sızdırmak + JSON'u bozmak. Prod'da **log'a** yazılır, kullanıcıya genel mesaj döner.
- **Dev vs prod hata gösterimi:** PHP `display_errors` (dev on/prod off) · Laravel `APP_DEBUG`
  (dev true/prod false) · Node `NODE_ENV` (`development`/`production`). Prod'da stack trace ASLA
  kullanıcıya gitmez (saldırgana harita verir).

## ✅ Senaryo kataloğu (sıralı — sahip: 🤖 Claude örnekler / 🙋 Sen yaparsın)

> Her senaryo 3 stack'te uygulanır. Aşağıdaki "ilk/ikinci" sırası dönüşümlü öğrenme içindir.

- [ ] **Senaryo 1 — Eksik/var olmayan girdi (Undefined key)** 🤖 ilk: PHP
  - Sorun: `$_GET['id']` yokken uyarı; Node'da `req.query.id` undefined; tip hataları.
  - Çözüm: güvenli okuma (`?? null`), erken doğrulama, anlamlı 400.
  - 🙋 sen: aynısını Node'da; 🗣️ tartış: Laravel `$request->query('id')` / FormRequest.

- [ ] **Senaryo 2 — SQL Injection → parametreli sorgu** 🙋 ilk: PHP (mevcut whereCondition'ı düzelt)
  - Sorun: string birleştirme (`" id = '".$id."'"`). Çözüm: prepared statement + bağlı parametre.
  - 🤖 örnek: Node (`pg` parametreli `$1,$2`); 🗣️ Laravel: Eloquent/Query Builder otomatik korur.

- [ ] **Senaryo 3 — DB bağlantı/sorgu hatası (try/catch)** 🤖 ilk: PHP (`PDOException`)
  - Sorun: DB kapalı/yanlış şifre/bozuk SQL → çökme. Çözüm: try/catch → 500 + dev'de detay, prod'da gizle + log.
  - 🙋 sen: Node (`try/catch` + `pg` hatası); 🗣️ Laravel: exception handler.

- [x] **Senaryo 4 — Tekrarlı email (UNIQUE ihlali → 409)** 🙋 PHP yapıldı (SQLSTATE `23505` yakalandı, 2026-06-28)
  - PHP: POST INSERT `try/catch` → `if ($e->getCode() === '23505') fail(409, ...)`, tanınmayan → `throw $e`.
  - ⏭️ örnek: Node (`pg` error code `23505`); 🗣️ Laravel: `unique` validation kuralı.

- [ ] **Senaryo 5 — Beklenmeyen exception (global handler)** 🤖 ilk: Node (Express error middleware)
  - 🙋 sen: PHP (`set_exception_handler` / tek sarmalayıcı); 🗣️ Laravel: `Handler` / `report+render`.

- [ ] **Senaryo 6 — Loglama (var_dump → kalıcı log)** 🙋 ilk: PHP (`error_log`)
  - 🤖 örnek: Node (`pino`); 🗣️ Laravel: `Log` facade + kanallar.

- [ ] **Senaryo 7 — dev/prod hata gösterimi ayrımı** 🗣️ üçü de tartışılır
  - PHP `display_errors`, Laravel `APP_DEBUG`, Node `NODE_ENV` → ortam değişkeniyle davranış.

## 🧪 Doğrulama (her senaryo için)
- [ ] Hatayı **kasten tetikle** (bozuk girdi/DB kapat) → doğru status + mesaj geliyor mu?
- [ ] Dev'de detay görünüyor, "prod modunda" (flag kapalı) genel mesaj + log'a yazılıyor mu?
- [ ] JSON cevap hâlâ geçerli mi (var_dump/echo araya kaçmamış mı)?

## 🔗 Bağımlılıklar
P02/N02 (CRUD) çalışıyor olmalı. Senaryo 2 (injection) → whereCondition temizliği ile birlikte
ele alınır (bkz. aşağıdaki tartışma / [[B02]] sözleşmesi). Auth tarafı: [[B05]].

---

## 📝 Uygulama günlüğü

### ✅ Senaryo 3 — PHP (Claude örnekledi) — Global exception handler
**Sorun:** Yakalanmamış `PDOException` → fatal error tarayıcıya **dosya yolu + SQL + stack trace**
döküyordu (bilgi sızıntısı) + cevap geçerli JSON değildi (frontend çöker).

**Çözüm** (`users.php` başına, `$pdo = require` üstüne):
```php
$env = parse_ini_file(__DIR__ . '/.env');
$appDebug = filter_var($env['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN);
set_exception_handler(function ($e) use ($appDebug) {
    http_response_code(500);
    error_log($e);  // her zaman logla
    echo json_encode([
        'error'  => 'Sunucu hatası. Lütfen sonra tekrar deneyin.',
        'detail' => $appDebug ? $e->getMessage() : null,  // detay SADECE dev'de
    ], JSON_UNESCAPED_UNICODE);
});
```
- `set_exception_handler` → tek noktada tüm yakalanmamış istisnaları ele alır (Senaryo 3 + 5 birden).
- `.env`'e `APP_DEBUG` eklendi (dev `true` / prod `false`) — Laravel APP_DEBUG'ının elle hali.
- `error_log` → prod'da kullanıcı temiz mesaj görür, gerçek sebep log'a yazılır.

**🐞 Yakalanan ince bug (çok önemli ders):**
- İlk yazımda `($env['APP_DEBUG']) === 'true'` kullanıldı → **çalışmadı.**
- Sebep: **`parse_ini_file`, `true`/`false`/`on`/`off`/`yes`/`no` kelimelerini özel değere çevirir:**
  `true` → `"1"`, `false` → `""`. Yani `"1" === 'true'` hep false → detay hiç görünmüyordu.
- `APP_DEBUG=false` şans eseri doğru çalışıyordu (`""` → false), ama `true` de bozuktu.
- **Fix:** `filter_var($env['APP_DEBUG'], FILTER_VALIDATE_BOOLEAN)` → `"1"/"true"/"on"/"yes"` → true.
- **Meta-ders:** "Çalışıyor gibi" ≠ "çalışıyor". Sadece prod case'i test edip geçseydik bug kaçardı.
  İki ortamı da test et (B06 doğrulama). Kanıt > varsayım.

**Doğrulama:** `APP_DEBUG=true` + bozuk tablo → `detail` dolu (`relation "..." does not exist`);
`APP_DEBUG=false` → `detail:null`; log boyutu fatal error'a göre minik (`500 71 byte`). ✅

### ⏭️ Senaryo 3 — Node (SENİN sıran): Express error middleware ile aynısı
### ⏭️ Senaryo 1 (Claude), 4-7 sırada.
