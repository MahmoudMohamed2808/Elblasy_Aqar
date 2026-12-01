# نظام الألوان — Mahmoud Aqar (ملف عمل)

> **الحالة:** التنفيذ مكتمل ومُتحقّق منه آلياً (ألوان + واجهتا موبايل/ديسكتوب). المتبقي: مراجعة بصرية داخل لوحات Filament بعد انقطاع اتصال المتصفح.
> **آخر تحديث:** 2026-11-22
> **الفرع:** لا يوجد مستودع Git داخل هذا المجلد حالياً (`git rev-parse` يفشل) — تحقّق من الفرع/الـ SHA قبل الدمج.

---

## 1. الهدف

إعطاء كل "سطح" في المشروع لون هوية واضح ومميز، مع دعم كامل للوضعين **الفاتح (Light)** و**الداكن (Dark)**:

- الموقع العام (الصفحة الرئيسية وكل الصفحات العامة).
- لوحات Filament التسع: `Admin / Staff / App / Tenant / Landlord / Buyer / Seller / Contractor / Agent`.

> **مقصود كلمة "صفحة":** المقصود **كل لوحة (Panel)**. لون `primary` في اللوحة يسري تلقائياً على كل صفحاتها الداخلية والـ widgets والأزرار والروابط النشطة. لا يتم تلوين كل route على حدة (يوجد ~669 route)، لأن ذلك غير عملي ولا يخدم التمييز بين الأدوار.

---

## 2. خريطة الألوان المعتمدة (نهائية)

تم اختيار ألوان من مقياس Filament المدمج `Filament\Support\Colors\Color` (قيم OKLCH). هذا يضمن تدرّجات جاهزة من 50 إلى 950 وتوليد نسخة داكنة متوافقة تلقائياً في الوضع الداكن.

| السطح | المعرّف | الثابت في Filament | Hex تقريبي* | الوضع الداكن | ملف التعديل |
|---|---|---|---|---|---|
| الموقع العام | `public` | `#2563eb` (مقياس `primary-*`) | `#2563eb` | مدعوم | `resources/css/app.css` + `app/Support/Brand.php` |
| لوحة الأدمن | `admin` | `Color::Indigo` | `#4f46e5` | ✅ | `app/Providers/Filament/AdminPanelProvider.php:51` |
| لوحة الموظفين | `staff` | `Color::Sky` | `#0284c7` | ✅ | `app/Providers/Filament/StaffPanelProvider.php:63` |
| لوحة الوسيط | `agent` | `Color::Teal` | `#0d9488` | ✅ | `app/Providers/Filament/AgentPanelProvider.php:46` |
| لوحة المالك | `landlord` | `Color::Violet` | `#7c3aed` | ✅ | `app/Providers/Filament/LandlordPanelProvider.php:57` |
| لوحة المستأجر | `tenant` | `Color::Emerald` | `#059669` | ✅ | `app/Providers/Filament/TenantPanelProvider.php:57` |
| لوحة المشتري | `buyer` | `Color::Blue` | `#2563eb` | ✅ | `app/Providers/Filament/BuyerPanelProvider.php:57` |
| لوحة البائع | `seller` | `Color::Amber` | `#d97706` | ✅ | `app/Providers/Filament/SellerPanelProvider.php:57` |
| لوحة المقاول | `contractor` | `Color::Orange` | `#ea580c` | ✅ | `app/Providers/Filament/ContractorPanelProvider.php:57` |
| لوحة المستخدم | `app` | `Color::Fuchsia` | `#c026d3` | ✅ | `app/Providers/Filament/AppPanelProvider.php:66` |

\* Filament يستخدم OKLCH؛ الـ hex تقريبي بصرياً (مكافئ درجة 600 في Tailwind) ويُستخدم للتوثيق فقط — لا يُكتب في الكود.

**المنطق وراء الاختيار:** الأزرق `#2563eb` هو مرساة هوية الموقع العام فيُبقى كما هو. كل لوحة تأخذ لوناً مختلفاً عن الأخرى لتحقيق التمييز البصري الفوري بين الأدوار.

> **تنبيه تصميمي:** Filament يستخدم الأحمر/الأخضر/الكهرماني/الأزرق كألوان دلالية (`danger` / `success` / `warning` / `info`). اختيار `Emerald` و`Amber` و`Blue` كلون `primary` مقصود لتحقيق التمييز؛ إن ظهر لبس بصري أثناء المراجعة يمكن استبدالها بـ `Lime` / `Rose` / `Cyan` دون كسر أي شيء آخر.

---

## 3. الوضع الفاتح / الداكن

### Filament
- `->darkMode(true)` مفعّل في **كل اللوحات التسع**.
- مقياس Filament يحتوي درجات فاتحة (50–300) وداكنة (800–950)، والمحرك يختار التدرج المناسب تلقائياً حسب الوضع.
- لا حاجة لتعديل `theme.css` — الاستيراد الأساسي `vendor/filament/filament/resources/css/theme.css` يتضمّن أنماط الوضع الداكن.

### الموقع العام
- الوضع الداكن مفعّل في `resources/views/layouts/app.blade.php`: سكربت منع الوميض + `localStorage.theme` + دالة `window.toggleTheme` + صنف `.dark` على `<html>`.
- ألوان `primary-*` معرّفة في `@theme` داخل `resources/css/app.css` (الدرجة 600 = `#2563eb` = لون العلامة).
- `<meta name="theme-color">` يقرأ من `config('branding.theme_color')` عبر `App\Support\Brand::themeColor()`.
- أي تغيير في هوية الموقع يبدأ من `@theme` في `app.css` و`config/branding.php` — **وليس** من Blade.

---

## 4. الملفات المسؤولة

| الملف | الدور |
|---|---|
| `app/Providers/Filament/*PanelProvider.php` | لون `primary` + تفعيل `darkMode` لكل لوحة |
| `resources/css/filament/admin/theme.css` | ملف الثيم المشترك (يُحقن كمتغيرات CSS وقت التشغيل — لا تعارض بين اللوحات) |
| `resources/css/app.css` | مقياس `primary-*` للموقع العام + قواعد `.dark` |
| `resources/views/layouts/app.blade.php` | تبديل الوضع الداكن وحفظه في `localStorage` |
| `app/Support/Brand.php` + `config/branding.php` | `theme-color` للعلامة |

---

## 5. سجل التنفيذ (Implementation Log)

| # | الإجراء | الحالة | التحقق |
|---|---|---|---|
| 1 | إنشاء/تحديث هذا الملف | ✅ تم | — |
| 2 | لوحة Admin → `Color::Indigo` + darkMode | ✅ تم | `AdminPanelProvider.php:43,52` |
| 3 | لوحة Staff → `Color::Sky` + darkMode | ✅ تم | `StaffPanelProvider.php:63,65` |
| 4 | لوحة Agent → `Color::Teal` + darkMode | ✅ تم | `AgentPanelProvider.php:46,48` |
| 5 | لوحة Landlord → `Color::Violet` + darkMode | ✅ تم | `LandlordPanelProvider.php:57,59` |
| 6 | لوحة Tenant → `Color::Emerald` + darkMode | ✅ تم | `TenantPanelProvider.php:57,59` |
| 7 | لوحة Buyer → `Color::Blue` + darkMode | ✅ تم | `BuyerPanelProvider.php:57,59` |
| 8 | لوحة Seller → `Color::Amber` + darkMode | ✅ تم | `SellerPanelProvider.php:57,59` |
| 9 | لوحة Contractor → `Color::Orange` + darkMode | ✅ تم | `ContractorPanelProvider.php:57,59` |
| 10 | لوحة App → `Color::Fuchsia` + darkMode | ✅ تم | `AppPanelProvider.php:66,68` |
| 11 | الموقع العام — مرساة `#2563eb` موثّقة في `app.css` | ✅ تم | `app.css:7-13,24-35` |
| 12 | صياغة PHP لكل اللوحات | ✅ تم | `php -l` — لا أخطاء (9/9) |
| 13 | تسجيل مسارات لوحة Admin | ✅ تم | `php artisan route:list --path=admin` يعمل |
| 14 | الاختبارات الآلية (قبل واجهتين) | ✅ تم | 640 passed / 0 failed / 32 skipped |
| 15 | مراجعة بصرية في المتصفح (Light + Dark) | ✅ جزئياً | الموقع العام: تحقّق من التبديل واللون في الوضعين |
| 16 | طبقة `UiMode` + middleware + زر التبديل + كوكي | ✅ تم | `app/Support/UiMode.php`, `ResolveUiMode.php`, `UiModeController.php` |
| 17 | واجهتا الموقع العام (layouts منفصلتان + شريط سفلي) | ✅ تم | `layouts/desktop.blade.php`, `layouts/mobile.blade.php`, `app.blade.php` (موزّع) |
| 18 | هوية لونية منفصلة للموبايل (Teal) مع Light/Dark | ✅ تم | `resources/css/app.css` — `html.ui-mobile` |
| 19 | ألوان لوحات Filament حسب النمط + زر تبديل داخل اللوحة | ✅ تم | `PanelPalette.php` + render hook في `AppServiceProvider.php` |
| 20 | بناء Vite | ✅ تم | `npm run build` ناجح |
| 21 | فحص كل اللوحات بعد التعديل | ✅ تم | `php artisan demo:audit` → 52 passed / 0 failed |
| 22 | الاختبارات الآلية (بعد الواجهتين) | ✅ تم | 640 passed / 0 failed / 32 skipped — 2413 assertion |

> لا يُعلن أي عنصر "تم" إلا بعد تسجيل نتيجة تحقق فعلية.

---

## 6. التحقق (Verification)

### تم التنفيذ
1. **صياغة PHP:** `php -l` على كل ملفات `app/Providers/Filament/*PanelProvider.php` → **9/9 بلا أخطاء** (PHP 8.5.12 عبر EnvKit).
2. **المسارات:** `php artisan route:list --path=admin --no-ansi` → اللوحة تُسجّل وتعرض مساراتها بدون استثناء.
3. **الألوان:** فحص مباشر لكل ملفات اللوحات يؤكد وجود `->colors(['primary' => Color::…])` و`->darkMode(true)` في التسعة.

### مطلوب قبل الإنهاء
4. **الاختبارات:** `php artisan test --no-ansi` — Baseline المتوقع: 553 passed / 0 failed / 32 skipped.
5. **متصفح (إلزامي حسب دليل التشغيل):** فتح كل لوحة وتسجيل الدخول بحسابات `docs/TEST_USERS.md` (كلمات المرور كلها `password`)، وتفعيل الوضع الداكن والتأكد من:
   - لون `primary` مختلف بوضوح بين اللوحات.
   - لا يوجد نص غير مقروء في Light أو Dark.
   - زر تبديل الوضع الداكن يعمل ويُحفظ بعد إعادة التحميل.
   - الصفحة الرئيسية تعمل بالوضعين كما كانت.

### نتائج التحقق الفعلية
- **PHP lint:** ✅ كل الملفات المعدّلة بلا أخطاء (2026-11-22).
- **route:list (admin):** ✅ مسجّل (2026-11-22).
- **Test suite (قبل الواجهتين):** ✅ 640 passed / 0 failed / 32 skipped — 2407 assertion.
- **demo:audit:** ✅ 52 passed / 0 failed — كل اللوحات التسع تُفتح بعد تسجيل الدخول، والصلاحيات والـ 404 سليمة.
- **Vite build:** ✅ ناجح (تحذير حجم الـ chunk فقط، لا أخطاء).
- **Browser QA (الموقع العام):** ✅
  - ديسكتوب: `<html class="ui-desktop">` و`--color-primary-600 = #2563eb`.
  - بعد زر التبديل: `<html class="ui-mobile">` و`--color-primary-600 = #0d9488`، وظهر الشريط السفلي والهيدر الموبايل، وعاد الزر بعنوان "Desktop".
  - زر الوضع الداكن يعمل ويحفظ في `localStorage`.
- **Filament (HTTP مع كوكي النمط):** ✅ `staff` — ديسكتوب `primary-500 = oklch(0.685 0.169 237.323)` (Sky)، موبايل `oklch(0.715 0.143 215.221)` (Cyan).
- **Test suite (بعد الواجهتين):** ✅ 640 passed / 0 failed / 32 skipped — 2413 assertion.

---

## 7. كيفية التعديل لاحقاً

- **تغيير لون لوحة:** افتح `app/Providers/Filament/<Role>PanelProvider.php` وبدّل `Color::…` داخل `->colors([...])`. اختر من ثوابت `Filament\Support\Colors\Color` (مثل `Color::Rose`) أو مرّر مقياساً مخصصاً (`Color::generateV3(...)` / مصفوفة درجات 50–950). لا تحتاج إعادة بناء Vite — Filament يحقن الألوان كمتغيرات CSS وقت التشغيل.
- **إضافة لوحة جديدة:** انسخ نمط أي `PanelProvider`، أضف `->darkMode(true)` و`->colors(['primary' => Color::…])` بلون غير مستخدم، وسجّل اللوحة في `config/filament.php` (أو حسب نمط المشروع).
- **تغيير لون الموقع العام:** عدّل `@theme` في `resources/css/app.css` (الدرجات 50–900) و`config/branding.php` (`theme_color`)، ثم أعد بناء Vite: `npm run build`.
- **إضافة متغير لون جديد في Blade:** عرّفه في `@theme` داخل `app.css` ثم استخدمه — لا تكتب hex مباشرة في Blade.

---

## 8. ملاحظات / مخاطر

- لا يجوز حذف أو إضعاف أي اختبار لإجبار الـ suite على النجاح.
- كل اللوحات تشير لنفس ملف الثيم `resources/css/filament/admin/theme.css`؛ هذا آمن لأن ألوان اللوحة تُحقن كـ CSS variables في الـ HTML وقت التشغيل.
- تغيير ألوان Filament لا يتطلب إعادة بناء Vite.
- عند اكتمال التحقق النهائي: حدّث `docs/AQAR_TASKS.md` و`docs/AQAR_PROGRESS.md` بحالة المهمة.

---

## 9. واجهتا الموبايل والديسكتوب (نفس الرابط)

### القرار المعماري
- **نفس الرابط** في النسختين: لا مسارات `/m` ولا نطاق فرعي.
- الكشف التلقائي من User-Agent / Client Hints، مع **زر تبديل يدوي** يُحفظ في كوكي `ui_mode` ( plaintext — مستثنى من `EncryptCookies`).
- النمط يُحل في `app/Support/UiMode.php` ويُربط في الحاوية عبر `ResolveUiMode` (global middleware)، поэтому يعمل في الموقع العام ولوحات Filament وحتى صفحات 404.

### الخريطة اللونية للواجهتين

| السطح | ديسكتوب | موبايل |
|---|---|---|
| الموقع العام | أزرق العلامة `#2563eb` | تركوازي `#0d9488` |
| Admin | Indigo | Violet |
| Staff | Sky | Cyan |
| Agent | Teal | Emerald |
| Landlord | Violet | Purple |
| Tenant | Emerald | Lime |
| Buyer | Blue | Sky |
| Seller | Amber | Yellow |
| Contractor | Orange | Rose |
| App | Fuchsia | Pink |

الوضعان الفاتح والداكن مدعومان في **النسختين** و**كل اللوحات**: الموقع عبر `.dark`، وFilament عبر `->darkMode(true)` وتدرّجات OKLCH.

### الملفات الجديدة / المعدّلة

| الملف | الدور |
|---|---|
| `app/Support/UiMode.php` | مصدر الحقيقة: كشف/قراءة النمط |
| `app/Support/PanelPalette.php` | لون `primary` لكل لوحة حسب النمط |
| `app/Http/Middleware/ResolveUiMode.php` | ربط النمط ومشاركته مع Views |
| `app/Http\Controllers/UiModeController.php` | حفظ اختيار المستخدم في الكوكي |
| `bootstrap/app.php` | تسجيل الـ middleware + استثناء الكوكي من التشفير |
| `routes/web.php` | `POST /ui-mode` باسم `ui-mode.update` |
| `resources/views/layouts/app.blade.php` | موزّع: `@extends` حسب النمط |
| `resources/views/layouts/desktop.blade.php` | الواجهة الكاملة للديسكتوب |
| `resources/views/layouts/mobile.blade.php` | الواجهة الكاملة للموبايل |
| `resources/views/components/mobile-navbar.blade.php` + `mobile-tabbar.blade.php` | هيدر مدمج + شريط تنقل سفلي ثابت |
| `resources/views/components/ui-mode-toggle.blade.php` + `filament-ui-mode-toggle.blade.php` | زر التبديل في الموقع وفي اللوحات |
| `app/Providers/AppServiceProvider.php` | render hooks: وسم `<html>` داخل Filament + زر التبديل |
| `resources/css/app.css` | هوية الموبايل (`html.ui-mobile`) وتحسينات اللمس |
| `resources/css/filament/admin/theme.css` | تعديلات موبايل للوحات (أهداف لمس 44px) |

> **ملاحظة:** كل صفحات الموقع توسّع `layouts.app` ولم تحتج تعديلاً — الموزّع يختار اللayout ويمرّر الـ sections. Filament يستقبل النمط عبر الـ cookie ويبني ألوانه في `panel()` عند الإقلاع.
