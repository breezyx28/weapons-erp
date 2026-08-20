<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

import MakeAutocomplete from '@/Components/MakeAutocomplete.vue'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'
import { Textarea } from '@/Components/ui/textarea'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    weapon: {
        id: number
        serial_number: string
        weapon_type_id: number
        make: string | null
        model: string | null
        caliber: string | null
        status: string
        purchase_date: string | null
        notes: string | null
    }
    weaponTypes: Array<{ id: number; name: string }>
    statuses: Record<string, string>
}>()

const form = useForm({
    serial_number: props.weapon.serial_number,
    weapon_type_id: String(props.weapon.weapon_type_id),
    make: props.weapon.make ?? '',
    model: props.weapon.model ?? '',
    caliber: props.weapon.caliber ?? '',
    status: props.weapon.status,
    purchase_date: props.weapon.purchase_date ?? '',
    notes: props.weapon.notes ?? '',
})

const submit = () => {
    form.put(route('weapons.update', props.weapon.id))
}
</script>

<template>
    <Head title="تعديل سلاح" />

    <AppLayout
        title="تعديل سلاح"
        :breadcrumbs="formBreadcrumbs('الأسلحة', route('weapons.index'), 'تعديل سلاح')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل السلاح {{ weapon.serial_number }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit">
                        <FieldGroup>
                            <Field :data-invalid="!!form.errors.serial_number">
                                <FieldLabel for="serial_number">رقم السلاح *</FieldLabel>
                                <Input id="serial_number" v-model="form.serial_number" required />
                                <p v-if="form.errors.serial_number" class="text-destructive text-sm">
                                    {{ form.errors.serial_number }}
                                </p>
                            </Field>
                            <Field>
                                <FieldLabel>نوع السلاح *</FieldLabel>
                                <Select v-model="form.weapon_type_id">
                                    <SelectTrigger>
                                        <SelectValue placeholder="اختر النوع" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="type in weaponTypes"
                                            :key="type.id"
                                            :value="String(type.id)"
                                        >
                                            {{ type.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </Field>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <Field>
                                    <FieldLabel for="make">الصانع</FieldLabel>
                                    <MakeAutocomplete id="make" v-model="form.make" />
                                </Field>
                                <Field>
                                    <FieldLabel for="model">الموديل</FieldLabel>
                                    <Input id="model" v-model="form.model" />
                                </Field>
                            </div>
                            <Field>
                                <FieldLabel for="caliber">العيار</FieldLabel>
                                <Input id="caliber" v-model="form.caliber" />
                            </Field>
                            <Field>
                                <FieldLabel>الحالة *</FieldLabel>
                                <Select v-model="form.status">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="(label, value) in statuses"
                                            :key="value"
                                            :value="value"
                                        >
                                            {{ label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </Field>
                            <Field>
                                <FieldLabel for="purchase_date">تاريخ الشراء</FieldLabel>
                                <Input id="purchase_date" v-model="form.purchase_date" type="date" />
                            </Field>
                            <Field>
                                <FieldLabel for="notes">ملاحظات</FieldLabel>
                                <Textarea id="notes" v-model="form.notes" rows="3" />
                            </Field>
                            <div class="flex gap-2">
                                <Button type="submit" :disabled="form.processing"> حفظ </Button>
                                <Button variant="outline" type="button" as-child>
                                    <Link :href="route('weapons.show', weapon.id)"> إلغاء </Link>
                                </Button>
                            </div>
                        </FieldGroup>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
