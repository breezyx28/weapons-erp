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
    weaponTypes: Array<{ id: number; name: string }>
    statuses: Record<string, string>
    filters: Record<string, string | undefined>
}>()

const sort = ref(props.filters.sort ?? 'serial_number')
const direction = ref<'asc' | 'desc'>((props.filters.direction as 'asc' | 'desc') ?? 'asc')

const localFilters = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    weapon_type_id: props.filters.weapon_type_id ?? '',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
})

function applyFilters(filters: Record<string, string | undefined>) {
    router.get(
        route('reports.weapons.index'),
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
    <Head title="تقرير الأسلحة" />

    <AppLayout title="تقرير الأسلحة">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="flex items-center justify-between">
                <Button variant="outline" as-child>
                    <Link :href="route('reports.index')"> العودة </Link>
                </Button>
                <ExportButtons
                    :base-url="route('reports.weapons.index')"
                    :query="{ ...localFilters, sort, direction }"
                />
            </div>

            <ReportFilters
                v-model="localFilters"
                :filters="filters"
                :statuses="statuses"
                :weapon-types="weaponTypes"
                show-search
                show-status
                show-weapon-type
                show-date-range
                @apply="applyFilters"
            />

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="serial_number"
                                label="رقم السلاح"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>النوع</TableHead>
                            <SortableTableHead
                                column="make"
                                label="الصانع"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="model"
                                label="الموديل"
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
                                column="created_at"
                                label="التاريخ"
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
                            <TableCell>{{ row.serial_number }}</TableCell>
                            <TableCell>{{ row.weapon_type ?? '—' }}</TableCell>
                            <TableCell>{{ row.make ?? '—' }}</TableCell>
                            <TableCell>{{ row.model ?? '—' }}</TableCell>
                            <TableCell>{{ row.status }}</TableCell>
                            <TableCell>{{ row.created_at }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="rows.links" />
        </div>
    </AppLayout>
</template>
