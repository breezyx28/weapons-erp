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
    summary: { count: number; total: string }
    categories: Record<string, string>
    filters: Record<string, string | undefined>
}>()

const sort = ref(props.filters.sort ?? 'expense_date')
const direction = ref<'asc' | 'desc'>((props.filters.direction as 'asc' | 'desc') ?? 'desc')

const localFilters = reactive({
    search: props.filters.search ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
    category: props.filters.category ?? 'all',
})

function applyFilters(filters: Record<string, string | undefined>) {
    const category = filters.category === 'all' ? undefined : filters.category

    router.get(
        route('reports.expenses.index'),
        {
            ...filters,
            category,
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
    <Head title="تقرير المنصرفات" />

    <AppLayout title="تقرير المنصرفات">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="flex items-center justify-between">
                <Button variant="outline" as-child>
                    <Link :href="route('reports.index')"> العودة </Link>
                </Button>
                <ExportButtons
                    :base-url="route('reports.expenses.index')"
                    :query="{
                        ...localFilters,
                        category: localFilters.category === 'all' ? undefined : localFilters.category,
                        sort,
                        direction,
                    }"
                />
            </div>

            <ReportFilters
                v-model="localFilters"
                :filters="filters"
                :categories="categories"
                show-search
                show-category
                show-date-range
                @apply="applyFilters"
            />

            <p class="text-sm">
                عدد السجلات: <strong>{{ summary.count }}</strong> — الإجمالي:
                <strong>{{ formatCurrency(summary.total) }}</strong>
            </p>

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="expense_date"
                                label="التاريخ"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="title"
                                label="العنوان"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="category"
                                label="التصنيف"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>طريقة الدفع</TableHead>
                            <SortableTableHead
                                column="amount"
                                label="المبلغ"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>أضافه</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="rows.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد بيانات للفترة المحددة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="(row, i) in rows.data" :key="i">
                            <TableCell>{{ row.expense_date }}</TableCell>
                            <TableCell>{{ row.title }}</TableCell>
                            <TableCell>{{ row.category }}</TableCell>
                            <TableCell>{{ row.payment_method }}</TableCell>
                            <TableCell>{{ row.amount }}</TableCell>
                            <TableCell>{{ row.created_by }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="rows.links" />
        </div>
    </AppLayout>
</template>
