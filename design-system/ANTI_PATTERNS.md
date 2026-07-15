# Anti-patterns

## Do not

1. **Use Jetstream/Breeze leftovers for new UI** — prefer `ui/Button`, `ui/Input`, `ui/Field`.
2. **Paint with raw palette colors** — no `bg-blue-500`, purple neon gradients. Use tokens.
3. **Override skins in Vue** — retheme via `app.css` variables.
4. **Use `space-y-*` / `space-x-*`** — use `flex` + `gap-*`.
5. **Mix Lucide + Tabler in one control**.
6. **Skip DialogTitle / SheetTitle**.
7. **Build custom toasts** — use Sonner.
8. **Commit secrets** (`.env`, encryption keys).
9. **Force `dir=rtl` on SidebarProvider** without rewriting geometry.
10. **Treat this Design System as an in-app route** — it is markdown only under `design-system/`.

## Prefer

| Avoid | Prefer |
|-------|--------|
| `<hr>` | `Separator` |
| Custom spinner | `Skeleton` / disabled Button |
| Colored status span | `Badge` |
| Absolute `left-*` only | Logical `start-*` |

Official components: https://www.shadcn-vue.com/docs/components
