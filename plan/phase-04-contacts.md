# المرحلة 4 — جهات الاتصال (التجار والعملاء)

## الهدف

تنظيم بيانات **التجار** (موردون/مزودون) و**العملاء** (مشترون/مستلمون) ككيانين منفصلين لاستخدامهما في الفواتير.

## المتطلبات السابقة

- [المرحلة 1 — الأساس](./phase-01-foundation.md) مكتملة

> **ملاحظة:** يمكن تنفيذ هذه المرحلة بالتوازي مع المرحلة 3 بعد اكتمال المرحلة 2.

---

## النطاق

### داخل النطاق

- CRUD للتجار (suppliers)
- CRUD للعملاء (customers)
- بحث وتصفية
- أرشفة (soft delete)
- Frontend validation

### خارج النطاق

- ربط الفواتير (المرحلة 5)
- دمج التاجر والعميل في كيان واحد

---

## قصص المستخدم (من PDF)

| # | القصة |
|---|-------|
| 1 | كموظف، أسجّل تاجراً (مورد) ببياناته الكاملة |
| 2 | كموظف، أسجّل عميلاً (مشتري) ببياناته |
| 3 | كمحاسب، أبحث عن تاجر/عميل لإنشاء فاتورة |
| 4 | كمدير، أعطل تاجر/عميل دون حذف سجلاته |

---

## نموذج البيانات

### `traders` (موردون)

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| name | string | اسم التاجر |
| phone | string nullable | |
| national_id | string nullable | رقم الهوية/السجل |
| address | text nullable | |
| city | string nullable | |
| email | string nullable | |
| notes | text nullable | |
| is_active | boolean | default true |
| timestamps | | |
| soft_deletes | | |

### `customers` (مشترون)

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| name | string | اسم العميل |
| phone | string nullable | |
| national_id | string nullable | |
| address | text nullable | |
| city | string nullable | |
| email | string nullable | |
| notes | text nullable | |
| is_active | boolean | default true |
| timestamps | | |
| soft_deletes | | |

---

## مهام Backend

### Routes — Traders

```
GET    /traders           traders.index
GET    /traders/create    traders.create
POST   /traders           traders.store
GET    /traders/{trader}  traders.show
GET    /traders/{trader}/edit traders.edit
PUT    /traders/{trader}  traders.update
DELETE /traders/{trader}  traders.destroy
```

### Routes — Customers

```
GET    /customers           customers.index
GET    /customers/create    customers.create
POST   /customers           customers.store
GET    /customers/{customer} customers.show
GET    /customers/{customer}/edit customers.edit
PUT    /customers/{customer} customers.update
DELETE /customers/{customer} customers.destroy
```

### Shared FormRequest Pattern

| Field | Rules |
|-------|-------|
| name | required, max:255 |
| phone | nullable, regex Sudan phone optional |
| national_id | nullable, max:50 |
| address, city | nullable |
| email | nullable, email |

### Policies

| Action | admin | user |
|--------|:-----:|:----:|
| viewAny | ✓ | ✓ |
| create | ✓ | ✓ |
| update | ✓ | ✓ |
| delete | ✓ | ✗ |

---

## مهام Frontend

### Pages

| Module | Pages |
|--------|-------|
| Traders | Index, Create, Edit, Show |
| Customers | Index, Create, Edit, Show |

### Shared Components

- `ContactForm.vue` — props: `type: 'trader' | 'customer'`
- `ContactSearchInput.vue` — debounced, for invoice forms later
- `ActiveToggle.vue` — is_active switch

### Frontend Validation

- name: required
- phone: optional, numeric/format
- email: optional, valid email
- national_id: optional, max 50

### UI Patterns

- Tab navigation in sidebar: التجار | العملاء
- Table columns: الاسم، الهاتف، المدينة، الحالة
- Show page: بيانات + placeholder "الفواتير المرتبطة" (Phase 5)

---

## معايير القبول

- [ ] CRUD كامل للتجار والعملاء
- [ ] Soft delete — السجل يختفي من القائمة لكن يبقى في DB
- [ ] البحث بالاسم/الهاتف
- [ ] Filter: نشط / معطّل
- [ ] Frontend validation برسائل عربية
- [ ] user لا يرى زر الحذف
- [ ] Show page جاهزة لربط الفواتير

---

## التبعيات → المرحلة 5

- `invoices.trader_id` FK → `traders.id` (فواتير الاستلام)
- `invoices.customer_id` FK → `customers.id` (فواتير البيع)
- Snapshot fields على الفاتورة للأرشفة
