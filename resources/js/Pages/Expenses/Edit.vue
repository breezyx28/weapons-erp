<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import ExpenseForm from '@/Components/ExpenseForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    expense: {
        id: number
        title: string
        amount: number
        expense_date: string
        category: string
        payment_method: string | null
        notes: string | null
    }
    categories: Record<string, string>
    paymentMethods: Record<string, string>
}>()

const form = useForm({
    title: props.expense.title,
    amount: props.expense.amount,
    expense_date: props.expense.expense_date,
    category: props.expense.category,
    payment_method: props.expense.payment_method ?? 'none',
    notes: props.expense.notes ?? '',
})

function submit() {
    const paymentMethod = form.payment_method === 'none' ? null : form.payment_method

    form
        .transform((data) => ({
            ...data,
            payment_method: paymentMethod,
        }))
        .put(route('expenses.update', props.expense.id))
}
</script>

<template>
    <Head title="تعديل منصرف" />

    <AppLayout
        title="تعديل منصرف"
        :breadcrumbs="formBreadcrumbs('المنصرفات', route('expenses.index'), 'تعديل منصرف')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل المنصرف</CardTitle>
                </CardHeader>
                <CardContent>
                    <ExpenseForm
                        :form="form"
                        :categories="props.categories"
                        :payment-methods="props.paymentMethods"
                        :cancel-route="route('expenses.index')"
                        submit-label="حفظ التعديلات"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
