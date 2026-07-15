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

interface CustomerRow {
    id: number
    name: string
    phone: string | null
    city: string | null
    national_id: string | null
    is_active: boolean
}

const props = defineProps<{
    customers: {
        data: CustomerRow[]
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
        route('customers.index'),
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

function destroyCustomer(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا العميل؟')) {
        router.delete(route('customers.destroy', id))
    }
}
</script>

<template>
    <Head title="العملاء" />

    <AppLayout
        title="العملاء"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'العملاء' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث بالاسم أو الهاتف..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('customers.create')">
                        <IconPlus data-icon="inline-start" />
                        إضافة عميل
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
                        <TableRow v-if="customers.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا يوجد عملاء مسجلون
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="customer in customers.data" :key="customer.id">
                            <TableCell class="font-medium">
                                <Link :href="route('customers.show', customer.id)" class="hover:underline">
                                    {{ customer.name }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ customer.phone ?? '—' }}</TableCell>
                            <TableCell>{{ customer.city ?? '—' }}</TableCell>
                            <TableCell>{{ customer.national_id ?? '—' }}</TableCell>
                            <TableCell>
                                <Badge :variant="customer.is_active ? 'outline' : 'secondary'">
                                    {{ customer.is_active ? 'نشط' : 'غير نشط' }}
                                </Badge>
                            </TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('customers.edit', customer.id)"> تعديل </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyCustomer(customer.id)"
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

            <div v-if="customers.links.length > 3" class="flex flex-wrap gap-2">
                <Button
                    v-for="link in customers.links"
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
