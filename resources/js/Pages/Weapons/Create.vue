<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

import AddWeaponTypeDialog from '@/Components/AddWeaponTypeDialog.vue'
import type { WeaponCatalogResult } from '@/Components/WeaponCatalogSearch.vue'
import WeaponCatalogSearch from '@/Components/WeaponCatalogSearch.vue'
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
import { useFormDraft } from '@/composables/useFormDraft'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    weaponTypes: Array<{ id: number; name: string }>
    statuses: Record<string, string>
}>()

const weaponTypes = ref([...props.weaponTypes])

const form = useForm({
    serial_number: '',
    weapon_type_id: '',
    make: '',
    model: '',
    caliber: '',
    status: 'in_stock',
    purchase_date: '',
    notes: '',
})

const { clearDraft } = useFormDraft('weapons.create', form)

function onCatalogSelect(item: WeaponCatalogResult) {
    form.make = item.make
    form.model = item.model
    form.caliber = item.caliber

    if (item.weapon_type_name) {
        const match = weaponTypes.value.find(
            (type) => type.name.toLowerCase() === item.weapon_type_name?.toLowerCase(),
        )
        if (match) {
            form.weapon_type_id = String(match.id)
        }
    }
}

function onWeaponTypeCreated(type: { id: number; name: string }) {
    weaponTypes.value = [...weaponTypes.value, type].sort((a, b) => a.name.localeCompare(b.name, 'ar'))
    form.weapon_type_id = String(type.id)
}

const submit = () => {
    form.post(route('weapons.store'), {
        onSuccess: () => clearDraft(),
    })
}
</script>

<template>
    <Head title="إضافة سلاح" />

    <AppLayout
        title="إضافة سلاح"
        :breadcrumbs="formBreadcrumbs('الأسلحة', route('weapons.index'), 'إضافة سلاح')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تسجيل سلاح جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit">
                        <FieldGroup>
                            <Field>
                                <FieldLabel>بحث في دليل الأسلحة</FieldLabel>
                                <WeaponCatalogSearch @select="onCatalogSelect" />
                                <p class="text-muted-foreground mt-1 text-xs">
                                    اختر سلاحاً من القائمة لملء الصانع والموديل والعيار تلقائياً.
                                </p>
                            </Field>
                            <Field :data-invalid="!!form.errors.serial_number">
                                <FieldLabel for="serial_number">رقم السلاح *</FieldLabel>
                                <Input
                                    id="serial_number"
                                    v-model="form.serial_number"
                                    :aria-invalid="!!form.errors.serial_number"
                                    required
                                />
                                <p v-if="form.errors.serial_number" class="text-destructive text-sm">
                                    {{ form.errors.serial_number }}
                                </p>
                            </Field>
                            <Field :data-invalid="!!form.errors.weapon_type_id">
                                <div class="flex items-center justify-between gap-2">
                                    <FieldLabel>نوع السلاح *</FieldLabel>
                                    <AddWeaponTypeDialog @created="onWeaponTypeCreated" />
                                </div>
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
                                <p v-if="form.errors.weapon_type_id" class="text-destructive text-sm">
                                    {{ form.errors.weapon_type_id }}
                                </p>
                            </Field>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <Field>
                                    <FieldLabel for="make">الصانع</FieldLabel>
                                    <Input id="make" v-model="form.make" />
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
                                        <SelectValue placeholder="اختر الحالة" />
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
                                    <Link :href="route('weapons.index')"> إلغاء </Link>
                                </Button>
                            </div>
                        </FieldGroup>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
