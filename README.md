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

- **نظام التصميم (Markdown فقط):** [`design-system/README.md`](./design-system/README.md)
- **shadcn-vue:** style `reka-nova` + RTL — انظر [`design-system/SHADCN_VUE.md`](./design-system/SHADCN_VUE.md)
- **الوضع الداكن** افتراضياً (`html.dark`)
- **اللون الأساسي أخضر** — `--primary` / `--sidebar-primary`
- خط **Cairo** للعربية
- Sidebar على اليمين (`variant=inset`)

## CLI

```bash
npx shadcn-vue@latest add dialog select calendar -y
npx shadcn-vue@latest info
```

## الخطة

راجع [`plan/README.md`](./plan/README.md) للمراحل الكاملة.
