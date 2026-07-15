# المرحلة 7 — الأمان، التدقيق، والنسخ الاحتياطي

## الهدف

تطبيق متطلبات **الجانب الأمني** من PDF: تسجيل كامل للعمليات، حماية الحسابات، نسخ احتياطي تلقائي، ومتابعة أي تعديل.

## المتطلبات السابقة

- جميع المراحل 1–6 مكتملة (الكيانات موجودة للتدقيق)

---

## النطاق (من PDF)

- تسجيل كامل لكل العمليات
- حماية للحسابات والصلاحيات
- حفظ تلقائي للبيانات (backup)
- متابعة أي تعديل أو حركة داخل النظام

---

## قصص المستخدم

| # | القصة |
|---|-------|
| 1 | كمدير، أرى من عدّل سلاحاً ومتى |
| 2 | كمدير، أراجع سجل عمليات مستخدم محدد |
| 3 | كمدير، أتأكد أن backup يومي يعمل |
| 4 | كمدير، أعطّل حساب موظف دون حذفه |

---

## نموذج البيانات

### `activity_logs`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| user_id | FK nullable | null = system |
| action | string | created, updated, deleted, confirmed, archived |
| subject_type | string | morph |
| subject_id | bigint | |
| old_values | json nullable | |
| new_values | json nullable | |
| ip_address | string nullable | |
| user_agent | string nullable | |
| created_at | timestamp | immutable |

### `backups`

| العمود | النوع | ملاحظات |
|--------|-------|---------|
| id | bigint PK | |
| filename | string | |
| disk | string | local, ftp, s3 |
| size_bytes | bigint | |
| status | enum | pending, completed, failed |
| error_message | text nullable | |
| created_at | timestamp | |

---

## مهام Backend

### Activity Logging

**Option A (recommended):** Observer pattern

```php
// app/Observers/WeaponObserver.php
public function updated(Weapon $weapon): void
{
    ActivityLogService::log('updated', $weapon, $weapon->getOriginal(), $weapon->getAttributes());
}
```

**Models to observe:**

- Weapon, WeaponCertificate, Trader, Customer, Invoice, User

**Excluded:** `weapon_movements` (already immutable audit trail)

### ActivityLogService

```php
ActivityLogService::log(string $action, Model $subject, ?array $old, ?array $new): void
```

- Capture: user_id, IP, user agent
- Sensitive fields masked: password, remember_token

### Routes — Audit (Manager only)

```
GET /audit-logs              audit.index
GET /audit-logs/{log}        audit.show
GET /audit-logs/export       audit.export (CSV)
```

Filters: user, action, subject type, date range

### Account Security

| Feature | Implementation |
|---------|----------------|
| Disable account | `users.is_active = false` — middleware check |
| Password policy | min 8 chars, mixed case (configurable) |
| Session timeout | `SESSION_LIFETIME=120` minutes |
| Login throttle | Laravel `RateLimiter` — 5 attempts/minute |

### Permission Hardening

- Review all Policies — least privilege audit checklist
- `Gate::before` — admin bypass for admin role
- Seed file documenting default permissions per role (`admin`, `user`)

---

## النسخ الاحتياطي

### Package

```bash
composer require spatie/laravel-backup
php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"
```

### Schedule

```php
$schedule->command('backup:run')->dailyAt('02:00');
$schedule->command('backup:clean')->dailyAt('03:00');
```

### Shared Hosting Strategy

| Constraint | Solution |
|------------|----------|
| No long-running processes | Sync backup via scheduler |
| Limited disk | Keep 7 daily + 4 weekly max |
| No local reliability | Destination: FTP or S3-compatible |
| mysqldump path | Configure in `config/database.php` |

### Backup Destinations (pick one)

1. **FTP** to secondary server
2. **S3-compatible** (Cloudflare R2, Backblaze B2)
3. **Local** + manual download (fallback)

### Monitoring

- Log backup result to `backups` table
- Dashboard widget: "آخر نسخة احتياطية: {date}" — admin only
- Notification on failure

---

## مهام Frontend

### Pages

| Page | Access |
|------|--------|
| `Audit/Index.vue` | admin |
| `Audit/Show.vue` | admin |
| `Settings/Backup.vue` | admin — status + manual trigger |

### Components

- `ActivityLogTable.vue` — diff view old vs new
- `BackupStatusCard.vue`

---

## معايير القبول

- [ ] Create/update/delete on weapons logs activity
- [ ] Invoice confirm/archive logs activity
- [ ] Password not stored in activity log
- [ ] Disabled user cannot login (Arabic message)
- [ ] Daily backup runs via cron
- [ ] Backup file exists on configured destination
- [ ] Manager views audit log with filters
- [ ] Login locked after 5 failed attempts

---

## التبعيات → المرحلة 8

بعد تأمين البيانات والتدقيق، يمكن refactor الواجهة بأمان.
