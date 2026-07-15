<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import type { InertiaForm } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import { Checkbox } from '@/Components/ui/checkbox'
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import { Textarea } from '@/Components/ui/textarea'

export interface ContactFormData {
    name: string
    phone: string
    national_id: string
    address: string
    city: string
    email: string
    notes: string
    is_active: boolean
}

const props = defineProps<{
    form: InertiaForm<ContactFormData>
    type: 'trader' | 'customer'
    cancelRoute: string
}>()

const labels = {
    trader: {
        name: 'اسم التاجر',
        title: 'التاجر',
    },
    customer: {
        name: 'اسم العميل',
        title: 'العميل',
    },
}

const emit = defineEmits<{
    submit: []
}>()
</script>

<template>
    <form @submit.prevent="emit('submit')">
        <FieldGroup>
            <Field :data-invalid="!!form.errors.name">
                <FieldLabel for="name">{{ labels[type].name }} *</FieldLabel>
                <Input
                    id="name"
                    v-model="form.name"
                    :aria-invalid="!!form.errors.name"
                    required
                />
                <p v-if="form.errors.name" class="text-destructive text-sm">
                    {{ form.errors.name }}
                </p>
            </Field>
            <div class="grid gap-4 sm:grid-cols-2">
                <Field>
                    <FieldLabel for="phone">الهاتف</FieldLabel>
                    <Input id="phone" v-model="form.phone" />
                </Field>
                <Field>
                    <FieldLabel for="national_id">رقم الهوية</FieldLabel>
                    <Input id="national_id" v-model="form.national_id" />
                </Field>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <Field>
                    <FieldLabel for="city">المدينة</FieldLabel>
                    <Input id="city" v-model="form.city" />
                </Field>
                <Field>
                    <FieldLabel for="email">البريد الإلكتروني</FieldLabel>
                    <Input id="email" v-model="form.email" type="email" />
                    <p v-if="form.errors.email" class="text-destructive text-sm">
                        {{ form.errors.email }}
                    </p>
                </Field>
            </div>
            <Field>
                <FieldLabel for="address">العنوان</FieldLabel>
                <Input id="address" v-model="form.address" />
            </Field>
            <Field>
                <FieldLabel for="notes">ملاحظات</FieldLabel>
                <Textarea id="notes" v-model="form.notes" rows="3" />
            </Field>
            <Field class="flex flex-row items-center gap-2">
                <Checkbox id="is_active" v-model:checked="form.is_active" />
                <FieldLabel for="is_active">نشط</FieldLabel>
            </Field>
            <div class="flex gap-2">
                <Button type="submit" :disabled="form.processing"> حفظ </Button>
                <Button variant="outline" type="button" as-child>
                    <Link :href="cancelRoute"> إلغاء </Link>
                </Button>
            </div>
        </FieldGroup>
    </form>
</template>
