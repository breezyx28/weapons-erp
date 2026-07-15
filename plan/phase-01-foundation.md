# المرحلة 1 — الأساس وإعداد المنصة

## الهدف

إنشاء هيكل المشروع الكامل (Laravel + Inertia + Vue 3 + Tailwind) مع دعم RTL عربي، نظام صلاحيات RBAC، وتهيئة Codegraph — دون بناء وحدات الأعمال بعد.

## المتطلبات السابقة

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8+
- حساب shared hosting (للإنتاج لاحقاً)

---

## النطاق

### داخل النطاق

- تهيئة Laravel 11 + Breeze (Inertia Vue stack)
- Tailwind CSS
- Locale عربي فقط + RTL
- `codegraph init`
- RBAC بدورين (`admin`, `user`)
- Shell التطبيق (sidebar, header, dashboard stub)
- VeeValidate foundation
- إعداد shared hosting baseline

### خارج النطاق

- CRUD للأسلحة، الفواتير، التصاديق (مراحل لاحقة)

### 1.9 Shell Layout (shadcn-vue)

```bash
npx shadcn-vue@latest init --preset nova --rtl -y
npx shadcn-vue@latest add sidebar button input field card table chart select badge -y
```

- `AppLayout.vue`: `SidebarProvider` + `dashboard-01` nav + `sidebar-14` placement (`side="right"`)
- `GuestLayout.vue`: login-01 / signup-01 blocks
- Forms: shadcn `Field`/`FieldGroup` + VeeValidate `FormField.vue`
- Icons: `@tabler/icons-vue` + `@lucide/vue`
- Font: Cairo (Arabic) in `resources/css/app.css`
- `Dashboard.vue`: `SectionCards` + `ChartAreaInteractive` + KPI props from Laravel

### 1.10 صفحات Auth

- Login via shadcn `login-01` block + Inertia `useForm()`
- Forgot/Reset Password — shadcn `Field`/`Input`/`Button`
- Frontend validation: VeeValidate with Arabic messages

| # | القصة |
|---|-------|
| 1 | كمدير نظام (admin)، أريد تسجيل الدخول بالعربية لأصل إلى لوحة التحكم |
| 2 | كمدير نظام، أريد إنشاء مستخدمين وتعيين دور (admin أو user) |
| 3 | كمستخدم (user)، أرى القوائم التشغيلية دون إدارة المستخدمين |
| 4 | كمطور، أستخدم Codegraph لتتبع تأثير التغييرات |

---

## نموذج البيانات

### `users`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| name | string | الاسم بالعربية |
| username | string unique | بديل/إضافة للبريد |
| email | string unique nullable | |
| password | string | |
| is_active | boolean | default true |
| timestamps | | |

### الأدوار (Spatie Permission)

| Role slug | العربية |
|-----------|---------|
| `admin` | مدير النظام |
| `user` | مستخدم |

---

## مهام Backend

### 1.1 إنشاء المشروع

```bash
composer create-project laravel/laravel al-farid
cd al-farid
composer require laravel/breeze --dev
php artisan breeze:install vue
npm install && npm run build
```

### 1.2 Codegraph

```bash
codegraph init
```

- توثيق الاستخدام في README: `codegraph search`, `codegraph context`, `codegraph impact`
- إعادة الفهرسة بعد كل merge لوحدة رئيسية

### 1.3 Spatie Permission

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

- Seeder للدورين (`admin`, `user`)
- Middleware `role:` على route groups

### 1.4 Locale عربي

- `APP_LOCALE=ar`, `APP_FALLBACK_LOCALE=ar`
- `config/app.php`: `'faker_locale' => 'ar_SA'`
- ملفات `lang/ar/` لكل رسائل Breeze والتحقق
- إزالة/تعطيل مسارات اللغة الإنجليزية

### 1.5 RTL

- `resources/views/app.blade.php`: `<html lang="ar" dir="rtl">`
- Tailwind: `tailwindcss-rtl` plugin أو logical properties (`ms-`, `me-`, `ps-`, `pe-`)
- خط Google Fonts: Cairo (400, 500, 600, 700)
- `resources/css/app.css`: `@import` للخط

### 1.6 Shared Hosting Baseline

`.env` production template:

```
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

Cron (واحد):

```
* * * * * cd /path/to/al-farid && php artisan schedule:run >> /dev/null 2>&1
```

```bash
php artisan queue:table && php artisan migrate
```

### 1.7 إدارة المستخدمين (admin only)

- Routes: `users.index`, `users.create`, `users.edit`
- Controller + FormRequest
- Policy: `UserPolicy` — admin فقط

---

## مهام Frontend

### 1.8 VeeValidate

```bash
npm install vee-validate @vee-validate/rules yup
```

- `resources/js/plugins/validation.ts` — تسجيل القواعد
- مكوّن `FormField.vue` wrapper (label, error, required indicator)

### 1.9 Shell Layout (shadcn-vue)

- `AppLayout.vue`: sidebar RTL (يمين) via `AppSidebar side="right"`
- Nav: لوحة التحكم، الأسلحة، التصاديق، التجار، العملاء، الفواتير، التقارير، المستخدمون (admin)، الإعدادات
- `Dashboard.vue`: `SectionCards` KPI cards wired to Laravel stats

### 1.10 صفحات Auth

- Login via shadcn login-01 styling — كل النصوص عربية
- Frontend validation: VeeValidate + shadcn Field `data-invalid`

---

## مصفوفة RBAC — المرحلة 1

| الإجراء | admin | user |
|---------|:-----:|:----:|
| تسجيل الدخول | ✓ | ✓ |
| Dashboard | ✓ | ✓ |
| إدارة المستخدمين | ✓ | ✗ |
| تعيين الأدوار | ✓ | ✗ |

---

## معايير القبول

- [ ] `php artisan migrate` ينجح
- [ ] `npm run build` ينجح
- [ ] تسجيل الدخول يعمل بالعربية RTL
- [ ] دوران موجودان في Seeder (`admin`, `user`)
- [ ] admin ينشئ مستخدماً ويعيّن دوراً
- [ ] user لا يرى قائمة المستخدمين
- [ ] `codegraph init` مكتمل والفهرسة تعمل
- [ ] VeeValidate يظهر رسائل عربية عند submit فارغ
- [ ] Cron template موثّق في README

---

## التبعيات → المرحلة 2

بعد اكتمال هذه المرحلة، يمكن البدء في **إدارة الأسلحة** (Phase 2).
