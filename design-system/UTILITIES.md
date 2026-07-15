# Utilities & composables

## Core

| Path | Export | Port? |
|------|--------|-------|
| [`../resources/js/lib/utils.ts`](../resources/js/lib/utils.ts) | `cn()` — clsx + tailwind-merge | **Yes** |
| [`../resources/js/lib/breadcrumbs.ts`](../resources/js/lib/breadcrumbs.ts) | `formBreadcrumbs`, `dashboardBreadcrumb` | Yes (localize labels) |
| [`../resources/js/lib/currency.ts`](../resources/js/lib/currency.ts) | `formatCurrency` (ج.س) | Domain — replace for other apps |
| [`../resources/js/lib/draftReminders.ts`](../resources/js/lib/draftReminders.ts) | Draft scan | Domain-only |

## Composables

| Path | Port? |
|------|-------|
| `composables/useTableSort.ts` | Yes |
| `composables/useFormDraft.ts` | Optional |
| `composables/useDraftReminders.ts` | Domain-only |

## Toasts

- UI: `Components/ui/sonner`
- Mounted in `resources/js/app.ts` (`position: 'bottom-left'`)
- API: `import { toast } from 'vue-sonner'`
- Docs: https://www.shadcn-vue.com/docs/components/sonner · https://vue-sonner.vercel.app/

## Status helpers (app)

`StatusBadge`, `InvoiceStatusBadge`, `CertificateStatusBadge` — Arabic/domain labels; pattern only when porting.

## Official utilities

shadcn-vue utilities docs: https://www.shadcn-vue.com/docs/utilities  
(e.g. scroll-fade, shimmer when added via CLI)
