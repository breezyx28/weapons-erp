# shadcn-vue v4 Blocks registry

Source in this workspace:

| Path | Role |
|------|------|
| [`../../vue-repo/shadcn-vue/apps/v4/pages/blocks/`](../../vue-repo/shadcn-vue/apps/v4/pages/blocks/) | Nuxt pages that browse blocks (`index.vue`, `[...categories].vue`) |
| [`../../vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/`](../../vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/) | Block implementations + `_registry.ts` |
| [`../../vue-repo/shadcn-vue/apps/v4/registry.json`](../../vue-repo/shadcn-vue/apps/v4/registry.json) | Published registry metadata |

Official browsing:

- https://ui.shadcn.com/blocks  
- https://www.shadcn-vue.com/docs/registry  

Install (when using registry CLI):

```bash
npx shadcn-vue@latest add dashboard-01
npx shadcn-vue@latest add login-03
npx shadcn-vue@latest add sidebar-14
```

## Blocks browser pages

| File | Behavior |
|------|----------|
| `pages/blocks/index.vue` | Featured: `dashboard-01`, `sidebar-07`, `sidebar-03`, `login-03`, `login-04` |
| `pages/blocks/[...categories].vue` | Fetches `/api/category/:categories` and renders `BlockDisplay` for each block name |

Categories used in registry: **dashboard**, **authentication**, **sidebar**.

---

## Dashboard

| Block | Description |
|-------|-------------|
| [`dashboard-01`](../../vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/dashboard-01/) | Dashboard with sidebar, charts, and data table |

**Parts:** `AppSidebar`, `SiteHeader`, `SectionCards`, `ChartAreaInteractive`, `DataTable`, `NavMain`, `NavSecondary`, `NavUser`, `NavDocuments`, `DraggableRow`, `DragHandle`

Mirrored at workspace root: [ROOT_COMPONENTS.md](./ROOT_COMPONENTS.md)

---

## Authentication — Login

| Block | Description |
|-------|-------------|
| `login-01` | Simple login form |
| `login-02` | Two-column login with cover image |
| `login-03` | Login with muted background |
| `login-04` | Login with form + image |
| `login-05` | Simple email-only login |

Path pattern: `registry/new-york-v4/blocks/<name>/page.vue` + `components/LoginForm.vue`

## Authentication — Signup

| Block | Description |
|-------|-------------|
| `signup-01` | Simple signup form |
| `signup-02` | Two-column signup with cover image |
| `signup-03` | Signup with muted background |
| `signup-04` | Signup with form + image |
| `signup-05` | Signup with social providers |

Also: root [`SignupForm.vue`](../../components/SignupForm.vue)

## Authentication — OTP

| Block | Description |
|-------|-------------|
| `otp-01` | Simple OTP verification |
| `otp-02` | Two-column OTP with cover image |
| `otp-03` | OTP with muted background |
| `otp-04` | OTP with form + image |
| `otp-05` | OTP with social providers |

## Sidebar

| Block | Description |
|-------|-------------|
| `sidebar-01` | Simple sidebar with sectioned navigation *(folder present)* |
| `sidebar-02` | Collapsible sections |
| `sidebar-03` | Submenus |
| `sidebar-04` | Floating sidebar with submenus |
| `sidebar-05` | Collapsible submenus |
| `sidebar-06` | Submenus as dropdowns |
| `sidebar-07` | Collapses to icons |
| `sidebar-08` | Inset sidebar with secondary nav |
| `sidebar-09` | Collapsible nested sidebars |
| `sidebar-10` | Sidebar in a popover |
| `sidebar-11` | Collapsible file tree |
| `sidebar-12` | Sidebar with calendar |
| `sidebar-13` | Sidebar in a dialog |
| `sidebar-14` | **Sidebar on the right** (matches Al-Farid RTL shell pattern) |
| `sidebar-15` | Left + right sidebars |
| `sidebar-16` | Sticky site header + sidebar |
| `sidebar-demo` | Demo/entry sidebar block |
| `products-01` | Products layout using sidebar chrome |

Docs: https://www.shadcn-vue.com/docs/components/sidebar

---

## Mapping to Al-Farid

| Need in Al-Farid | Prefer block / root component |
|------------------|-------------------------------|
| Right inset sidebar | `sidebar-14` + adapted `AppSidebar` |
| Ops dashboard | `dashboard-01` → Arabic `SectionCards` / charts |
| Login | `login-03` / `login-01` Field form → `LoginForm` |
| Signup reference | `signup-*` / root `SignupForm` |
| Sticky header + sidebar | `sidebar-16` |

App recipes: [BLOCKS.md](./BLOCKS.md) · [LAYOUTS.md](./LAYOUTS.md) · [EXAMPLES.md](./EXAMPLES.md)

## Registry dependencies (dashboard-01)

Typical primitives pulled by `dashboard-01`:

`sidebar`, `chart`, `card`, `select`, `badge`, `button`, `checkbox`, `dropdown-menu`, `label`, `table`, `tabs`, `avatar`, `separator`

Plus npm: `@unovis/vue`, `@unovis/ts`, `@tanstack/vue-table`

## How to browse locally

From the `vue-repo/shadcn-vue/apps/v4` Nuxt app (when running):

- `/blocks` — featured blocks  
- `/blocks/sidebar`, `/blocks/authentication`, `/blocks/dashboard` — category pages  

See `pages/blocks/index.vue` and `pages/blocks/[...categories].vue`.
