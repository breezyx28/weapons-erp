# Theming

## Source files

| File | Role |
|------|------|
| [`../resources/css/app.css`](../resources/css/app.css) | `:root`, `.dark`, `@theme inline` |
| [`../components.json`](../components.json) | shadcn-vue config |
| [`../resources/views/app.blade.php`](../resources/views/app.blade.php) | `class="dark font-sans"` |

Official: https://www.shadcn-vue.com/docs/theming · https://www.shadcn-vue.com/docs/dark-mode · https://www.shadcn-vue.com/docs/components-json

## components.json (Al-Farid)

```json
{
  "style": "reka-nova",
  "font": "cairo",
  "iconLibrary": "lucide",
  "rtl": true,
  "tailwind": {
    "css": "resources/css/app.css",
    "baseColor": "neutral",
    "cssVariables": true
  }
}
```

## Retheme without touching Vue

1. Change `--primary` / `--sidebar-primary` (and `.dark` counterparts) in `app.css`.
2. Optionally adjust `--chart-*`.
3. Keep semantic names; components keep using `bg-primary`.

```css
:root {
  --primary: oklch(0.58 0.18 149);
  --sidebar-primary: oklch(0.58 0.18 149);
}
```

## Token → Tailwind

`@theme inline` maps CSS vars to utilities (`bg-primary`, `text-muted-foreground`, …).

| CSS var | Utility |
|---------|---------|
| `--background` | `bg-background` |
| `--foreground` | `text-foreground` |
| `--primary` | `bg-primary` |
| `--muted-foreground` | `text-muted-foreground` |
| `--border` | `border-border` |
| `--sidebar` | `bg-sidebar` |
| `--chart-1` | chart config |

## Light vs dark (summary)

**Light:** background white, primary green `oklch(0.63 0.17 149)`, radius `0.625rem`.  

**Dark:** background `oklch(0.145 0 0)`, primary `oklch(0.72 0.19 150)`, translucent borders.

## Adding components

```bash
npx shadcn-vue@latest add <name>
```

https://www.shadcn-vue.com/docs/cli
