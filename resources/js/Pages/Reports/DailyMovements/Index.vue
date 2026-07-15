<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { reactive, ref } from 'vue'

import ExportButtons from '@/Components/ExportButtons.vue'
import PaginationLinks from '@/Components/PaginationLinks.vue'
import ReportFilters from '@/Components/ReportFilters.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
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
        data: Array<Record<string, string | null>>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: Record<string, string | undefined>
}>()

const sort = ref(props.filters.sort ?? 'created_at')
const direction = ref<'asc' | 'desc'>((props.filters.direction as 'asc' | 'desc') ?? 'desc')

const localFilters = reactive({
    search: props.filters.search ?? '',
    date: props.filters.date ?? '',
    date_from: '',
    date_to: '',
})

function applyFilters(filters: Record<string, string | undefined>) {
    router.get(
        route('reports.daily-movements.index'),
        {
            date: filters.date,
            search: filters.search || undefined,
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
    <Head title="الحركة اليومية" />

    <AppLayout title="الحركة اليومية">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="flex items-center justify-between">
                <Button variant="outline" as-child>
                    <Link :href="route('reports.index')"> العودة </Link>
                </Button>
                <ExportButtons
                    :base-url="route('reports.daily-movements.index')"
                    :query="{ date: localFilters.date, search: localFilters.search, sort, direction }"
                />
            </div>

            <ReportFilters
                v-model="localFilters"
                :filters="filters"
                show-search
                show-date
                @apply="applyFilters"
            />

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="created_at"
                                label="الوقت"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>السلاح</TableHead>
                            <SortableTableHead
                                column="movement_type"
                                label="نوع الحركة"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="from_status"
                                label="من"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="to_status"
                                label="إلى"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>المستخدم</TableHead>
                            <TableHead>ملاحظات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="rows.data.length === 0">
                            <TableCell colspan="7" class="text-muted-foreground h-24 text-center">
                                لا توجد بيانات للفترة المحددة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="(row, i) in rows.data" :key="i">
                            <TableCell>{{ row.time }}</TableCell>
                            <TableCell>{{ row.weapon_serial ?? '—' }}</TableCell>
                            <TableCell>{{ row.movement_type }}</TableCell>
                            <TableCell>{{ row.from_status ?? '—' }}</TableCell>
                            <TableCell>{{ row.to_status ?? '—' }}</TableCell>
                            <TableCell>{{ row.performer ?? '—' }}</TableCell>
                            <TableCell>{{ row.notes ?? '—' }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="rows.links" />
        </div>
    </AppLayout>
</template>
