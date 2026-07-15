# المرحلة 6 — التقارير ولوحة المتابعة

## الهدف

توفير لوحة تحكم بالإحصائيات العامة وجميع التقارير المذكورة في PDF مع تصفية وتصدير.

## المتطلبات السابقة

- [المرحلة 2 — الأسلحة](./phase-02-weapons-management.md)
- [المرحلة 3 — التصاديق](./phase-03-certificates-permits.md)
- [المرحلة 5 — الفواتير](./phase-05-invoices.md)

---

## النطاق (من PDF)

| التقرير | الوصف |
|---------|-------|
| تقرير الأسلحة الموجودة | inventory by status/type |
| تقرير المبيعات | sales by date range, customer |
| تقرير التصاديق | active/expired/expiring |
| تقرير الحركة اليومية | all movements today |
| إحصائيات عامة | dashboard KPIs |

---

## قصص المستخدم

| # | القصة |
|---|-------|
| 1 | كمدير، أرى overview للمحل على لوحة التحكم |
| 2 | كمحاسب، أصدّر تقرير مبيعات لشهر محدد PDF |
| 3 | كموظف مخزن، أرى حركة اليوم |
| 4 | كمدير، أرى عدد التصاديق المنتهية |

---

## لوحة التحكم (Dashboard)

### KPI Cards

| Card | Query |
|------|-------|
| إجمالي الأسلحة | `weapons.count()` |
| في المخزن | `status = in_stock` |
| مباع | `status = sold` |
| فواتير هذا الشهر | `invoices` current month confirmed |
| إيرادات الشهر | `sum(total)` sale invoices |
| تصاديق تنتهي قريباً | within 30 days |
| حركات اليوم | `weapon_movements` today |

### Charts (@unovis/vue via shadcn chart)

- مبيعات آخر 6 أشهر — `ChartAreaInteractive.vue`
- توزيع الأسلحة بالحالة — unovis donut/bar
- RTL chart config via shadcn RTL tokens

### UI Components

- KPI cards → `SectionCards.vue`
- Report tables → shadcn `Table` + `@tanstack/vue-table` (`DataTable.vue`)

---

## التقارير

### 1. تقرير الأسلحة الموجودة

**Route:** `GET /reports/weapons`

| Filter | Options |
|--------|---------|
| status | all, in_stock, sold, etc. |
| weapon_type_id | dropdown |
| date range | registration date |

**Columns:** رقم السلاح، النوع، الصانع، الموديل، الحالة، تاريخ التسجيل

**Export:** PDF, CSV

---

### 2. تقرير المبيعات

**Route:** `GET /reports/sales`

| Filter | Options |
|--------|---------|
| date_from, date_to | required |
| customer_id | optional |
| status | confirmed, archived |

**Columns:** رقم الفاتورة، التاريخ، العميل، عدد الأسلحة، الإجمالي

**Summary row:** total sales count, total revenue

---

### 3. تقرير التصاديق

**Route:** `GET /reports/certificates`

| Filter | Options |
|--------|---------|
| status | active, expiring_soon, expired, all |
| date range | expiry date |

**Columns:** رقم التصديق، رقم السلاح، تاريخ البداية، تاريخ النهاية، الحالة

---

### 4. تقرير الحركة اليومية

**Route:** `GET /reports/daily-movements`

| Filter | Options |
|--------|---------|
| date | default today |

**Columns:** الوقت، رقم السلاح، نوع الحركة، من حالة، إلى حالة، المستخدم، ملاحظات

---

## مهام Backend

### Report Controller Pattern

```php
// app/Http/Controllers/Reports/WeaponsReportController.php
public function index(Request $request): Response
{
    $this->authorize('viewReports', User::class);
    $data = $this->reportService->weapons($request->validated());
    return Inertia::render('Reports/Weapons/Index', $data);
}
```

### Export Service

- `ReportExportService::toPdf($view, $data)`
- `ReportExportService::toCsv($headers, $rows)`
- Shared hosting: generate synchronously (no queue for exports < 1000 rows)

### Authorization

| Report | admin | user |
|--------|:-----:|:----:|
| Dashboard | ✓ | ✓ |
| Weapons | ✓ | ✓ |
| Sales | ✓ | ✓ |
| Certificates | ✓ | ✓ |
| Daily movements | ✓ | ✓ |

---

## مهام Frontend

### Pages

| Page | Path |
|------|------|
| `Dashboard.vue` | replaces Phase 1 stub |
| `Reports/Weapons/Index.vue` | |
| `Reports/Sales/Index.vue` | |
| `Reports/Certificates/Index.vue` | |
| `Reports/DailyMovements/Index.vue` | |

### Shared Components

- `ReportFilters.vue` — date range, dropdowns, reset
- `ExportButtons.vue` — PDF + CSV
- `KpiCard.vue`
- `ReportTable.vue` — sortable columns, pagination

### Frontend Validation (filters)

- date_to >= date_from
- date range max 1 year (optional performance guard)

---

## Shared Hosting Notes

- Large reports: paginate server-side (50 rows default)
- CSV preferred over Excel (no extra package weight)
- Cache dashboard KPIs for 5 minutes: `Cache::remember('dashboard.kpis', 300, ...)`

---

## معايير القبول

- [ ] Dashboard shows live KPI counts
- [ ] Each report filters correctly
- [ ] جميع التقارير متاحة لـ admin و user
- [ ] PDF export renders Arabic RTL
- [ ] CSV export downloads with UTF-8 BOM (Excel Arabic support)
- [ ] Daily movements shows today's data by default
- [ ] Empty states: "لا توجد بيانات للفترة المحددة"

---

## التبعيات → المرحلة 7

التقارير تُستخدم كأساس لمراجعة سلامة البيانات قبل تفعيل audit logging الكامل.
