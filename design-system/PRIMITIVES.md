# Primitives installed in Al-Farid

Location: [`../resources/js/Components/ui/`](../resources/js/Components/ui/)

Built with [Reka UI](https://reka-ui.com/) + shadcn-vue **reka-nova**.

Official catalog (all available components): [COMPONENTS_CATALOG.md](./COMPONENTS_CATALOG.md)  
Site index: https://www.shadcn-vue.com/docs/components

```bash
npx shadcn-vue@latest add <component>
```

## Installed directories

| Dir | When to use | Docs |
|-----|-------------|------|
| `alert` | Inline callouts | [Alert](https://www.shadcn-vue.com/docs/components/alert) |
| `avatar` | User image + fallback | [Avatar](https://www.shadcn-vue.com/docs/components/avatar) |
| `badge` | Status chips / counts | [Badge](https://www.shadcn-vue.com/docs/components/badge) |
| `breadcrumb` | Page trail | [Breadcrumb](https://www.shadcn-vue.com/docs/components/breadcrumb) |
| `button` | Actions (`variant`, `size`) | [Button](https://www.shadcn-vue.com/docs/components/button) |
| `card` | Section containers | [Card](https://www.shadcn-vue.com/docs/components/card) |
| `chart` | Unovis wrappers | [Chart](https://www.shadcn-vue.com/docs/components/chart) |
| `checkbox` | Booleans | [Checkbox](https://www.shadcn-vue.com/docs/components/checkbox) |
| `dialog` | Modals — always include Title | [Dialog](https://www.shadcn-vue.com/docs/components/dialog) |
| `dropdown-menu` | Menus / overflow | [Dropdown Menu](https://www.shadcn-vue.com/docs/components/dropdown-menu) |
| `field` | Form layout | [Field](https://www.shadcn-vue.com/docs/components/field) |
| `input` | Text fields | [Input](https://www.shadcn-vue.com/docs/components/input) |
| `label` | Labels (prefer Field) | [Label](https://www.shadcn-vue.com/docs/components/label) |
| `select` | Selects | [Select](https://www.shadcn-vue.com/docs/components/select) |
| `separator` | Dividers | [Separator](https://www.shadcn-vue.com/docs/components/separator) |
| `sheet` | Side panels / mobile sidebar | [Sheet](https://www.shadcn-vue.com/docs/components/sheet) |
| `sidebar` | App chrome | [Sidebar](https://www.shadcn-vue.com/docs/components/sidebar) |
| `skeleton` | Loading | [Skeleton](https://www.shadcn-vue.com/docs/components/skeleton) |
| `sonner` | Toasts | [Sonner](https://www.shadcn-vue.com/docs/components/sonner) |
| `table` | Tables | [Table](https://www.shadcn-vue.com/docs/components/table) |
| `tabs` | Tabs | [Tabs](https://www.shadcn-vue.com/docs/components/tabs) |
| `textarea` | Multiline | [Textarea](https://www.shadcn-vue.com/docs/components/textarea) |
| `tooltip` | Hover hints | [Tooltip](https://www.shadcn-vue.com/docs/components/tooltip) |

## Import pattern

```ts
import { Button } from '@/Components/ui/button'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
```

Snippets: [EXAMPLES.md](./EXAMPLES.md) · Composition: [COMPOSITION.md](./COMPOSITION.md)
