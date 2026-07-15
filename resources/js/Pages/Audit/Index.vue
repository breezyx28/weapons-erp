<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { reactive, ref } from 'vue'
import { IconSearch } from '@tabler/icons-vue'

import PaginationLinks from '@/Components/PaginationLinks.vue'
import SortableTableHead from '@/Components/SortableTableHead.vue'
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

const props = defineProps<{
    logs: {
        data: Array<{
            id: number
            action_label: string
            subject_type_label: string
            subject_id: number | null
            user: { name: string; username: string } | null
            ip_address: string | null
            created_at: string | null
        }>
        links: Array<{ url: string | null; label: string; active: boolean }>
    }
    filters: {
        user_id: number | null
        action: string
        subject_type: string
        date_from: string
        date_to: string
        search: string
        sort?: string
        direction?: 'asc' | 'desc'
    }
    users: Array<{ id: number; name: string; username: string }>
    actions: Array<{ value: string; label: string }>
    subjectTypes: Array<{ value: string; label: string }>
}>()

const search = ref(props.filters.search ?? '')
const sort = ref(props.filters.sort ?? 'created_at')
const direction = ref<'asc' | 'desc'>(props.filters.direction ?? 'desc')

const localFilters = reactive({
    user_id: props.filters.user_id ? String(props.filters.user_id) : '',
    action: props.filters.action ?? 'all',
    subject_type: props.filters.subject_type ?? 'all',
    date_from: props.filters.date_from ?? '',
    date_to: props.filters.date_to ?? '',
})

function applyFilters(overrides: Record<string, string | undefined> = {}) {
    router.get(
        route('audit.index'),
        {
            search: search.value || undefined,
            user_id: localFilters.user_id || undefined,
            action: localFilters.action === 'all' ? undefined : localFilters.action,
            subject_type: localFilters.subject_type === 'all' ? undefined : localFilters.subject_type,
            date_from: localFilters.date_from || undefined,
            date_to: localFilters.date_to || undefined,
            sort: sort.value,
            direction: direction.value,
            ...overrides,
        },
        { preserveState: true },
    )
}

function onSort(column: string, nextDirection: 'asc' | 'desc') {
    sort.value = column
    direction.value = nextDirection
    applyFilters({ sort: column, direction: nextDirection })
}
</script>

<template>
    <Head title="سجل التدقيق" />

    <AppLayout
        title="سجل التدقيق"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'سجل التدقيق' },
        ]"
    >
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6">
            <div class="relative w-full max-w-sm">
                <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
                <Input
                    v-model="search"
                    placeholder="بحث بالمستخدم أو الإجراء..."
                    class="ps-9"
                    @keyup.enter="applyFilters()"
                />
            </div>

            <div class="flex flex-wrap items-end gap-3 rounded-lg border p-4">
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">المستخدم</label>
                    <Select v-model="localFilters.user_id">
                        <SelectTrigger class="w-44">
                            <SelectValue placeholder="الكل" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="">الكل</SelectItem>
                            <SelectItem v-for="u in users" :key="u.id" :value="String(u.id)">
                                {{ u.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">الإجراء</label>
                    <Select v-model="localFilters.action">
                        <SelectTrigger class="w-36">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="a in actions" :key="a.value" :value="a.value">
                                {{ a.label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">النوع</label>
                    <Select v-model="localFilters.subject_type">
                        <SelectTrigger class="w-36">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="t in subjectTypes" :key="t.value" :value="t.value">
                                {{ t.label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">من</label>
                    <Input v-model="localFilters.date_from" type="date" />
                </div>
                <div>
                    <label class="text-muted-foreground mb-1 block text-sm">إلى</label>
                    <Input v-model="localFilters.date_to" type="date" />
                </div>
                <Button type="button" @click="applyFilters()">تطبيق</Button>
            </div>

            <div class="rounded-lg border">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <SortableTableHead
                                column="created_at"
                                label="التاريخ"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <TableHead>المستخدم</TableHead>
                            <SortableTableHead
                                column="action"
                                label="الإجراء"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="subject_type"
                                label="النوع"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="subject_id"
                                label="المعرف"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                            <SortableTableHead
                                column="ip_address"
                                label="IP"
                                :sort="sort"
                                :direction="direction"
                                @sort="onSort"
                            />
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="logs.data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد سجلات
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="log in logs.data" :key="log.id">
                            <TableCell>{{ log.created_at }}</TableCell>
                            <TableCell>{{ log.user?.name ?? 'النظام' }}</TableCell>
                            <TableCell>{{ log.action_label }}</TableCell>
                            <TableCell>{{ log.subject_type_label }}</TableCell>
                            <TableCell>{{ log.subject_id ?? '—' }}</TableCell>
                            <TableCell>{{ log.ip_address ?? '—' }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>

            <PaginationLinks :links="logs.links" />
        </div>
    </AppLayout>
</template>
