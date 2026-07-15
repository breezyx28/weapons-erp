# Root `components/` library

Path (workspace): [`../../components/`](../../components/)

Reference Vue components that ship alongside Al-Farid — mostly extracted from shadcn-vue **dashboard-01** / signup patterns, plus a set of **Cards** demos.

They use `@/components/ui/*` aliases (Nuxt/Vite style), Tabler icons, and the same Card/Badge/Sidebar primitives as the Design System.

> Prefer adapting these into `farid-guns/resources/js/Components/` (or a new app) rather than importing across package roots without path aliases.

## Shell & navigation

| File | Role | Related v4 block |
|------|------|------------------|
| [`AppSidebar.vue`](../../components/AppSidebar.vue) | Application sidebar shell | `dashboard-01`, `sidebar-*` |
| [`SiteHeader.vue`](../../components/SiteHeader.vue) | Top bar / sticky header | `dashboard-01`, `sidebar-16` |
| [`NavMain.vue`](../../components/NavMain.vue) | Primary nav items | dashboard / sidebar |
| [`NavSecondary.vue`](../../components/NavSecondary.vue) | Footer / secondary nav | dashboard / sidebar |
| [`NavUser.vue`](../../components/NavUser.vue) | User menu in sidebar | dashboard / sidebar |
| [`NavDocuments.vue`](../../components/NavDocuments.vue) | Document / project list section | `dashboard-01` |

## Dashboard body

| File | Role | Related v4 block |
|------|------|------------------|
| [`SectionCards.vue`](../../components/SectionCards.vue) | KPI metric cards (revenue/customers/…) with Badge trends | `dashboard-01` |
| [`ChartAreaInteractive.vue`](../../components/ChartAreaInteractive.vue) | Interactive area chart (Unovis) | `dashboard-01` |
| [`DataTable.vue`](../../components/DataTable.vue) | TanStack table + tabs/filters demo | `dashboard-01` |
| [`DraggableRow.vue`](../../components/DraggableRow.vue) | DnD row wrapper for table | `dashboard-01` |
| [`DragHandle.vue`](../../components/DragHandle.vue) | Drag handle control | `dashboard-01` |

## Auth

| File | Role | Related v4 block |
|------|------|------------------|
| [`SignupForm.vue`](../../components/SignupForm.vue) | Card + Field signup form | `signup-01` … `signup-05` |

(Login forms live under registry blocks as `LoginForm.vue`; Al-Farid also has `farid-guns/.../LoginForm.vue`.)

## Cards demos (`components/Cards/`)

Composable Card examples for dashboards / fintech / IoT UIs. Browse source under [`../../components/Cards/`](../../components/Cards/).

| File | Typical UI |
|------|------------|
| [`CardsDemo.vue`](../../components/Cards/CardsDemo.vue) | Gallery wrapper composing multiple cards |
| [`Stats.vue`](../../components/Cards/Stats.vue) | Stat metrics |
| [`AnalyticsCard.vue`](../../components/Cards/AnalyticsCard.vue) | Analytics summary |
| [`Payments.vue`](../../components/Cards/Payments.vue) | Payments list / status |
| [`PayoutThreshold.vue`](../../components/Cards/PayoutThreshold.vue) | Threshold / slider settings |
| [`ClaimableBalance.vue`](../../components/Cards/ClaimableBalance.vue) | Balance claim CTA |
| [`ContributionHistory.vue`](../../components/Cards/ContributionHistory.vue) | History list |
| [`DividendIncome.vue`](../../components/Cards/DividendIncome.vue) | Income summary |
| [`SavingsTargets.vue`](../../components/Cards/SavingsTargets.vue) | Savings goals |
| [`PowerUsage.vue`](../../components/Cards/PowerUsage.vue) | Usage / meter card |
| [`QrConnect.vue`](../../components/Cards/QrConnect.vue) | QR connect |
| [`AccountAccess.vue`](../../components/Cards/AccountAccess.vue) | Access / permissions |
| [`NotificationSettings.vue`](../../components/Cards/NotificationSettings.vue) | Notification toggles |
| [`NewMilestone.vue`](../../components/Cards/NewMilestone.vue) | Milestone form card |
| [`EmptyDistributeTrack.vue`](../../components/Cards/EmptyDistributeTrack.vue) | Empty state |
| [`SidebarNav.vue`](../../components/Cards/SidebarNav.vue) | Mini sidebar inside a card |
| [`UiElements.vue`](../../components/Cards/UiElements.vue) | Mixed UI elements showcase |

## How this relates to Al-Farid

| Root component | Al-Farid counterpart (adapted / RTL / Arabic) |
|----------------|-----------------------------------------------|
| `AppSidebar` | `farid-guns/resources/js/Components/AppSidebar.vue` |
| `SiteHeader` | `SiteHeader.vue` |
| `SectionCards` | `SectionCards.vue` (localized KPIs) |
| `ChartAreaInteractive` | `ChartAreaInteractive.vue` |
| `Nav*` | `NavMain` / `NavSecondary` / `NavUser` |
| `SignupForm` | Template still available; app uses Login/Auth pages |

## Usage guidelines

1. Keep styling on **semantic tokens** (`bg-card`, `text-muted-foreground`) when porting.
2. For RTL apps, flip layout with logical properties — see [FOUNDATIONS.md](./FOUNDATIONS.md).
3. Treat `Cards/*` as **inspiration Blocks**, not domain entities.
4. Full dashboard composition → [V4_BLOCKS.md](./V4_BLOCKS.md) (`dashboard-01`) and [BLOCKS.md](./BLOCKS.md).

## External links

- shadcn Blocks: https://ui.shadcn.com/blocks  
- Dashboard block: https://ui.shadcn.com/blocks/dashboard  
- Sidebar docs: https://www.shadcn-vue.com/docs/components/sidebar  
- Card docs: https://www.shadcn-vue.com/docs/components/card  
- Chart docs: https://www.shadcn-vue.com/docs/components/chart  
