<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { reactive, ref } from 'vue'

import ExportButtons from '@/Components/ExportButtons.vue'
import PaginationLinks from '@/Components/PaginationLinks.vue'
import ReportFilters from '@/Components/ReportFilters.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
import { formatCurrency } from '@/lib/currency'
import { Button } from '@/Components/ui/button'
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
    rows: {
        data: Array<Record<string, string | number>>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    summary: { count: number; revenue: string }
    customers: Array<{ id: number; name: string }>
    filters: Record<string, string | undefined>
}>()

const sort = ref(props.filters.sort ?? 'invoice_date')
const direction = ref<'asc' | 'desc'>((props.filters.direction as 'asc' | 'desc') ?? 'desc')

const localFilters = reactive({
    search: props.filters.search ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
    customer_id: props.filters.customer_id ?? '',
    status: props.filters.status ?? '',
})

function applyFilters(filters: Record<string, string | undefined>) {
    router.get(
        route('reports.sales.index'),
        {
            ...filters,
            sort: sort.value,
            direction: direction.value,
        },
        { preserveState: true },
    )
}

function onSort(column: string, nextDirection: 'asc' | 'desc') {
    sort.value = column
    direction.value = nextDirection
    applyFilters({ ...localFilters })
}
</script>

<template>
    <Head title="تقرير المبيعات" />

    <AppLayout title="تقرير المبيعات">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="flex items-center justify-between">
                <Button variant="outline" as-child>
                    <Link :href="route('reports.index')"> العودة </Link>
                </Button>
                <ExportButtons
                    :base-url="route('reports.sales.index')"
                    :query="{ ...localFilters, sort, direction }"
                />
            </div>

            <ReportFilters
                v-model="localFilters"
                :filters="filters"
                :customers="customers"
                show-search
                show-customer
                show-date-range
                @apply="applyFilters"
            />

            <p class="text-sm">
                عدد الفواتير: <strong>{{ summary.count }}</strong> — الإيرادات:
                <strong>{{ formatCurrency(summary.revenue) }}</strong>
            </p>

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
                            <SortableTableHead
                                column="invoice_date"
                                label="التاريخ"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="recipient_name"
                                label="العميل"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>الأسلحة</TableHead>
                            <SortableTableHead
                                column="total"
                                label="الإجمالي"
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
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="rows.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد بيانات للفترة المحددة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="(row, i) in rows.data" :key="i">
                            <TableCell>{{ row.invoice_number }}</TableCell>
                            <TableCell>{{ row.invoice_date }}</TableCell>
                            <TableCell>{{ row.recipient_name }}</TableCell>
                            <TableCell>{{ row.lines_count }}</TableCell>
                            <TableCell>{{ row.total }}</TableCell>
                            <TableCell>{{ row.status }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="rows.links" />
        </div>
    </AppLayout>
</template>
