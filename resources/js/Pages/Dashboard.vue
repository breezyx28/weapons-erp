<script setup lang="ts">
import { Deferred, Head } from '@inertiajs/vue3'
import { defineAsyncComponent } from 'vue'

import QuickActions from '@/Components/QuickActions.vue'
import RecentMovementsTable from '@/Components/RecentMovementsTable.vue'
import SectionCards from '@/Components/SectionCards.vue'
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card'
import AppLayout from '@/Layouts/AppLayout.vue'

const ChartAreaInteractive = defineAsyncComponent(
    () => import('@/Components/ChartAreaInteractive.vue'),
)
const ChartAreaExpenses = defineAsyncComponent(
    () => import('@/Components/ChartAreaExpenses.vue'),
)
const ChartPieWeapons = defineAsyncComponent(() => import('@/Components/ChartPieWeapons.vue'))
const ChartPieExpenses = defineAsyncComponent(() => import('@/Components/ChartPieExpenses.vue'))
const ChartBarInvoices = defineAsyncComponent(() => import('@/Components/ChartBarInvoices.vue'))

defineProps<{
    stats?: {
        total_weapons: number
        in_stock: number
        sold: number
        invoices_this_month: number
        revenue_this_month?: number
        expenses_this_month?: number
        net_this_month?: number
        expiring_certificates?: number
        movements_today?: number
    }
    chartData?: {
        salesTrend: Array<{ date: string; sales: number }>
        expensesTrend: Array<{ date: string; expenses: number }>
        expensesByCategory: Array<{ category: string; label: string; total: number }>
        weaponsByStatus: Array<{ status: string; label: string; count: number }>
        invoicesByType: Array<{ type: string; label: string; count: number }>
        recentMovements: Array<{
            time: string | null
            weapon_serial: string | null
            movement_type: string
            from_status: string | null
            to_status: string | null
            performer: string | null
            notes: string | null
        }>
        expiringSoon: Array<{
            certificate_number: string
            weapon_serial: string | null
            expires_at: string
            status: string
            days_remaining: number
        }>
    }
}>()
</script>

<template>
    <Head title="لوحة التحكم" />

    <AppLayout title="لوحة التحكم">
        <div class="flex flex-col gap-4 py-4 md:gap-6 md:py-6">
            <QuickActions />
            <SectionCards :stats="stats" />

            <Deferred data="chartData">
                <template #fallback>
                    <div class="flex flex-col gap-4 px-4 lg:px-6">
                        <div class="grid gap-4 lg:grid-cols-2">
                            <div class="bg-muted h-[320px] animate-pulse rounded-xl" />
                            <div class="bg-muted h-[320px] animate-pulse rounded-xl" />
                        </div>
                        <div class="grid gap-4 lg:grid-cols-3">
                            <div class="bg-muted h-[320px] animate-pulse rounded-xl" />
                            <div class="bg-muted h-[320px] animate-pulse rounded-xl" />
                            <div class="bg-muted h-[320px] animate-pulse rounded-xl" />
                        </div>
                        <div class="bg-muted h-[280px] animate-pulse rounded-xl" />
                    </div>
                </template>

                <div class="flex flex-col gap-4 md:gap-6">
                    <div class="grid gap-4 px-4 lg:grid-cols-2 lg:px-6">
                        <ChartAreaInteractive :data="chartData?.salesTrend ?? []" />
                        <ChartAreaExpenses :data="chartData?.expensesTrend ?? []" />
                    </div>

                    <div class="grid gap-4 px-4 lg:grid-cols-3 lg:px-6">
                        <ChartPieWeapons :data="chartData?.weaponsByStatus ?? []" />
                        <ChartPieExpenses :data="chartData?.expensesByCategory ?? []" />
                        <ChartBarInvoices :data="chartData?.invoicesByType ?? []" />
                    </div>

                    <div class="grid gap-4 px-4 lg:grid-cols-3 lg:px-6">
                        <div class="lg:col-span-2">
                            <RecentMovementsTable :data="chartData?.recentMovements ?? []" />
                        </div>

                        <Card>
                            <CardHeader>
                                <CardTitle>تصاديق تنتهي قريباً</CardTitle>
                                <CardDescription>أقرب 5 تصاديق تنتهي خلال 30 يوماً</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <ul v-if="chartData?.expiringSoon?.length" class="space-y-3">
                                    <li
                                        v-for="cert in chartData.expiringSoon"
                                        :key="cert.certificate_number"
                                        class="flex flex-col gap-1 rounded-lg border p-3 text-sm"
                                    >
                                        <div class="font-medium">{{ cert.certificate_number }}</div>
                                        <div class="text-muted-foreground">
                                            {{ cert.weapon_serial ?? '—' }}
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span>{{ cert.expires_at }}</span>
                                            <span class="text-muted-foreground">
                                                {{ cert.days_remaining }} يوم
                                            </span>
                                        </div>
                                    </li>
                                </ul>
                                <p v-else class="text-muted-foreground text-sm">
                                    لا توجد تصاديق تنتهي قريباً
                                </p>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </Deferred>
        </div>
    </AppLayout>
</template>
