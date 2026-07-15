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
    statuses: Record<string, string>
    filters: Record<string, string | undefined>
}>()

const sort = ref(props.filters.sort ?? 'expires_at')
const direction = ref<'asc' | 'desc'>((props.filters.direction as 'asc' | 'desc') ?? 'asc')

const localFilters = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
})

function applyFilters(filters: Record<string, string | undefined>) {
    router.get(
        route('reports.certificates.index'),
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
    <Head title="تقرير التصاديق" />

    <AppLayout title="تقرير التصاديق">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="flex items-center justify-between">
                <Button variant="outline" as-child>
                    <Link :href="route('reports.index')"> العودة </Link>
                </Button>
                <ExportButtons
                    :base-url="route('reports.certificates.index')"
                    :query="{ ...localFilters, sort, direction }"
                />
            </div>

            <ReportFilters
                v-model="localFilters"
                :filters="filters"
                :statuses="statuses"
                show-search
                show-status
                show-date-range
                @apply="applyFilters"
            />

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="certificate_number"
                                label="رقم التصديق"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>السلاح</TableHead>
                            <SortableTableHead
                                column="issued_at"
                                label="البداية"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="expires_at"
                                label="الانتهاء"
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
                            <TableCell colspan="5" class="text-muted-foreground h-24 text-center">
                                لا توجد بيانات للفترة المحددة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="(row, i) in rows.data" :key="i">
                            <TableCell>{{ row.certificate_number }}</TableCell>
                            <TableCell>{{ row.weapon_serial ?? '—' }}</TableCell>
                            <TableCell>{{ row.issued_at }}</TableCell>
                            <TableCell>{{ row.expires_at }}</TableCell>
                            <TableCell>{{ row.status }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="rows.links" />
        </div>
    </AppLayout>
</template>
