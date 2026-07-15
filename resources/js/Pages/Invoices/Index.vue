<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconPlus, IconSearch, IconTrash, IconEye } from '@tabler/icons-vue'

import InlineStats, { type InlineStat } from '@/Components/InlineStats.vue'
import InvoiceStatusBadge from '@/Components/InvoiceStatusBadge.vue'
import PaginationLinks from '@/Components/PaginationLinks.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
import { formatCurrency } from '@/lib/currency'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Tabs, TabsList, TabsTrigger } from '@/Components/ui/tabs'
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
    invoices: {
        data: Array<{
            id: number
            invoice_number: string
            invoice_type: string
            type_label: string
            invoice_date: string
            recipient_name: string
            status: string
            status_label: string
            total: string
        }>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        search: string
        type: string
        status: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
    types: Record<string, string>
    statuses: Record<string, string>
    summary?: InlineStat[]
}>()

const page = usePage()
const search = ref(props.filters.search ?? '')
const type = ref(props.filters.type || 'all')
const status = ref(props.filters.status || 'all')
const sort = ref(props.filters.sort ?? 'created_at')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'desc')

watch([search, type, status], () => {
    applyFilters()
})

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('invoices.index'),
        {
            search: search.value || undefined,
            type: type.value === 'all' ? undefined : type.value,
            status: status.value === 'all' ? undefined : status.value,
            sort: sort.value,
            direction: direction.value,
            ...overrides,
        },
        { preserveState: true, replace: true },
    )
}

function onSort(column: string, nextDirection: 'asc' | 'desc') {
    sort.value = column
    direction.value = nextDirection
    applyFilters({ sort: column, direction: nextDirection })
}

function destroyInvoice(id: number) {
    if (confirm('هل أنت متأكد من حذف هذه الفاتورة؟')) {
        router.delete(route('invoices.destroy', id))
    }
}
</script>

<template>
    <Head title="الفواتير" />

    <AppLayout
        title="الفواتير"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'الفواتير' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <InlineStats v-if="summary?.length" :stats="summary" />

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث برقم الفاتورة..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('invoices.create')">
                        <IconPlus data-icon="inline-start" />
                        فاتورة جديدة
                    </Link>
                </Button>
            </div>

            <Tabs v-model="type">
                <TabsList>
                    <TabsTrigger value="all">الكل</TabsTrigger>
                    <TabsTrigger value="sale">بيع</TabsTrigger>
                    <TabsTrigger value="receiving">استلام</TabsTrigger>
                </TabsList>
            </Tabs>

            <Tabs v-model="status">
                <TabsList>
                    <TabsTrigger value="all">كل الحالات</TabsTrigger>
                    <TabsTrigger value="draft">مسودة</TabsTrigger>
                    <TabsTrigger value="confirmed">مؤكدة</TabsTrigger>
                    <TabsTrigger value="archived">مؤرشفة</TabsTrigger>
                </TabsList>
            </Tabs>

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="invoice_number"
                                label="رقم الفاتورة"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>النوع</TableHead>
                            <SortableTableHead
                                column="invoice_date"
                                label="التاريخ"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="recipient_name"
                                label="المستلم"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="status"
                                label="الحالة"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="total"
                                label="الإجمالي"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="invoices.data.length === 0">
                            <TableCell colspan="7" class="text-muted-foreground h-24 text-center">
                                لا توجد فواتير
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="invoice in invoices.data" :key="invoice.id">
                            <TableCell class="font-medium">
                                <Link :href="route('invoices.show', invoice.id)" class="hover:underline">
                                    {{ invoice.invoice_number }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ invoice.type_label }}</TableCell>
                            <TableCell>{{ invoice.invoice_date }}</TableCell>
                            <TableCell>{{ invoice.recipient_name }}</TableCell>
                            <TableCell>
                                <InvoiceStatusBadge :status="invoice.status" :label="invoice.status_label" />
                            </TableCell>
                            <TableCell>{{ formatCurrency(invoice.total) }}</TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('invoices.show', invoice.id)">
                                            <IconEye data-icon="inline-start" />
                                            عرض
                                        </Link>
                                    </Button>
                                    <Button v-if="invoice.status === 'draft'" variant="outline" size="sm" as-child>
                                        <Link :href="route('invoices.edit', invoice.id)"> تعديل </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin && invoice.status === 'draft'"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyInvoice(invoice.id)"
                                    >
                                        <IconTrash data-icon="inline-start" />
                                        حذف
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="invoices.links" />
        </div>
    </AppLayout>
</template>
