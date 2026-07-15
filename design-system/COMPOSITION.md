# Composition rules

Aligned with shadcn-vue practices. Official forms: https://www.shadcn-vue.com/docs/forms

## Forms

- Use **`FieldGroup` + `Field` + `FieldLabel`** — not raw spacing divs for form chrome.
- Validation: `data-invalid` on `Field`, `aria-invalid` on control; error text below.
- Prefer patterns in `LoginForm` / `ContactForm`.

Docs: https://www.shadcn-vue.com/docs/components/field

## Cards

Full composition: `CardHeader` / `CardTitle` / `CardDescription` / `CardContent` / `CardFooter`.  
https://www.shadcn-vue.com/docs/components/card

## Buttons

- Variants: `default` | `outline` | `ghost` | `secondary` | `destructive` | `link`
- Icons: `data-icon="inline-start"` | `inline-end` (Tabler in app code)
- Loading: `disabled` + label change

https://www.shadcn-vue.com/docs/components/button

## Classnames

- Semantic tokens only (`bg-primary`, not `bg-green-600`)
- Conditional: `cn()` from `@/lib/utils`
- Stacks: `flex` + `gap-*` — **never** `space-y-*`
- Equal box: `size-*`

## Overlays

- Dialog / Sheet need Title (`sr-only` if hidden)
- Do not invent overlay `z-index`

## Feedback

| Need | Use | Docs |
|------|-----|------|
| Toast | Sonner `toast()` | https://www.shadcn-vue.com/docs/components/sonner |
| Inline | Alert | https://www.shadcn-vue.com/docs/components/alert |
| Chip | Badge | https://www.shadcn-vue.com/docs/components/badge |
| Loading | Skeleton | https://www.shadcn-vue.com/docs/components/skeleton |
| Empty | Empty (optional add) | https://www.shadcn-vue.com/docs/components/empty |

Snippets: [EXAMPLES.md](./EXAMPLES.md)
