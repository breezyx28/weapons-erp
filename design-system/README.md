# Al-Farid Design System

**Markdown-only** design system for **الفريد** (Al-Farid).  
Portable package of tokens, composition rules, Blocks recipes, and links into the official [shadcn-vue](https://www.shadcn-vue.com/) documentation.

> This folder is **not** an in-app route. Copy or read these `.md` files when building other Vue apps.

## Stack (this project)

| Layer | Choice |
|-------|--------|
| Framework | Vue 3 + TypeScript + Inertia (Laravel host) |
| Styling | Tailwind CSS v4 + OKLCH CSS variables |
| Components | [shadcn-vue](https://www.shadcn-vue.com/) **reka-nova**, [Reka UI](https://reka-ui.com/) |
| Icons (UI) | [@lucide/vue](https://lucide.dev/) |
| Icons (app) | [@tabler/icons-vue](https://tabler.io/icons) |
| Charts | [Unovis](https://unovis.dev/) via `ui/chart` |
| Toasts | [vue-sonner](https://vue-sonner.vercel.app/) |
| Direction | RTL (`"rtl": true` in `components.json`) |
| Theme | Dark by default (`class="dark"` on `<html>`) |
| Font | Cairo |

## Document map

| File | Contents |
|------|----------|
| [SHADCN_VUE.md](./SHADCN_VUE.md) | Official shadcn-vue website map (install, theming, CLI, RTL, forms, registry…) |
| [COMPONENTS_CATALOG.md](./COMPONENTS_CATALOG.md) | Full official component list + install vs installed-here |
| [ROOT_COMPONENTS.md](./ROOT_COMPONENTS.md) | Workspace root [`components/`](../../components/) shell, dashboard parts, Cards demos |
| [V4_BLOCKS.md](./V4_BLOCKS.md) | shadcn-vue v4 Blocks from `vue-repo/.../blocks` + pages/blocks browser |
| [FOUNDATIONS.md](./FOUNDATIONS.md) | Color, type, radius, dark mode, RTL |
| [THEMING.md](./THEMING.md) | CSS variables & retheme guide |
| [PRIMITIVES.md](./PRIMITIVES.md) | Installed `farid-guns` `Components/ui` primitives |
| [COMPOSITION.md](./COMPOSITION.md) | Forms, cards, buttons, class rules |
| [LAYOUTS.md](./LAYOUTS.md) | AppLayout & GuestLayout |
| [ICONS.md](./ICONS.md) | Lucide vs Tabler |
| [UTILITIES.md](./UTILITIES.md) | `cn`, breadcrumbs, toaster, composables |
| [BLOCKS.md](./BLOCKS.md) | Al-Farid shell / dashboard / login recipes |
| [EXAMPLES.md](./EXAMPLES.md) | Copy-paste Vue snippets |
| [PORTABILITY.md](./PORTABILITY.md) | Checklist to use in another app |
| [ANTI_PATTERNS.md](./ANTI_PATTERNS.md) | What not to do |

## Source of truth in the app

| Path | Role |
|------|------|
| [`../resources/css/app.css`](../resources/css/app.css) | Tokens |
| [`../components.json`](../components.json) | shadcn-vue config |
| [`../resources/js/Components/ui/`](../resources/js/Components/ui/) | Primitives (Al-Farid) |
| [`../resources/js/Layouts/`](../resources/js/Layouts/) | Shell layouts |
| [`../../components/`](../../components/) | Reference root components (dashboard-01 + Cards) |
| [`../../vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/`](../../vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/) | Full v4 Blocks registry |
| [`../../vue-repo/shadcn-vue/apps/v4/pages/blocks/`](../../vue-repo/shadcn-vue/apps/v4/pages/blocks/) | Blocks browser pages |

## Official links (start here)

- Docs home: https://www.shadcn-vue.com/docs  
- Components: https://www.shadcn-vue.com/docs/components  
- Installation: https://www.shadcn-vue.com/docs/installation  
- Theming: https://www.shadcn-vue.com/docs/theming  
- Dark mode: https://www.shadcn-vue.com/docs/dark-mode  
- CLI: https://www.shadcn-vue.com/docs/cli  
- RTL: https://www.shadcn-vue.com/docs/rtl  
- Forms: https://www.shadcn-vue.com/docs/forms  
- components.json: https://www.shadcn-vue.com/docs/components-json  
- Registry: https://www.shadcn-vue.com/docs/registry  
- Blocks (shadcn UI reference): https://ui.shadcn.com/blocks  

## CLI cheatsheet

```bash
npx shadcn-vue@latest init
npx shadcn-vue@latest add button card dialog
npx shadcn-vue@latest add sidebar
npx shadcn-vue@latest info
```

See [SHADCN_VUE.md](./SHADCN_VUE.md) for the full official surface, and [PORTABILITY.md](./PORTABILITY.md) to reuse this system elsewhere.
