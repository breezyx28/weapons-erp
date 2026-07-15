<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import { IconSearch } from '@tabler/icons-vue'

import CertificateStatusBadge from '@/Components/CertificateStatusBadge.vue'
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
    certificates: {
        data: Array<{
            id: number
            certificate_number: string
            weapon_serial: string | null
            status: string
            status_label: string
            expires_at: string
            days_remaining: number
        }>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    days: number
    filters: {
        search: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
}>()

const search = ref(props.filters.search ?? '')
const sort = ref(props.filters.sort ?? 'expires_at')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'asc')

watch(search, () => applyFilters())

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('certificates.expiring'),
        {
            search: search.value || undefined,
            days: props.days,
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
</script>

<template>
    <Head title="تصاديق تنتهي قريباً" />

    <AppLayout
        title="تصاديق تنتهي قريباً"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'التصاديق', href: route('certificates.index') },
            { label: 'تنتهي قريباً' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full max-w-sm">
                    <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                    <Input
                        v-model="search"
                        placeholder="بحث برقم التصديق أو السلاح..."
                        class="ps-9"
                    />
                </div>
                <Button variant="outline" as-child>
                    <Link :href="route('certificates.index')"> العودة للقائمة </Link>
                </Button>
            </div>

            <p class="text-muted-foreground text-sm">
                التصاديق التي تنتهي خلال {{ days }} يوماً
            </p>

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
                                column="expires_at"
                                label="تاريخ الانتهاء"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>الأيام المتبقية</TableHead>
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
                        <TableRow v-if="certificates.data.length === 0">
                            <TableCell colspan="5" class="text-muted-foreground h-24 text-center">
                                لا توجد تصاديق تنتهي قريباً
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="cert in certificates.data" :key="cert.id">
                            <TableCell class="font-medium">
                                <Link :href="route('certificates.show', cert.id)" class="hover:underline">
                                    {{ cert.certificate_number }}
                                </Link>
                            </TableCell>
                            <TableCell>{{ cert.weapon_serial ?? '—' }}</TableCell>
                            <TableCell>{{ cert.expires_at }}</TableCell>
                            <TableCell>
                                <Badge variant="secondary">{{ cert.days_remaining }} يوم</Badge>
                            </TableCell>
                            <TableCell>
                                <CertificateStatusBadge :status="cert.status" :label="cert.status_label" />
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="certificates.links" />
        </div>
    </AppLayout>
</template>
