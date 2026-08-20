<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import type { InertiaForm } from '@inertiajs/vue3'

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

export interface ExpenseFormData {
    title: string
    amount: string | number
    expense_date: string
    category: string
    payment_method: string
    notes: string
}

defineProps<{
    form: InertiaForm<ExpenseFormData>
    categories: Record<string, string>
    paymentMethods: Record<string, string>
    cancelRoute: string
    submitLabel?: string
}>()

const emit = defineEmits<{
    submit: []
}>()
</script>

<template>
    <form @submit.prevent="emit('submit')">
        <FieldGroup>
            <Field :data-invalid="!!form.errors.title">
                <FieldLabel for="title">العنوان *</FieldLabel>
                <Input
                    id="title"
                    v-model="form.title"
                    :aria-invalid="!!form.errors.title"
                    required
                    placeholder="مثال: إيجار المحل لشهر يوليو"
                />
                <p v-if="form.errors.title" class="text-destructive text-sm">
                    {{ form.errors.title }}
                </p>
            </Field>

            <div class="grid gap-4 sm:grid-cols-2">
                <Field :data-invalid="!!form.errors.amount">
                    <FieldLabel for="amount">المبلغ (ج.س) *</FieldLabel>
                    <Input
                        id="amount"
                        v-model="form.amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        :aria-invalid="!!form.errors.amount"
                        required
                    />
                    <p v-if="form.errors.amount" class="text-destructive text-sm">
                        {{ form.errors.amount }}
                    </p>
                </Field>

                <Field :data-invalid="!!form.errors.expense_date">
                    <FieldLabel for="expense_date">التاريخ *</FieldLabel>
                    <Input
                        id="expense_date"
                        v-model="form.expense_date"
                        type="date"
                        :aria-invalid="!!form.errors.expense_date"
                        required
                    />
                    <p v-if="form.errors.expense_date" class="text-destructive text-sm">
                        {{ form.errors.expense_date }}
                    </p>
                </Field>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <Field :data-invalid="!!form.errors.category">
                    <FieldLabel for="category">التصنيف *</FieldLabel>
                    <Select v-model="form.category">
                        <SelectTrigger id="category" class="w-full">
                            <SelectValue placeholder="اختر التصنيف" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="(label, value) in categories"
                                :key="value"
                                :value="value"
                            >
                                {{ label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <p v-if="form.errors.category" class="text-destructive text-sm">
                        {{ form.errors.category }}
                    </p>
                </Field>

                <Field :data-invalid="!!form.errors.payment_method">
                    <FieldLabel for="payment_method">طريقة الدفع</FieldLabel>
                    <Select v-model="form.payment_method">
                        <SelectTrigger id="payment_method" class="w-full">
                            <SelectValue placeholder="اختياري" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="none">—</SelectItem>
                            <SelectItem
                                v-for="(label, value) in paymentMethods"
                                :key="value"
                                :value="value"
                            >
                                {{ label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <p v-if="form.errors.payment_method" class="text-destructive text-sm">
                        {{ form.errors.payment_method }}
                    </p>
                </Field>
            </div>

            <Field>
                <FieldLabel for="notes">ملاحظات</FieldLabel>
                <Textarea id="notes" v-model="form.notes" rows="3" />
                <p v-if="form.errors.notes" class="text-destructive text-sm">
                    {{ form.errors.notes }}
                </p>
            </Field>

            <div class="flex justify-end gap-2">
                <Button variant="outline" as-child>
                    <Link :href="cancelRoute">إلغاء</Link>
                </Button>
                <Button type="submit" :disabled="form.processing">
                    {{ submitLabel ?? 'حفظ' }}
                </Button>
            </div>
        </FieldGroup>
    </form>
</template>
