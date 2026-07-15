# المرحلة 3 — إدارة التصاديق (تصاريح الأسلحة)

## الهدف

تتبع التصاريح الرسمية لكل سلاح مع تواريخ البداية والنهاية، حالة التصديق، وتنبيهات قبل انتهاء الصلاحية.

## المتطلبات السابقة

- [المرحلة 2 — الأسلحة](./phase-02-weapons-management.md) مكتملة

---

## النطاق

### داخل النطاق

- CRUD تصاديق مرتبطة بسلاح
- حالة التصديق (نشط، منتهي، معلّق، ملغى)
- تنبيهات قبل الانتهاء (30/15/7 أيام)
- قائمة "تنتهي قريباً"
- إشعارات داخل التطبيق

### خارج النطاق

- WhatsApp notifications (المرحلة 9)
- Email (اختياري — يُذكر كتحسين إذا SMTP متاح)

---

## قصص المستخدم (من PDF)

| # | القصة |
|---|-------|
| 1 | كموظف، أسجّل تصديقاً لسلاح برقم تصديق وتواريخ |
| 2 | كمدير، أرى التصاديق التي تنتهي خلال 30 يوماً |
| 3 | كموظف، أتلقى تنبيهاً داخل النظام قبل انتهاء تصديق |
| 4 | كمحاسب، أعرض تقرير التصاديق (المرحلة 6) |

---

## نموذج البيانات

### `weapon_certificates`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| weapon_id | FK weapons | |
| certificate_number | string unique | رقم التصديق |
| issued_at | date | تاريخ البداية |
| expires_at | date | تاريخ النهاية |
| status | enum | computed + stored |
| issuing_authority | string nullable | الجهة المصدرة |
| document_path | string nullable | scan PDF/image |
| notes | text nullable | |
| created_by | FK users | |
| timestamps | | |
| soft_deletes | | |

**Status enum:**

| Value | العربية | Logic |
|-------|---------|-------|
| `active` | نشط | expires_at > today |
| `expiring_soon` | ينتهي قريباً | within alert window |
| `expired` | منتهي | expires_at < today |
| `revoked` | ملغى | manual |
| `pending` | معلّق | manual |

### `certificate_alerts`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| weapon_certificate_id | FK | |
| alert_days | integer | 30, 15, or 7 |
| sent_at | timestamp | |
| notified_users | json | user IDs |

---

## مهام Backend

### Routes

```
GET    /certificates              certificates.index
GET    /certificates/create       certificates.create
POST   /certificates              certificates.store
GET    /certificates/{cert}       certificates.show
GET    /certificates/{cert}/edit  certificates.edit
PUT    /certificates/{cert}       certificates.update
DELETE /certificates/{cert}       certificates.destroy
GET    /certificates/expiring     certificates.expiring
```

### FormRequest Validation

| Field | Rules |
|-------|-------|
| weapon_id | required, exists |
| certificate_number | required, unique, max:100 |
| issued_at | required, date |
| expires_at | required, date, after:issued_at |
| document | nullable, file, mimes:pdf,jpg,png, max:5MB |

### Scheduled Command

```bash
php artisan make:command CheckCertificateExpiry
```

- Schedule: daily at 08:00 (`$schedule->command('certificates:check-expiry')->dailyAt('08:00')`)
- Logic:
  1. Update status for all certificates
  2. For certs expiring in 30/15/7 days — create in-app notification if not already sent
  3. Notify: admin + user roles

### In-App Notifications

- Laravel database notifications table
- `CertificateExpiringNotification`
- Bell icon in header with unread count

### Policy — `WeaponCertificatePolicy`

| Action | admin | user |
|--------|:-----:|:----:|
| viewAny | ✓ | ✓ |
| create | ✓ | ✓ |
| update | ✓ | ✓ |
| delete | ✓ | ✗ |

---

## مهام Frontend

### Pages

| Page | Description |
|------|-------------|
| `Certificates/Index.vue` | جدول + tabs: الكل / نشط / ينتهي قريباً / منتهي |
| `Certificates/Create.vue` | نموذج + weapon selector (searchable) |
| `Certificates/Edit.vue` | تعديل |
| `Certificates/Show.vue` | تفاصيل + رابط للسلاح |
| `Certificates/Expiring.vue` | قائمة التصاديق المنتهية قريباً |

### Components

- `CertificateForm.vue`
- `CertificateStatusBadge.vue`
- `WeaponSelector.vue` — autocomplete from weapons search
- `NotificationBell.vue` — header component

### Frontend Validation

| Field | Rules |
|-------|-------|
| weapon_id | required |
| certificate_number | required, max:100 |
| issued_at | required, valid date |
| expires_at | required, after issued_at |
| document | file type/size if present |

---

## Shared Hosting Notes

- Scheduler يعتمد على cron واحد (من المرحلة 1)
- File uploads: `storage/app/certificates/` — symlink `public/storage`
- Max upload size: تحقق من `upload_max_filesize` في php.ini

---

## معايير القبول

- [ ] تصديق مرتبط بسلاح موجود
- [ ] expires_at must be after issued_at — frontend + backend
- [ ] Daily command يحدّث الحالات
- [ ] تنبيه عند 30 يوم قبل الانتهاء (مرة واحدة)
- [ ] صفحة "تنتهي قريباً" تعرض النتائج الصحيحة
- [ ] رفع مستند PDF/صورة يعمل
- [ ] Notification bell يظهر التنبيهات غير المقروءة

---

## التبعيات → المرحلة 5

الفواتires قد تتحقق من وجود تصديق `active` قبل البيع (business rule اختياري — يُحدَّد في Phase 5).
