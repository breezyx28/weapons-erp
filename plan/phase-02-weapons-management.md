# المرحلة 2 — إدارة الأسلحة

## الهدف

بناء سجل كامل للأسلحة مع أنواعها، حالاتها، البحث السريع، وسجل حركة غير قابل للحذف لكل سلاح.

## المتطلبات السابقة

- [المرحلة 1 — الأساس](./phase-01-foundation.md) مكتملة

---

## النطاق

### داخل النطاق

- CRUD للأسلحة
- أنواع الأسلحة (weapon types)
- حالات السلاح (status)
- سجل الحركة (movement log)
- بحث سريع وتصفية
- Frontend + Backend validation

### خارج النطاق

- ربط الفواتير (المرحلة 5)
- التصاديق (المرحلة 3)
- طباعة تقارير (المرحلة 6)

---

## قصص المستخدم (من PDF)

| # | القصة |
|---|-------|
| 1 | كموظف مخزن، أسجّل سلاحاً جديداً برقم تسلسلي ونوعه |
| 2 | كموظف، أبحث عن سلاح برقمه خلال ثوانٍ |
| 3 | كمدير، أرى حالة كل سلاح (متوفر، مباع، منقول...) |
| 4 | كموظف مخزن، أرى سجل حركة كامل لكل سلاح |
| 5 | كمحاسب، أعرض الأسلحة دون تعديل |

---

## نموذج البيانات

### `weapon_types`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| name | string | مثال: بندقية، مسدس، ذخيرة |
| description | text nullable | |
| is_active | boolean | |
| timestamps | | |

### `weapons`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| serial_number | string unique | رقم السلاح |
| weapon_type_id | FK | |
| make | string nullable | الصانع |
| model | string nullable | الموديل |
| caliber | string nullable | العيار |
| status | enum | انظر أدناه |
| purchase_date | date nullable | |
| notes | text nullable | |
| created_by | FK users | |
| timestamps | | |
| soft_deletes | | |

**Status enum:**

| Value | العربية |
|-------|---------|
| `in_stock` | في المخزن |
| `sold` | مباع |
| `transferred` | منقول |
| `maintenance` | صيانة |
| `reserved` | محجوز |

### `weapon_movements`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| weapon_id | FK | |
| movement_type | enum | انظر أدناه |
| from_status | string nullable | |
| to_status | string nullable | |
| reference_type | string nullable | morph (Invoice later) |
| reference_id | bigint nullable | |
| notes | text nullable | |
| performed_by | FK users | |
| created_at | timestamp | **immutable — no updated_at** |

**Movement type enum:**

| Value | العربية |
|-------|---------|
| `registered` | تسجيل جديد |
| `status_change` | تغيير حالة |
| `sold` | بيع |
| `received` | استلام |
| `transferred` | نقل |
| `note_added` | ملاحظة |

---

## مهام Backend

### Routes

```
GET    /weapons              weapons.index
GET    /weapons/create       weapons.create
POST   /weapons              weapons.store
GET    /weapons/{weapon}     weapons.show
GET    /weapons/{weapon}/edit weapons.edit
PUT    /weapons/{weapon}     weapons.update
DELETE /weapons/{weapon}     weapons.destroy
GET    /api/weapons/search   weapons.search (Inertia partial reload)
```

### Controller + FormRequest

- `WeaponController` — Inertia responses
- `StoreWeaponRequest` / `UpdateWeaponRequest`:
  - `serial_number`: required, unique, max:100
  - `weapon_type_id`: required, exists
  - `status`: required, in enum
  - `make`, `model`, `caliber`: optional, max lengths

### Policy — `WeaponPolicy`

| Action | admin | user |
|--------|:-----:|:----:|
| viewAny | ✓ | ✓ |
| view | ✓ | ✓ |
| create | ✓ | ✓ |
| update | ✓ | ✓ |
| delete | ✓ | ✗ |

### Movement Log Service

- `WeaponMovementService::log($weapon, $type, $data)`
- يُستدعى تلقائياً عند: create, status change, update notes
- **لا delete/update** على `weapon_movements`

### Search

- Query scope: `scopeSearch($query, $term)` — serial_number, make, model, type name
- Inertia deferred/lazy prop للنتائج

### Weapon Types CRUD

- Admin فقط: `/weapon-types` CRUD
- Dropdown في نموذج السلاح

---

## مهام Frontend

> **UI:** استخدم مكوّنات shadcn-vue من `resources/js/Components/ui/` — Button, Input, Select, Dialog, Table, Badge, Field.

### Pages (Inertia)

| Page | Path |
|------|------|
| `Weapons/Index.vue` | قائمة + بحث + تصفية بالحالة/النوع |
| `Weapons/Create.vue` | نموذج إنشاء |
| `Weapons/Edit.vue` | نموذج تعديل |
| `Weapons/Show.vue` | تفاصيل + timeline الحركة |

### Components

- `WeaponForm.vue` — نموذج مشترك create/edit
- `WeaponStatusBadge.vue` — badge ملوّن بالحالة
- `WeaponMovementTimeline.vue` — timeline RTL
- `WeaponSearchInput.vue` — debounced search

### Frontend Validation (VeeValidate)

| Field | Rules |
|-------|-------|
| serial_number | required, max:100 |
| weapon_type_id | required |
| status | required |
| make, model, caliber | max lengths |
| purchase_date | valid date, not future |

---

## واجهة المستخدم (مبدئية — قبل المرحلة 8)

- جدول بترقيم صفحات (pagination)
- Badge للحالة
- Timeline RTL على صفحة العرض
- Empty state: "لا توجد أسلحة مسجّلة"

---

## معايير القبول

- [ ] إنشاء سلاح يسجّل movement `registered`
- [ ] تغيير الحالة يسجّل movement `status_change`
- [ ] serial_number فريد — رسالة عربية عند التكرار
- [ ] البحث يرجع نتائج خلال debounce 300ms
- [ ] user لا يرى زر الحذف
- [ ] admin فقط يحذف الأسلحة
- [ ] movement log لا يُحذف من أي واجهة
- [ ] Frontend validation يمنع submit بدون serial/type/status

---

## التبعيات

- **→ المرحلة 3:** ربط التصاديق بـ `weapons.id`
- **→ المرحلة 5:** movements تُنشأ من الفواتير
