# Al-Farid (الفريد) — farid-guns

نظام إدارة محل أسلحة — Laravel + Inertia + Vue 3 + shadcn-vue Nova (RTL)

## التشغيل المحلي

```bash
cd farid-guns
composer install
npm install
cp .env.example .env   # إذا لزم
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev            # terminal 1
php artisan serve      # terminal 2
```

افتح: http://localhost:8000

## حسابات تجريبية

| الدور | البريد | كلمة المرور |
|-------|--------|-------------|
| admin | admin@alfarid.local | password |
| user | user@alfarid.local | password |

## التصميم

- **shadcn-vue** preset: `nova` + `--rtl`
- **الوضع الداكن فقط** (`html.dark`) — توكنات `cssVarsV4` الرسمية (neutral) من shadcn-vue
- **اللون الأساسي أخضر** — `--primary` و `--sidebar-primary` مخصّصان للعلامة التجارية
- خط **Cairo** للعربية
- Sidebar على اليمين (نمط sidebar-14)
- Blocks: dashboard-01, login-01, signup-01 (من vue-repo مرجع)

## CLI

```bash
npx shadcn-vue@latest add dialog select calendar -y
npx shadcn-vue@latest info
```

## الخطة

راجع [`plan/README.md`](./plan/README.md) للمراحل الكاملة.
