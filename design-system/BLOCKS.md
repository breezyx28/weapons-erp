# Blocks

Page-level compositions. Prefer assembling primitives + shared components over one-offs.

## Related catalogs in this Design System

| Doc | Scope |
|-----|--------|
| [V4_BLOCKS.md](./V4_BLOCKS.md) | Full shadcn-vue v4 registry (`dashboard-01`, `login-*`, `signup-*`, `otp-*`, `sidebar-01`…`16`) + `pages/blocks` browser |
| [ROOT_COMPONENTS.md](./ROOT_COMPONENTS.md) | Workspace root `components/` (shell, dashboard parts, Cards demos) |
| This file | Al-Farid **applied** recipes |

Official: https://ui.shadcn.com/blocks · https://www.shadcn-vue.com/docs/components/sidebar · https://www.shadcn-vue.com/docs/components/chart

## Canonical Blocks in Al-Farid

| Block | Building blocks | Code references |
|-------|-----------------|-----------------|
| **Shell** | AppLayout, AppSidebar, SiteHeader | `Layouts/AppLayout.vue`, `Components/AppSidebar.vue` |
| **Dashboard** | QuickActions, SectionCards, charts | `Pages/Dashboard.vue` (upstream: `dashboard-01`) |
| **Charts** | ChartArea / Pie / Bar | `Components/Chart*.vue` + `ui/chart` |
| **Login** | GuestLayout + LoginForm | `Pages/Auth/Login.vue` (registry: `login-*`) |
| **Forms** | Field + Card | `ContactForm.vue`, `LoginForm.vue` |

Copy-paste: [EXAMPLES.md](./EXAMPLES.md)

### Dashboard recipe

1. `AppLayout` + title  
2. `QuickActions`  
3. `SectionCards` with KPI `stats`  
4. Chart row  
5. Optional movements table  

Upstream: `dashboard-01` — [V4_BLOCKS.md](./V4_BLOCKS.md) and root [`SectionCards.vue`](../../components/SectionCards.vue).

### Login recipe

1. `GuestLayout`  
2. `LoginForm` with v-models, errors, submit  

Upstream variants: `login-01` … `login-05`.

### Shell recipe

See [LAYOUTS.md](./LAYOUTS.md). Prefer **`sidebar-14`** (right sidebar) for RTL shells.

## Upstream registry (quick)

```bash
npx shadcn-vue@latest add dashboard-01
npx shadcn-vue@latest add sidebar-14
npx shadcn-vue@latest add login-03
```

## Domain Blocks (ERP — do not port wholesale)

InvoiceForm, WeaponCatalogSearch, CertificateForm — extract Field/Card structure only.
