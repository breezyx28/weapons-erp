<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconPlus, IconSearch, IconTrash } from '@tabler/icons-vue'

import CertificateStatusBadge from '@/Components/CertificateStatusBadge.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Tabs, TabsList, TabsTrigger } from '@/Components/ui/tabs'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table'
import AppLayout from '@/Layouts/AppLayout.vue'

interface CertRow {
    id: number
    certificate_number: string
    weapon_serial: string | null
    status: string
    status_label: string
    issued_at: string
    expires_at: string
}

const props = defineProps<{
    certificates: {
        data: CertRow[]
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        search: string
        status: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
    statuses: Record<string, string>
}>()

const page = usePage()
const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status || 'all')
const sort = ref(props.filters.sort ?? 'created_at')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'desc')

watch(search, () => applyFilters())
watch(status, (value) => applyFilters({ status: value === 'all' ? undefined : value }))

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('certificates.index'),
        {
            search: search.value || undefined,
            status: status.value === 'all' ? undefined : status.value,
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

function destroyCert(id: number) {
    if (confirm('هل أنت متأكد من حذف هذا التصديق؟')) {
        router.delete(route('certificates.destroy', id))
    }
}
</script>

<template>
    <Head title="التصاديق" />

    <AppLayout
        title="التصاديق"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'التصاديق' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input v-model="search" placeholder="بحث برقم التصديق أو السلاح..." class="ps-9" />
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" as-child>
                        <Link :href="route('certificates.expiring')"> تنتهي قريباً </Link>
                    </Button>
                    <Button as-child>
                        <Link :href="route('certificates.create')">
                            <IconPlus data-icon="inline-start" />
                            إضافة تصديق
                        </Link>
                    </Button>
                </div>
            </div>

            <Tabs v-model="status">
                <TabsList>
                    <TabsTrigger value="all">الكل</TabsTrigger>
                    <TabsTrigger value="active">نشط</TabsTrigger>
                    <TabsTrigger value="expiring_soon">ينتهي قريباً</TabsTrigger>
                    <TabsTrigger value="expired">منتهي</TabsTrigger>
                </TabsList>
            </Tabs>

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
                            <TableHead class="text-end">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="certificates.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد تصاديق مسجلة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="cert in certificates.data" :key="cert.id">
                            <TableCell class="font-medium">
                                <Link :href="route('certificates.show', cert.id)" class="hover:underline">
                                    {{ cert.certificate_number }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ cert.weapon_serial ?? '—' }}</TableCell>
                            <TableCell>{{ cert.issued_at }}</TableCell>
                            <TableCell>{{ cert.expires_at }}</TableCell>
                            <TableCell>
                                <CertificateStatusBadge :status="cert.status" :label="cert.status_label" />
                            </TableCell>
                            <TableCell class="text-end">
                                <div class="flex justify-end gap-2">
                                    <Button variant="outline" size="sm" as-child>
                                        <Link :href="route('certificates.edit', cert.id)"> تعديل </Link>
                                    </Button>
                                    <Button
                                        v-if="page.props.auth.is_admin"
                                        variant="destructive"
                                        size="sm"
                                        @click="destroyCert(cert.id)"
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

            <div v-if="certificates.links.length > 3" class="flex flex-wrap gap-2">
                <Button
                    v-for="link in certificates.links"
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
