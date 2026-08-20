<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import ExpenseForm from '@/Components/ExpenseForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    categories: Record<string, string>
    paymentMethods: Record<string, string>
}>()

const today = new Date().toISOString().slice(0, 10)

const form = useForm({
    title: '',
    amount: '',
    expense_date: today,
    category: 'other',
    payment_method: 'cash',
    notes: '',
})

function submit() {
    const paymentMethod = form.payment_method === 'none' ? null : form.payment_method

    form
        .transform((data) => ({
            ...data,
            payment_method: paymentMethod,
        }))
        .post(route('expenses.store'))
}
</script>

<template>
    <Head title="إضافة منصرف" />

    <AppLayout
        title="إضافة منصرف"
        :breadcrumbs="formBreadcrumbs('المنصرفات', route('expenses.index'), 'إضافة منصرف')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تسجيل منصرف جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <ExpenseForm
                        :form="form"
                        :categories="props.categories"
                        :payment-methods="props.paymentMethods"
                        :cancel-route="route('expenses.index')"
                        submit-label="إضافة المنصرف"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
