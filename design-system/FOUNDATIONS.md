# Foundations

Source of truth: [`../resources/css/app.css`](../resources/css/app.css)

Official theming guide: https://www.shadcn-vue.com/docs/theming  
Dark mode: https://www.shadcn-vue.com/docs/dark-mode  
RTL: https://www.shadcn-vue.com/docs/rtl

## Typography

| Token | Value |
|-------|--------|
| `--font-sans` | `'Cairo', ui-sans-serif, sans-serif` |
| `--font-heading` | same as sans |

- Loaded via Google Fonts (`Cairo` 400–700) in `app.css`.
- Body: `font-sans` / `text-foreground`.
- Prefer hierarchy via weight + `text-muted-foreground`, not oversized display type.
- Font specimen: https://fonts.google.com/specimen/Cairo

Official typography utilities (optional add):  
https://www.shadcn-vue.com/docs/components/typography

## Radius

| Token | Value |
|-------|--------|
| `--radius` | `0.625rem` |
| `--radius-sm` | `calc(var(--radius) * 0.6)` |
| `--radius-md` | `calc(var(--radius) * 0.8)` |
| `--radius-lg` | `var(--radius)` |
| `--radius-xl` | `calc(var(--radius) * 1.4)` |

Use `rounded-sm` / `rounded-md` / `rounded-lg` / `rounded-xl`.

## Color (semantic OKLCH)

Never hardcode `bg-blue-500`. Use tokens:

| Token | Tailwind |
|-------|----------|
| background / foreground | `bg-background`, `text-foreground` |
| card | `bg-card` |
| primary | `bg-primary`, `text-primary` |
| secondary / muted / accent | `bg-muted`, `text-muted-foreground` |
| destructive | `text-destructive` |
| border / input / ring | `border-border`, `ring-ring` |
| chart-1 … chart-5 | `var(--chart-n)` |
| sidebar-* | sidebar shell |

**Brand primary (light):** `oklch(0.63 0.17 149)`  
**Brand primary (dark):** `oklch(0.72 0.19 150)`

Full variable tables: [THEMING.md](./THEMING.md)

## Dark mode

- Applied with `class="dark"` on `<html>` (`resources/views/app.blade.php`).
- Variant: `@custom-variant dark (&:is(.dark *));`
- Change appearance via CSS variables, not per-component `dark:bg-*` brand overrides.
- App is **dark-by-default**.

## RTL

- `components.json`: `"rtl": true`
- Content: `dir="rtl" lang="ar"` on main inset ([LAYOUTS.md](./LAYOUTS.md)).
- SidebarProvider uses `dir="ltr"` for chrome geometry; inset stays RTL.
- Prefer logical properties: `ps-` / `pe-` / `ms-` / `me-` / `start` / `end`.

## Spacing

- Page padding: `px-4 py-4 lg:px-6 md:py-6`
- Stacks: `flex flex-col gap-*` — **not** `space-y-*`
- Form cards: `max-w-2xl` / `max-w-4xl` inside gutters
