<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

import InvoiceStatusBadge from '@/Components/InvoiceStatusBadge.vue'
import InvoiceTotals from '@/Components/InvoiceTotals.vue'
import { formatCurrency } from '@/lib/currency'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    invoice: {
        id: number
        invoice_number: string
        invoice_type: string
        type_label: string
        invoice_date: string
        recipient_name: string
        recipient_phone: string | null
        recipient_national_id: string | null
        recipient_address: string | null
        status: string
        status_label: string
        subtotal: number
        tax: number
        total_raw: number
        notes: string | null
        archived_at: string | null
        creator: string | null
        payment_method?: string | null
        payment_method_label?: string | null
        pdf_template?: string | null
        lines: Array<{
            weapon_serial: string | null
            description: string | null
            unit_price: number
            quantity: number
            line_total: number
        }>
    }
    pdfTemplates?: Record<string, string>
}>()

const page = usePage()

const pdfTemplates = computed(
    () =>
        props.pdfTemplates ?? {
            standard: 'قياسي',
            detailed: 'تفصيلي',
            compact: 'مختصر',
        },
)

const selectedTemplate = ref(props.invoice.pdf_template ?? 'standard')

const printUrl = computed(() => {
    const url = route('invoices.print', props.invoice.id)
    return `${url}?template=${selectedTemplate.value}`
})

function confirmInvoice(id: number) {
    if (confirm('هل أنت متأكد من تأكيد هذه الفاتورة؟ سيتم تحديث حالة الأسلحة.')) {
        router.post(route('invoices.confirm', id))
    }
}

function archiveInvoice(id: number) {
    if (confirm('هل أنت متأكد من أرشفة هذه الفاتورة؟')) {
        router.post(route('invoices.archive', id))
    }
}

function deleteInvoice(id: number) {
    if (confirm('هل أنت متأكد من حذف هذه الفاتورة؟')) {
        router.delete(route('invoices.destroy', id))
    }
}
</script>

<template>
    <Head :title="invoice.invoice_number" />

    <AppLayout
        :title="invoice.invoice_number"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'الفواتير', href: route('invoices.index') },
            { label: invoice.invoice_number },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-wrap gap-2">
                <Button v-if="invoice.status === 'draft'" as-child>
                    <Link :href="route('invoices.edit', invoice.id)"> تعديل </Link>
                </Button>
                <Button
                    v-if="invoice.status === 'draft'"
                    @click="confirmInvoice(invoice.id)"
                >
                    تأكيد
                </Button>
                <Button
                    v-if="page.props.auth.is_admin && invoice.status === 'confirmed'"
                    variant="secondary"
                    @click="archiveInvoice(invoice.id)"
                >
                    أرشفة
                </Button>
                <Button
                    v-if="['confirmed', 'archived'].includes(invoice.status)"
                    variant="outline"
                    as-child
                >
                    <a :href="printUrl" target="_blank"> طباعة PDF </a>
                </Button>
                <Select
                    v-if="['confirmed', 'archived'].includes(invoice.status)"
                    v-model="selectedTemplate"
                >
                    <SelectTrigger class="w-[160px]">
                        <SelectValue placeholder="قالب الطباعة" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="(label, value) in pdfTemplates" :key="value" :value="value">
                            {{ label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Button
                    v-if="page.props.auth.is_admin && invoice.status === 'draft'"
                    variant="destructive"
                    @click="deleteInvoice(invoice.id)"
                >
                    حذف
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="route('invoices.index')"> العودة </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle class="flex flex-wrap items-center gap-2">
                        {{ invoice.invoice_number }}
                        <InvoiceStatusBadge :status="invoice.status" :label="invoice.status_label" />
                        <span class="text-muted-foreground text-sm">{{ invoice.type_label }}</span>
                    </CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-muted-foreground text-sm">التاريخ</p>
                        <p>{{ invoice.invoice_date }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">المستلم</p>
                        <p>{{ invoice.recipient_name }}</p>
                    </div>
                    <div v-if="invoice.recipient_phone">
                        <p class="text-muted-foreground text-sm">الهاتف</p>
                        <p>{{ invoice.recipient_phone }}</p>
                    </div>
                    <div v-if="invoice.recipient_national_id">
                        <p class="text-muted-foreground text-sm">الرقم الوطني</p>
                        <p>{{ invoice.recipient_national_id }}</p>
                    </div>
                    <div v-if="invoice.recipient_address" class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">العنوان</p>
                        <p>{{ invoice.recipient_address }}</p>
                    </div>
                    <div v-if="invoice.payment_method || invoice.payment_method_label">
                        <p class="text-muted-foreground text-sm">طريقة الدفع</p>
                        <p>{{ invoice.payment_method_label ?? invoice.payment_method }}</p>
                    </div>
                    <div v-if="invoice.creator">
                        <p class="text-muted-foreground text-sm">أنشئ بواسطة</p>
                        <p>{{ invoice.creator }}</p>
                    </div>
                    <div v-if="invoice.archived_at">
                        <p class="text-muted-foreground text-sm">تاريخ الأرشفة</p>
                        <p>{{ invoice.archived_at }}</p>
                    </div>
                    <div v-if="invoice.notes" class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">ملاحظات</p>
                        <p class="whitespace-pre-wrap">{{ invoice.notes }}</p>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>البنود</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>رقم السلاح</TableHead>
                                <TableHead>الوصف</TableHead>
                                <TableHead>الكمية</TableHead>
                                <TableHead>السعر</TableHead>
                                <TableHead>الإجمالي</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="(line, i) in invoice.lines" :key="i">
                                <TableCell>{{ line.weapon_serial ?? '—' }}</TableCell>
                                <TableCell>{{ line.description ?? '—' }}</TableCell>
                                <TableCell>{{ line.quantity }}</TableCell>
                                <TableCell>{{ formatCurrency(line.unit_price) }}</TableCell>
                                <TableCell>{{ formatCurrency(line.line_total) }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                    <div class="mt-4 max-w-sm ms-auto">
                        <InvoiceTotals
                            :subtotal="invoice.subtotal"
                            :tax="invoice.tax"
                            :total="invoice.total_raw"
                        />
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
