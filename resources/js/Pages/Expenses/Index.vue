<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { defineAsyncComponent, ref, watch } from 'vue'
import { IconPencil, IconPlus, IconSearch, IconTrash } from '@tabler/icons-vue'

import InlineStats, { type InlineStat } from '@/Components/InlineStats.vue'
import PaginationLinks from '@/Components/PaginationLinks.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
import { formatCurrency } from '@/lib/currency'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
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

const ChartAreaExpenses = defineAsyncComponent(
    () => import('@/Components/ChartAreaExpenses.vue'),
)
const ChartPieExpenses = defineAsyncComponent(
    () => import('@/Components/ChartPieExpenses.vue'),
)

const props = defineProps<{
    expenses: {
        data: Array<{
            id: number
            title: string
            amount: number
            expense_date: string
            category: string
            category_label: string
            payment_method: string | null
            payment_method_label: string | null
            created_by_name: string | null
        }>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        search: string
        category: string
        date_from: string
        date_to: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
    categories: Record<string, string>
    summary?: InlineStat[]
    chartData?: {
        expensesTrend: Array<{ date: string; expenses: number }>
        expensesByCategory: Array<{ category: string; label: string; total: number }>
    }
}>()

const page = usePage()
const search = ref(props.filters.search ?? '')
const category = ref(props.filters.category || 'all')
const dateFrom = ref(props.filters.date_from ?? '')
const dateTo = ref(props.filters.date_to ?? '')
const sort = ref(props.filters.sort ?? 'expense_date')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'desc')

watch([search, category, dateFrom, dateTo], () => {
    applyFilters()
})

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('expenses.index'),
        {
            search: search.value || undefined,
            category: category.value === 'all' ? undefined : category.value,
            date_from: dateFrom.value || undefined,
            date_to: dateTo.value || undefined,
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

function destroyExpense(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا المنصرف؟')) {
        router.delete(route('expenses.destroy', id))
    }
}
</script>

<template>
    <Head title="المنصرفات" />

    <AppLayout
        title="المنصرفات"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'المنصرفات' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <InlineStats v-if="summary?.length" :stats="summary" />

            <div class="grid gap-4 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <ChartAreaExpenses
                        :data="chartData?.expensesTrend ?? []"
                        title="اتجاه المنصرفات"
                        description="إجمالي المنصرفات خلال آخر 6 أشهر"
                        :show-range-select="false"
                    />
                </div>
                <ChartPieExpenses :data="chartData?.expensesByCategory ?? []" />
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث بالعنوان أو الملاحظات..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('expenses.create')">
                        <IconPlus data-icon="inline-start" />
                        إضافة منصرف
                    </Link>
                </Button>
            </div>

            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">التصنيف</label>
                    <Select v-model="category">
                        <SelectTrigger class="w-44">
                            <SelectValue placeholder="الكل" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">الكل</SelectItem>
                            <SelectItem
                                v-for="(label, value) in categories"
                                :key="value"
                                :value="value"
                            >
                                {{ label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">من تاريخ</label>
                    <Input v-model="dateFrom" type="date" />
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">إلى تاريخ</label>
                    <Input v-model="dateTo" type="date" />
                </div>
            </div>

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
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="expenses.data.length === 0">
                            <TableCell colspan="7" class="text-muted-foreground h-24 text-center">
                                لا توجد منصرفات
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="expense in expenses.data" :key="expense.id">
                            <TableCell>{{ expense.expense_date }}</TableCell>
                            <TableCell class="font-medium">{{ expense.title }}</TableCell>
                            <TableCell>{{ expense.category_label }}</TableCell>
                            <TableCell>{{ expense.payment_method_label ?? '—' }}</TableCell>
                            <TableCell>{{ formatCurrency(expense.amount) }}</TableCell>
                            <TableCell>{{ expense.created_by_name ?? '—' }}</TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('expenses.edit', expense.id)">
                                            <IconPencil data-icon="inline-start" />
                                            تعديل
                                        </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyExpense(expense.id)"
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

            <PaginationLinks :links="expenses.links" />
        </div>
    </AppLayout>
</template>
