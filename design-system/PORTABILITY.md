# Portability checklist

Use this **markdown Design System** plus the referenced source files in another Vue 3 + Tailwind v4 + shadcn-vue app.

There is **no** in-app gallery — copy the docs folder and the UI sources.

## 1. Dependencies

```bash
npm i reka-ui class-variance-authority clsx tailwind-merge vue-sonner @vueuse/core
npm i @lucide/vue @tabler/icons-vue
npm i @unovis/vue @unovis/ts three   # if using charts
```

Plus Tailwind v4, `tw-animate-css`, Vue 3, TypeScript as needed.  
Install guide: https://www.shadcn-vue.com/docs/installation

## 2. Copy from Al-Farid / workspace

| Path | Notes |
|------|-------|
| `farid-guns/design-system/` | This documentation pack (**required**) |
| `farid-guns/resources/css/app.css` | Tokens + Cairo |
| `farid-guns/components.json` | Adjust aliases/paths |
| `farid-guns/resources/js/Components/ui/` | Primitives |
| `farid-guns/resources/js/lib/utils.ts` | `cn` |
| `farid-guns/resources/js/Layouts/*` | Optional shell |
| `components/` (workspace root) | Optional reference — dashboard-01 pieces + Cards ([ROOT_COMPONENTS.md](./ROOT_COMPONENTS.md)) |
| `vue-repo/shadcn-vue/apps/v4/registry/new-york-v4/blocks/` | Optional — install via CLI instead of copying wholesale ([V4_BLOCKS.md](./V4_BLOCKS.md)) |

## 3. Init / sync with CLI

```bash
npx shadcn-vue@latest init
npx shadcn-vue@latest add button card field sidebar sonner
```

## 4. Root HTML

```html
<html lang="ar" dir="rtl" class="dark font-sans">
```

Mount Sonner toaster next to the app root.

## 5. Strip domain logic

Remove SDG currency, draft reminders, guns/invoice forms, Ziggy-specific nav — keep tokens + `ui` + docs.

## 6. Verify

- [ ] `Button` shows brand primary green  
- [ ] RTL Field labels align  
- [ ] Sidebar inset layout OK  
- [ ] `toast.success` works  
- [ ] Charts render if Unovis installed  

## 7. Theming

Edit CSS variables only — [THEMING.md](./THEMING.md) · https://www.shadcn-vue.com/docs/theming
