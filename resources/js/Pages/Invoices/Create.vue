<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import InvoiceForm from '@/Components/InvoiceForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { useFormDraft } from '@/composables/useFormDraft'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    types: Record<string, string>
    customers: Array<{ id: number; name: string }>
    traders: Array<{ id: number; name: string }>
    pdfTemplates?: Record<string, string>
    paymentMethods?: Record<string, string>
}>()

const form = useForm({
    invoice_type: 'sale',
    invoice_date: new Date().toISOString().slice(0, 10),
    customer_id: '',
    trader_id: '',
    tax: 0,
    notes: '',
    pdf_template: 'standard',
    payment_method: '',
    lines: [] as Array<{
        weapon_id: string
        description: string
        unit_price: number
        quantity: number
    }>,
})

const { clearDraft } = useFormDraft('invoices.create', form)

const submit = () => {
    form.post(route('invoices.store'), {
        onSuccess: () => clearDraft(),
    })
}
</script>

<template>
    <Head title="فاتورة جديدة" />

    <AppLayout
        title="فاتورة جديدة"
        :breadcrumbs="formBreadcrumbs('الفواتير', route('invoices.index'), 'فاتورة جديدة')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-4xl">
                <CardHeader>
                    <CardTitle>إنشاء فاتورة</CardTitle>
                </CardHeader>
                <CardContent>
                    <InvoiceForm
                        :form="form"
                        :types="types"
                        :customers="customers"
                        :traders="traders"
                        :pdf-templates="pdfTemplates"
                        :payment-methods="paymentMethods"
                        :cancel-route="route('invoices.index')"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
