# Layouts

## AppLayout (authenticated)

File: [`../resources/js/Layouts/AppLayout.vue`](../resources/js/Layouts/AppLayout.vue)

### Structure

```
SidebarProvider (dir=ltr)
  SidebarInset (dir=rtl, lang=ar)
    SiteHeader (title)
    PageBreadcrumbs? (if breadcrumbs prop)
    slot
  AppSidebar (side=right, variant=inset)
```

### Props

| Prop | Type | Notes |
|------|------|-------|
| `title` | `string?` | Header title |
| `breadcrumbs` | `PageBreadcrumb[]?` | Under title |

Helper: `formBreadcrumbs()` in [`../resources/js/lib/breadcrumbs.ts`](../resources/js/lib/breadcrumbs.ts)

### Shell pieces

| Component | Role |
|-----------|------|
| `AppSidebar.vue` | Nav + brand |
| `SiteHeader.vue` | Title + bells + trigger |
| `NavMain` / `NavSecondary` / `NavUser` | Sections |

Docs: https://www.shadcn-vue.com/docs/components/sidebar

## GuestLayout (auth)

File: [`../resources/js/Layouts/GuestLayout.vue`](../resources/js/Layouts/GuestLayout.vue)

- Centered `max-w-sm` on `bg-muted`
- Brand monogram “ف”
- Slot for login / reset forms

## Page chrome

- `PageHeader.vue` — title + `#actions`
- `PageBreadcrumbs.vue` — trail

## RTL note

Keep `SidebarProvider` as `dir="ltr"` and content `dir="rtl"` unless you rewrite sidebar geometry. Official RTL notes: https://www.shadcn-vue.com/docs/rtl
