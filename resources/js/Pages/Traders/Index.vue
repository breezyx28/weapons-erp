<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconPlus, IconSearch, IconTrash } from '@tabler/icons-vue'

import SortableTableHead from '@/Components/SortableTableHead.vue'
import { Badge } from '@/Components/ui/badge'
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

interface TraderRow {
    id: number
    name: string
    phone: string | null
    city: string | null
    national_id: string | null
    is_active: boolean
}

const props = defineProps<{
    traders: {
        data: TraderRow[]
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
const sort = ref(props.filters.sort ?? 'name')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'asc')

watch(search, () => applyFilters())

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('traders.index'),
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

function destroyTrader(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا التاجر؟')) {
        router.delete(route('traders.destroy', id))
    }
}
</script>

<template>
    <Head title="التجار" />

    <AppLayout
        title="التجار"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'التجار' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث بالاسم أو الهاتف..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('traders.create')">
                        <IconPlus data-icon="inline-start" />
                        إضافة تاجر
                    </Link>
                </Button>
            </div>

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="name"
                                label="الاسم"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="phone"
                                label="الهاتف"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="city"
                                label="المدينة"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>رقم الهوية</TableHead>
                            <TableHead>الحالة</TableHead>
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="traders.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا يوجد تجار مسجلون
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="trader in traders.data" :key="trader.id">
                            <TableCell class="font-medium">
                                <Link :href="route('traders.show', trader.id)" class="hover:underline">
                                    {{ trader.name }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ trader.phone ?? '—' }}</TableCell>
                            <TableCell>{{ trader.city ?? '—' }}</TableCell>
                            <TableCell>{{ trader.national_id ?? '—' }}</TableCell>
                            <TableCell>
                                <Badge :variant="trader.is_active ? 'outline' : 'secondary'">
                                    {{ trader.is_active ? 'نشط' : 'غير نشط' }}
                                </Badge>
                            </TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('traders.edit', trader.id)"> تعديل </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyTrader(trader.id)"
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

            <div v-if="traders.links.length > 3" class="flex flex-wrap gap-2">
                <Button
                    v-for="link in traders.links"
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
