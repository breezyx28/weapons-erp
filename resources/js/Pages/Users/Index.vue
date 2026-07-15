<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconPlus, IconSearch, IconTrash } from '@tabler/icons-vue'

import PaginationLinks from '@/Components/PaginationLinks.vue'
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

const props = defineProps<{
    users: {
        data: Array<{
            id: number
            name: string
            username: string
            email: string | null
            is_active: boolean
            role: string
        }>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        search: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
}>()

const search = ref(props.filters.search ?? '')
const sort = ref(props.filters.sort ?? 'name')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'asc')

watch(search, () => applyFilters())

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('users.index'),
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

function destroyUser(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
        router.delete(route('users.destroy', id))
    }
}
</script>

<template>
    <Head title="المستخدمون" />

    <AppLayout
        title="المستخدمون"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'المستخدمون' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث بالاسم أو اسم المستخدم..." class="ps-9" />
                </div>
                <Button as-child>
                    <Link :href="route('users.create')">
                        <IconPlus data-icon="inline-start" />
                        إضافة مستخدم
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
                                column="username"
                                label="اسم المستخدم"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="email"
                                label="البريد"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>الدور</TableHead>
                            <TableHead>الحالة</TableHead>
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="users.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا يوجد مستخدمون
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="user in users.data" :key="user.id">
                            <TableCell>{{ user.name }}</TableCell>
                            <TableCell>{{ user.username }}</TableCell>
                            <TableCell>{{ user.email ?? '—' }}</TableCell>
                            <TableCell>
                                <Badge variant="outline">
                                    {{ user.role === 'admin' ? 'مدير' : 'مستخدم' }}
                                </Badge>
                            </TableCell>
                            <TableCell>
                                <Badge :variant="user.is_active ? 'default' : 'secondary'">
                                    {{ user.is_active ? 'نشط' : 'معطل' }}
                                </Badge>
                            </TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('users.edit', user.id)"> تعديل </Link>
                                    </Button>
                                    <Button variant="destructive" size="sm" @click="destroyUser(user.id)">
                                        <IconTrash data-icon="inline-start" />
                                        حذف
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="users.links" />
        </div>
    </AppLayout>
</template>
