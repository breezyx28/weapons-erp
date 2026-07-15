# shadcn-vue — official documentation map

This file indexes the **[shadcn-vue](https://www.shadcn-vue.com/)** website so agents and humans can jump to the right guide without leaving the Design System pack.

Upstream site: https://www.shadcn-vue.com/

## Get started

| Topic | URL |
|-------|-----|
| Introduction | https://www.shadcn-vue.com/docs |
| Installation | https://www.shadcn-vue.com/docs/installation |
| components.json | https://www.shadcn-vue.com/docs/components-json |
| Theming | https://www.shadcn-vue.com/docs/theming |
| Dark mode | https://www.shadcn-vue.com/docs/dark-mode |
| CLI | https://www.shadcn-vue.com/docs/cli |
| JavaScript (no TS) | https://www.shadcn-vue.com/docs/javascript |
| RTL | https://www.shadcn-vue.com/docs/rtl |
| Figma | https://www.shadcn-vue.com/docs/figma |
| Legacy docs | https://www.shadcn-vue.com/docs/legacy |
| Skills | https://www.shadcn-vue.com/docs/skills |
| Utilities | https://www.shadcn-vue.com/docs/utilities |
| Changelog | https://www.shadcn-vue.com/docs/changelog |
| MCP Server | https://www.shadcn-vue.com/docs/mcp |

## Components

Full list: https://www.shadcn-vue.com/docs/components  

Per-component URLs follow:

```text
https://www.shadcn-vue.com/docs/components/<kebab-name>
```

Examples:

| Component | URL |
|-----------|-----|
| Accordion | https://www.shadcn-vue.com/docs/components/accordion |
| Alert | https://www.shadcn-vue.com/docs/components/alert |
| Alert Dialog | https://www.shadcn-vue.com/docs/components/alert-dialog |
| Avatar | https://www.shadcn-vue.com/docs/components/avatar |
| Badge | https://www.shadcn-vue.com/docs/components/badge |
| Breadcrumb | https://www.shadcn-vue.com/docs/components/breadcrumb |
| Button | https://www.shadcn-vue.com/docs/components/button |
| Button Group | https://www.shadcn-vue.com/docs/components/button-group |
| Calendar | https://www.shadcn-vue.com/docs/components/calendar |
| Card | https://www.shadcn-vue.com/docs/components/card |
| Chart | https://www.shadcn-vue.com/docs/components/chart |
| Checkbox | https://www.shadcn-vue.com/docs/components/checkbox |
| Combobox | https://www.shadcn-vue.com/docs/components/combobox |
| Command | https://www.shadcn-vue.com/docs/components/command |
| Data Table | https://www.shadcn-vue.com/docs/components/data-table |
| Dialog | https://www.shadcn-vue.com/docs/components/dialog |
| Drawer | https://www.shadcn-vue.com/docs/components/drawer |
| Dropdown Menu | https://www.shadcn-vue.com/docs/components/dropdown-menu |
| Empty | https://www.shadcn-vue.com/docs/components/empty |
| Field | https://www.shadcn-vue.com/docs/components/field |
| Form | https://www.shadcn-vue.com/docs/components/form |
| Input | https://www.shadcn-vue.com/docs/components/input |
| Input Group | https://www.shadcn-vue.com/docs/components/input-group |
| Label | https://www.shadcn-vue.com/docs/components/label |
| Pagination | https://www.shadcn-vue.com/docs/components/pagination |
| Popover | https://www.shadcn-vue.com/docs/components/popover |
| Select | https://www.shadcn-vue.com/docs/components/select |
| Separator | https://www.shadcn-vue.com/docs/components/separator |
| Sheet | https://www.shadcn-vue.com/docs/components/sheet |
| Sidebar | https://www.shadcn-vue.com/docs/components/sidebar |
| Skeleton | https://www.shadcn-vue.com/docs/components/skeleton |
| Sonner | https://www.shadcn-vue.com/docs/components/sonner |
| Switch | https://www.shadcn-vue.com/docs/components/switch |
| Table | https://www.shadcn-vue.com/docs/components/table |
| Tabs | https://www.shadcn-vue.com/docs/components/tabs |
| Textarea | https://www.shadcn-vue.com/docs/components/textarea |
| Toggle | https://www.shadcn-vue.com/docs/components/toggle |
| Toggle Group | https://www.shadcn-vue.com/docs/components/toggle-group |
| Tooltip | https://www.shadcn-vue.com/docs/components/tooltip |
| Typography | https://www.shadcn-vue.com/docs/components/typography |

See [COMPONENTS_CATALOG.md](./COMPONENTS_CATALOG.md) for the complete inventory and which ones Al-Farid already vendors.

## Forms

| Topic | URL |
|-------|-----|
| Forms overview | https://www.shadcn-vue.com/docs/forms |
| VeeValidate | https://www.shadcn-vue.com/docs/forms/vee-validate |
| TanStack Form | https://www.shadcn-vue.com/docs/forms/tanstack-form |

Al-Farid also uses **Field / FieldGroup** (see [COMPOSITION.md](./COMPOSITION.md)) and may use VeeValidate in places — prefer Field layout regardless of validation library.

## Registry

| Topic | URL |
|-------|-----|
| Registry | https://www.shadcn-vue.com/docs/registry |
| Getting started | https://www.shadcn-vue.com/docs/registry/getting-started |
| Examples | https://www.shadcn-vue.com/docs/registry/examples |
| FAQ | https://www.shadcn-vue.com/docs/registry/faq |
| registry.json | https://www.shadcn-vue.com/docs/registry/registry-json |
| registry-item.json | https://www.shadcn-vue.com/docs/registry/registry-item-json |

## Blocks (composition examples)

shadcn-vue components power Blocks. Cross-reference the original Blocks gallery (often React first; adapt with `shadcn-vue add`):

| Resource | URL |
|----------|-----|
| Blocks home | https://ui.shadcn.com/blocks |
| Dashboard | https://ui.shadcn.com/blocks/dashboard |
| Login / Auth | https://ui.shadcn.com/blocks (auth section) |
| Sidebar | https://www.shadcn-vue.com/docs/components/sidebar |
| Workspace root components | [ROOT_COMPONENTS.md](./ROOT_COMPONENTS.md) |
| Full v4 Blocks inventory | [V4_BLOCKS.md](./V4_BLOCKS.md) |

Project recipes: [BLOCKS.md](./BLOCKS.md)

## CLI commands (official)

```bash
# Init (creates components.json, CSS vars, aliases)
npx shadcn-vue@latest init

# Add components (source copied into the project)
npx shadcn-vue@latest add button
npx shadcn-vue@latest add card dialog select field sidebar

# Project info
npx shadcn-vue@latest info

# Diff / view docs for a component (when supported by CLI version)
npx shadcn-vue@latest docs button
```

## How Al-Farid is configured

See [`../components.json`](../components.json):

- **style:** `reka-nova`
- **rtl:** `true`
- **iconLibrary:** `lucide`
- **cssVariables:** `true`
- **baseColor:** `neutral`
- **aliases:** `@/Components`, `@/Components/ui`, `@/lib/utils`

Brand green + Cairo are **project overlays** on top of shadcn theming — [THEMING.md](./THEMING.md), [FOUNDATIONS.md](./FOUNDATIONS.md).

## Related ecosystems

| Tool | URL |
|------|-----|
| Reka UI (primitives) | https://reka-ui.com/ |
| Tailwind CSS v4 | https://tailwindcss.com/docs |
| Lucide | https://lucide.dev/ |
| Vue Sonner | https://vue-sonner.vercel.app/ |
| Unovis | https://unovis.dev/ |
