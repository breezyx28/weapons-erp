<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import type { InertiaForm } from '@inertiajs/vue3'

import CertificateStatusBadge from '@/Components/CertificateStatusBadge.vue'
import WeaponSelector from '@/Components/WeaponSelector.vue'
import { Button } from '@/Components/ui/button'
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

export interface CertificateFormData {
    weapon_id: string
    certificate_number: string
    issued_at: string
    expires_at: string
    status: string
    issuing_authority: string
    notes: string
    document: File | null
}

defineProps<{
    form: InertiaForm<CertificateFormData>
    statuses: Record<string, string>
    cancelRoute: string
    weaponSerial?: string
}>()

const emit = defineEmits<{
    submit: []
}>()
</script>

<template>
    <form @submit.prevent="emit('submit')" enctype="multipart/form-data">
        <FieldGroup>
            <Field :data-invalid="!!form.errors.weapon_id">
                <FieldLabel>السلاح *</FieldLabel>
                <WeaponSelector
                    v-model="form.weapon_id"
                    :initial-label="weaponSerial"
                />
                <p v-if="form.errors.weapon_id" class="text-destructive text-sm">
                    {{ form.errors.weapon_id }}
                </p>
            </Field>
            <Field :data-invalid="!!form.errors.certificate_number">
                <FieldLabel for="certificate_number">رقم التصديق *</FieldLabel>
                <Input
                    id="certificate_number"
                    v-model="form.certificate_number"
                    required
                />
                <p v-if="form.errors.certificate_number" class="text-destructive text-sm">
                    {{ form.errors.certificate_number }}
                </p>
            </Field>
            <div class="grid gap-4 sm:grid-cols-2">
                <Field>
                    <FieldLabel for="issued_at">تاريخ البداية *</FieldLabel>
                    <Input id="issued_at" v-model="form.issued_at" type="date" required />
                    <p v-if="form.errors.issued_at" class="text-destructive text-sm">
                        {{ form.errors.issued_at }}
                    </p>
                </Field>
                <Field>
                    <FieldLabel for="expires_at">تاريخ الانتهاء *</FieldLabel>
                    <Input id="expires_at" v-model="form.expires_at" type="date" required />
                    <p v-if="form.errors.expires_at" class="text-destructive text-sm">
                        {{ form.errors.expires_at }}
                    </p>
                </Field>
            </div>
            <Field>
                <FieldLabel>الحالة</FieldLabel>
                <Select v-model="form.status">
                    <SelectTrigger>
                        <SelectValue placeholder="اختر الحالة" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="(label, value) in statuses" :key="value" :value="value">
                            {{ label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </Field>
            <Field>
                <FieldLabel for="issuing_authority">الجهة المصدرة</FieldLabel>
                <Input id="issuing_authority" v-model="form.issuing_authority" />
            </Field>
            <Field>
                <FieldLabel for="document">المستند (PDF/صورة)</FieldLabel>
                <Input
                    id="document"
                    type="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    @change="form.document = ($event.target as HTMLInputElement).files?.[0] ?? null"
                />
                <p v-if="form.errors.document" class="text-destructive text-sm">
                    {{ form.errors.document }}
                </p>
            </Field>
            <Field>
                <FieldLabel for="notes">ملاحظات</FieldLabel>
                <Textarea id="notes" v-model="form.notes" rows="3" />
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
