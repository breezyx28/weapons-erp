<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import InvoiceForm from '@/Components/InvoiceForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    invoice: {
        id: number
        invoice_type: string
        invoice_date: string
        customer_id: number | null
        trader_id: number | null
        recipient_name?: string | null
        tax: number
        notes: string | null
        pdf_template?: string | null
        payment_method?: string | null
        lines: Array<{
            weapon_id: number
            weapon_serial: string | null
            description: string | null
            unit_price: number
            quantity: number
        }>
    }
    types: Record<string, string>
    pdfTemplates?: Record<string, string>
    paymentMethods?: Record<string, string>
}>()

const form = useForm({
    invoice_type: props.invoice.invoice_type,
    invoice_date: props.invoice.invoice_date,
    customer_id: props.invoice.customer_id ? String(props.invoice.customer_id) : '',
    trader_id: props.invoice.trader_id ? String(props.invoice.trader_id) : '',
    tax: props.invoice.tax,
    notes: props.invoice.notes ?? '',
    pdf_template: props.invoice.pdf_template ?? 'standard',
    payment_method: props.invoice.payment_method ?? '',
    lines: props.invoice.lines.map((line) => ({
        weapon_id: String(line.weapon_id),
        weapon_serial: line.weapon_serial ?? undefined,
        description: line.description ?? '',
        unit_price: line.unit_price,
        quantity: line.quantity,
    })),
})

const initialCustomerLabel =
    props.invoice.invoice_type === 'sale' ? (props.invoice.recipient_name ?? '') : ''
const initialTraderLabel =
    props.invoice.invoice_type === 'receiving' ? (props.invoice.recipient_name ?? '') : ''

const submit = () => {
    form.put(route('invoices.update', props.invoice.id))
}
</script>

<template>
    <Head title="تعديل فاتورة" />

    <AppLayout
        title="تعديل فاتورة"
        :breadcrumbs="formBreadcrumbs('الفواتير', route('invoices.index'), 'تعديل فاتورة')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-4xl">
                <CardHeader>
                    <CardTitle>تعديل الفاتورة</CardTitle>
                </CardHeader>
                <CardContent>
                    <InvoiceForm
                        :form="form"
                        :types="types"
                        :initial-customer-label="initialCustomerLabel"
                        :initial-trader-label="initialTraderLabel"
                        :pdf-templates="pdfTemplates"
                        :payment-methods="paymentMethods"
                        :cancel-route="route('invoices.show', invoice.id)"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
