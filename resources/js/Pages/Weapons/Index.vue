<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconPlus, IconSearch, IconTrash } from '@tabler/icons-vue'

import SortableTableHead from '@/Components/SortableTableHead.vue'
import StatusBadge from '@/Components/StatusBadge.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table'
import AppLayout from '@/Layouts/AppLayout.vue'

interface WeaponRow {
    id: number
    serial_number: string
    weapon_type: string | null
    make: string | null
    model: string | null
    caliber: string | null
    status: string
    status_label: string
    purchase_date: string | null
}

const props = defineProps<{
    weapons: {
        data: WeaponRow[]
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        search: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
}>()

const page = usePage()
const search = ref(props.filters.search ?? '')
const sort = ref(props.filters.sort ?? 'created_at')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'desc')

watch(search, () => applyFilters())

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('weapons.index'),
        {
            search: search.value || undefined,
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

function destroyWeapon(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا السلاح؟')) {
        router.delete(route('weapons.destroy', id))
    }
}

const statusVariants: Record<string, 'success' | 'warning' | 'error' | 'info' | 'neutral'> = {
    in_stock: 'success',
    sold: 'info',
    transferred: 'warning',
    maintenance: 'warning',
    reserved: 'neutral',
}
</script>

<template>
    <Head title="الأسلحة" />

    <AppLayout
        title="الأسلحة"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'الأسلحة' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث برقم السلاح أو الصانع..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('weapons.create')">
                        <IconPlus data-icon="inline-start" />
                        إضافة سلاح
                    </Link>
                </Button>
            </div>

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
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="weapons.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد أسلحة مسجلة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="weapon in weapons.data" :key="weapon.id">
                            <TableCell class="font-medium">
                                <Link :href="route('weapons.show', weapon.id)" class="hover:underline">
                                    {{ weapon.serial_number }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ weapon.weapon_type ?? '—' }}</TableCell>
                            <TableCell>{{ weapon.make ?? '—' }}</TableCell>
                            <TableCell>{{ weapon.model ?? '—' }}</TableCell>
                            <TableCell>
                                <StatusBadge
                                    :variant="statusVariants[weapon.status] ?? 'neutral'"
                                    :label="weapon.status_label"
                                />
                            </TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('weapons.edit', weapon.id)"> تعديل </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyWeapon(weapon.id)"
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

            <div v-if="weapons.links.length > 3" class="flex flex-wrap gap-2">
                <Button
                    v-for="link in weapons.links"
                    :key="link.label"
                    variant="outline"
                    size="sm"
                    :disabled="!link.url || link.active"
                    as-child
                >
                    <Link v-if="link.url" :href="link.url" v-html="link.label" />
                    <span v-else v-html="link.label" />
                </Button>
            </div>
        </div>
    </AppLayout>
</template>
