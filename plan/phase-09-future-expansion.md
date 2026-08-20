# المرحلة 9 — التوسع المستقبلي (خارطة طريق)

## الهدف

توثيق التوسعات المستقبلية المذكورة في PDF — كمرجع للقرارات التقنية لاحقاً.

## المتطلبات السابقة

- المراحل 1–8 مكتملة (النظام الأساسي production-ready)

---

## فهرس المراحل الفرعية

| المرحلة | الملف | الحالة |
|---------|-------|--------|
| 9a | [phase-09a-pwa.md](./phase-09a-pwa.md) | **قيد التنفيذ / مكتمل** — PWA + تنقل موبايل |
| 9b | [phase-09b-email-notifications.md](./phase-09b-email-notifications.md) | مؤجّل — بريد SMTP (استضافة) |
| 9c | (لاحقاً) | تقارير مالية متقدمة |
| 9d | (لاحقاً) | تعدد الفروع |

> **قرار 2026-07-13:** إزالة WhatsApp من الخارطة — تكلفة USD/APIs خارجية غير مناسبة للسودان. البديل: إشعارات داخل التطبيق (موجودة) + بريد SMTP على الاستضافة (9b).

راجع [docs/decisions/2026-07-13-no-whatsapp-use-email.md](../decisions/2026-07-13-no-whatsapp-use-email.md).

---

## 1. تطبيق موبايل (Phase 9a — PWA)

### المشكلة

المستخدمون يريدون متابعة المحل من الهاتف (فحص حالة سلاح، تنبيه تصديق).

### التوصية

**PWA** — أقل تكلفة، نفس codebase:

- `vite-plugin-pwa`
- Service worker (أصول ثابتة + network-first للصفحات)
- قائمة تنقل موبايل (drawer RTL)
- تثبيت على الشاشة الرئيسية

### خارج نطاق 9a

- Sanctum API كامل (لتطبيق native لاحقاً)
- Web Push (اختياري مستقبلاً — بدون مزود USD)
- React Native / Flutter

---

## 2. إشعارات البريد الإلكتروني (Phase 9b — مؤجّل)

### المشكلة

تنبيهات خارج التطبيق (تصديق ينتهي، فشل نسخ احتياطي) دون الاعتماد على APIs مدفوعة بالدولار.

### الحل

Laravel Mail + **SMTP الاستضافة المشتركة** (cPanel):

| الحدث | القناة |
|-------|--------|
| تصديق ينتهي (30/15/7 يوم) | mail + database |
| فشل النسخ الاحتياطي | mail (admin) |
| ملخص يومي (اختياري) | mail |

### Architecture

```
Scheduler → Notification (mail + database) → SMTP hosting
```

- توسيع `CertificateExpiringNotification` بقناة `mail`
- تفضيلات المستخدم: `notification_preferences` JSON (اختياري)
- Queue: database (موجود)

### Rough Effort

1–2 weeks (بعد توفر حساب SMTP على الاستضافة)

**لا يتطلب:** Twilio، Meta WhatsApp، أو أي API خارجي مدفوع.

---

## 3. تقارير مالية متقدمة (Phase 9c)

### المشكلة

المحاسب يحتاج beyond basic sales report.

### Features

| Report | Description |
|--------|-------------|
| الأرباح والخسائر | Revenue - cost (needs purchase cost on weapons) |
| ملخص ضريبي | Tax totals by period |
| ذمم العملاء | Outstanding (if credit sales added) |
| تكلفة المخزon | Inventory valuation |

### Schema Delta

- Add `purchase_cost` to `weapons`
- Add `payment_status` to invoices (paid, partial, credit)
- ~~Add `expenses` table (optional)~~ — **مُنفَّذ** كميزة مستقلة، راجع [phase-expenses.md](./phase-expenses.md)

### Rough Effort

3–4 weeks

---

## 4. ربط أكثر من فرع (Phase 9d)

### المشكلة

توسع المحل لعدة مواقع — كل فرع له مخزon مستقل.

### Schema Delta

```
branches (id, name, address, is_active)
├── branch_id on: weapons, invoices, users
└── RBAC: admin/user + branch assignment on users
```

### Rough Effort

4–6 weeks (high risk — touches all modules)

---

## Priority Matrix

| Priority | Feature | Rationale |
|----------|---------|-----------|
| 1 | **9a PWA / Mobile nav** | طلب المستخدمين، تكلفة معتدلة |
| 2 | **9b Email SMTP** | تنبيهات خارج التطبيق بدون USD APIs |
| 3 | **9c Advanced finance** | يحتاج تغييرات schema |
| 4 | **9d Multi-branch** | refactor كبير — عند التوسع |

---

## Decision Log

When starting any Phase 9 item, create:

```
docs/decisions/YYYY-MM-DD-{feature}.md
```

---

## معايير البدء

- [x] Phases 1–8 implemented
- [ ] Production stable (30 days feedback — recommended)
- [x] Backup and audit in place
- [x] Business owner prioritized PWA first; email deferred; WhatsApp removed

---

## ملاحظة

المرحلة 9a **تُنفَّذ** في الكود. البنود 9b–9d تبقى planning حتى يُطلب تنفيذها.
