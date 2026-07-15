# المرحلة 5 — إدارة الفواتير

## الهدف

إنشاء وإدارة فواتير **البيع** (خروج سلاح) و**الاستلام** (دخول سلاح) مع أرشفة، طباعة PDF، وتحديث تلقائي لحالة السلاح وسجل الحركة.

## المتطلبات السابقة

- [المرحلة 2 — الأسلحة](./phase-02-weapons-management.md)
- [المرحلة 4 — جهات الاتصال](./phase-04-contacts.md)

---

## النطاق

### داخل النطاق (من PDF)

- رقم الفاتورة (auto-generated)
- تاريخ الفاتورة
- بيانات التاجر (استلام) / العميل (بيع)
- بيانات المستلم (snapshot)
- قيمة العملية
- أرشفة الفواتير
- طباعة الفواتير (PDF)

### خارج النطاق

- تقارير مالية متقدمة (المرحلة 9)
- Multi-branch invoicing

---

## قصص المستخدم

| # | القصة |
|---|-------|
| 1 | كمحاسب، أنشئ فاتورة بيع لعميل مع سلاح واحد أو أكثر |
| 2 | كموظف مخزن، أنشئ فاتورة استلام من تاجر |
| 3 | كمحاسب، أرشّف فاتورة لتصبح للقراءة فقط |
| 4 | كمدير، أطبع فاتورة PDF للأرشفة الورقية |
| 5 | كموظف، لا أعدّل فاتورة مؤرشفة |

---

## نموذج البيانات

### `invoices`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| invoice_number | string unique | INV-2026-00001 |
| invoice_type | enum | `sale`, `receiving` |
| invoice_date | date | |
| trader_id | FK nullable | للاستلام |
| customer_id | FK nullable | للبيع |
| recipient_name | string | snapshot |
| recipient_phone | string nullable | snapshot |
| recipient_national_id | string nullable | snapshot |
| recipient_address | text nullable | snapshot |
| subtotal | decimal(12,2) | |
| tax | decimal(12,2) default 0 | |
| total | decimal(12,2) | |
| notes | text nullable | |
| status | enum | `draft`, `confirmed`, `archived` |
| archived_at | timestamp nullable | |
| created_by | FK users | |
| timestamps | | |

### `invoice_lines`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| invoice_id | FK | |
| weapon_id | FK | |
| description | string nullable | |
| unit_price | decimal(12,2) | |
| quantity | integer default 1 | |
| line_total | decimal(12,2) | |
| timestamps | | |

---

## Business Rules

### Sale Invoice (`sale`)

1. Requires `customer_id` — snapshot copied to recipient fields
2. Each weapon must be `in_stock` or `reserved`
3. On confirm: weapon status → `sold`, movement → `sold`
4. Optional: block sale if weapon has no `active` certificate (config flag)

### Receiving Invoice (`receiving`)

1. Requires `trader_id`
2. Weapons may be new (create inline) or existing
3. On confirm: weapon status → `in_stock`, movement → `received`

### Archive

- Only `confirmed` invoices can be archived
- Archived = read-only forever
- Sets `archived_at` timestamp

### Invoice Number Generation

- Format: `INV-{YYYY}-{5-digit-sequence}`
- DB transaction lock to prevent duplicates

---

## مهام Backend

### Routes

```
GET    /invoices                    invoices.index
GET    /invoices/create             invoices.create
POST   /invoices                    invoices.store
GET    /invoices/{invoice}          invoices.show
GET    /invoices/{invoice}/edit     invoices.edit
PUT    /invoices/{invoice}           invoices.update
POST   /invoices/{invoice}/confirm  invoices.confirm
POST   /invoices/{invoice}/archive  invoices.archive
GET    /invoices/{invoice}/print    invoices.print (PDF stream)
DELETE /invoices/{invoice}          invoices.destroy (draft only)
```

### Services

- `InvoiceService::create()`, `confirm()`, `archive()`
- `InvoicePdfService::generate()` — DomPDF, Arabic RTL support
- `WeaponMovementService` integration on confirm

### FormRequest Validation

| Field | Rules |
|-------|-------|
| invoice_type | required, in:sale,receiving |
| invoice_date | required, date, not future |
| customer_id | required_if:sale |
| trader_id | required_if:receiving |
| lines | required, array, min:1 |
| lines.*.weapon_id | required, exists |
| lines.*.unit_price | required, numeric, min:0 |

### Policy — `InvoicePolicy`

| Action | admin | user |
|--------|:-----:|:----:|
| viewAny | ✓ | ✓ |
| create (sale) | ✓ | ✓ |
| create (receiving) | ✓ | ✓ |
| update (draft) | ✓ | ✓ |
| confirm | ✓ | ✓ |
| archive | ✓ | ✗ |
| print | ✓ | ✓ |
| delete (draft) | ✓ | ✗ |

### PDF Template

- Blade view: `resources/views/pdf/invoice.blade.php`
- RTL, Arabic labels, logo from `THE LOGO.pdf`
- Fields: invoice meta, recipient, line items table, totals, footer

---

## مهام Frontend

### Pages

| Page | Description |
|------|-------------|
| `Invoices/Index.vue` | tabs: الكل / بيع / استلام / مسودة / مؤرشف |
| `Invoices/Create.vue` | type selector → dynamic form |
| `Invoices/Edit.vue` | draft only |
| `Invoices/Show.vue` | read-only view + actions |

### Components

- `InvoiceForm.vue`
- `InvoiceLineItems.vue` — add/remove weapons, price calc
- `InvoiceTypeSelector.vue`
- `CustomerSelector.vue` / `TraderSelector.vue`
- `InvoiceTotals.vue` — live subtotal/total
- `InvoiceStatusBadge.vue`

### Frontend Validation

| Field | Rules |
|-------|-------|
| invoice_type | required |
| invoice_date | required, not future |
| customer_id / trader_id | conditional required |
| lines | min 1 item |
| lines[].weapon_id | required |
| lines[].unit_price | required, min 0 |

### Live Calculations

- `line_total = unit_price * quantity`
- `subtotal = sum(line_totals)`
- `total = subtotal + tax`

---

## معايير القبول

- [ ] Invoice number auto-generated uniquely
- [ ] Sale confirms → weapon status `sold` + movement logged
- [ ] Receiving confirms → weapon status `in_stock` + movement logged
- [ ] Archived invoice cannot be edited (403 or hidden buttons)
- [ ] PDF prints correctly in Arabic RTL with logo
- [ ] Draft can be deleted; confirmed cannot
- [ ] Frontend blocks submit without lines or recipient
- [ ] Snapshot fields preserved even if customer/trader updated later

---

## التبعيات → المرحلة 6

جميع التقارير تعتمد على بيانات الفواتير المؤكدة/المؤرشفة.
