# Examples (copy-paste)

Snippets mirror Al-Farid patterns. Adapt routes and copy as needed.

Official examples also live on each component page, e.g.  
https://www.shadcn-vue.com/docs/components/button

## Button variants

```vue
<script setup lang="ts">
import { IconCheck } from '@tabler/icons-vue'
import { Button } from '@/Components/ui/button'
</script>

<template>
  <div class="flex flex-wrap gap-2">
    <Button>افتراضي</Button>
    <Button variant="secondary">ثانوي</Button>
    <Button variant="outline">إطار</Button>
    <Button variant="ghost">شفاف</Button>
    <Button variant="destructive">حذف</Button>
    <Button size="sm">
      <IconCheck data-icon="inline-start" />
      مع أيقونة
    </Button>
  </div>
</template>
```

## Field form inside Card

```vue
<script setup lang="ts">
import { ref } from 'vue'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/Components/ui/card'
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import { Textarea } from '@/Components/ui/textarea'

const name = ref('')
const notes = ref('')
</script>

<template>
  <Card class="mx-auto max-w-2xl">
    <CardHeader>
      <CardTitle>نموذج</CardTitle>
      <CardDescription>Field + FieldGroup</CardDescription>
    </CardHeader>
    <CardContent>
      <form @submit.prevent>
        <FieldGroup>
          <Field>
            <FieldLabel for="name">الاسم</FieldLabel>
            <Input id="name" v-model="name" />
          </Field>
          <Field>
            <FieldLabel for="notes">ملاحظات</FieldLabel>
            <Textarea id="notes" v-model="notes" rows="3" />
          </Field>
          <div class="flex gap-2">
            <Button type="submit">حفظ</Button>
            <Button type="button" variant="outline">إلغاء</Button>
          </div>
        </FieldGroup>
      </form>
    </CardContent>
  </Card>
</template>
```

Docs: https://www.shadcn-vue.com/docs/components/field

## Dialog

```vue
<script setup lang="ts">
import { Button } from '@/Components/ui/button'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@/Components/ui/dialog'
</script>

<template>
  <Dialog>
    <DialogTrigger as-child>
      <Button variant="outline">فتح</Button>
    </DialogTrigger>
    <DialogContent dir="rtl">
      <DialogHeader>
        <DialogTitle>عنوان</DialogTitle>
        <DialogDescription>الوصف — DialogTitle مطلوب.</DialogDescription>
      </DialogHeader>
      <DialogFooter>
        <Button>حفظ</Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
```

## Toast (Sonner)

```ts
import { toast } from 'vue-sonner'

toast.success('تمت العملية بنجاح')
toast.error('حدث خطأ')
```

Mount toaster once at app root (see `resources/js/app.ts`).  
Docs: https://www.shadcn-vue.com/docs/components/sonner

## Login Block

Use:

- Layout: `resources/js/Layouts/GuestLayout.vue`
- Form: `resources/js/Components/LoginForm.vue`
- Page wiring: `resources/js/Pages/Auth/Login.vue`

Pattern:

```vue
<GuestLayout>
  <LoginForm
    v-model:email="form.email"
    v-model:password="form.password"
    v-model:remember="form.remember"
    :errors="form.errors"
    :processing="form.processing"
    :can-reset-password="true"
    @submit="submit"
  />
</GuestLayout>
```

## Dashboard Block

Compose:

1. `QuickActions`
2. `SectionCards` (`stats` prop)
3. `ChartAreaInteractive` / `ChartPieWeapons` / `ChartBarInvoices`
4. Optional table

Reference implementation: `resources/js/Pages/Dashboard.vue`

Mock stats shape:

```ts
{
  total_weapons: 128,
  in_stock: 74,
  sold: 41,
  invoices_this_month: 18,
  revenue_this_month: 245000,
  expiring_certificates: 5,
  movements_today: 9,
}
```

## App shell

```vue
<AppLayout title="العنوان" :breadcrumbs="items">
  <!-- page -->
</AppLayout>
```

Breadcrumbs helper: `formBreadcrumbs(indexLabel, indexHref, currentLabel)` from `@/lib/breadcrumbs`.

Sidebar docs: https://www.shadcn-vue.com/docs/components/sidebar

## Color swatches (Tailwind)

Use utilities — never raw hex in components:

```html
<div class="bg-background text-foreground" />
<div class="bg-primary text-primary-foreground" />
<div class="bg-muted text-muted-foreground" />
<div class="bg-card border-border" />
<div class="bg-[var(--chart-1)]" />
```

Token definitions: [THEMING.md](./THEMING.md)
