<script setup lang="ts">
import { formatCurrency } from '@/lib/currency'
import { IconTrendingUp } from '@tabler/icons-vue'

import { Badge } from '@/Components/ui/badge'
import {
    Card,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card'

const props = withDefaults(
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
    }>(),
    {
        stats: () => ({
            total_weapons: 0,
            in_stock: 0,
            sold: 0,
            invoices_this_month: 0,
            revenue_this_month: 0,
            expenses_this_month: 0,
            net_this_month: 0,
            expiring_certificates: 0,
            movements_today: 0,
        }),
    },
)

const cards = [
    { key: 'total_weapons', label: 'إجمالي الأسلحة', footer: 'جميع الأسلحة المسجلة' },
    { key: 'in_stock', label: 'في المخزن', footer: 'أسلحة متاحة للبيع' },
    { key: 'sold', label: 'مباع', footer: 'أسلحة مباعة' },
    { key: 'invoices_this_month', label: 'فواتير الشهر', footer: 'فواتير مؤكدة هذا الشهر' },
    { key: 'revenue_this_month', label: 'إيرادات الشهر', footer: 'إجمالي مبيعات الشهر', format: 'currency' },
    { key: 'expenses_this_month', label: 'منصرفات الشهر', footer: 'إجمالي المنصرفات هذا الشهر', format: 'currency' },
    { key: 'net_this_month', label: 'صافي الشهر', footer: 'الإيرادات ناقص المنصرفات', format: 'currency' },
    { key: 'expiring_certificates', label: 'تصاديق تنتهي قريباً', footer: 'خلال 30 يوماً' },
    { key: 'movements_today', label: 'حركات اليوم', footer: 'حركات الأسلحة اليوم' },
] as const

function displayValue(key: (typeof cards)[number]['key'], format?: string) {
    const value = props.stats[key as keyof typeof props.stats]
    if (format === 'currency') {
        return formatCurrency(value)
    }
    return value
}
</script>

<template>
    <div
        class="*:data-[slot=card]:from-primary/5 *:data-[slot=card]:to-card dark:*:data-[slot=card]:bg-card grid grid-cols-1 gap-4 px-4 *:data-[slot=card]:bg-gradient-to-t *:data-[slot=card]:shadow-xs lg:px-6 @xl/main:grid-cols-2 @5xl/main:grid-cols-4"
    >
        <Card v-for="card in cards" :key="card.key" class="@container/card">
            <CardHeader>
                <CardDescription>{{ card.label }}</CardDescription>
                <CardTitle class="text-2xl font-semibold tabular-nums @[250px]/card:text-3xl">
                    {{ displayValue(card.key, 'format' in card ? card.format : undefined) }}
                </CardTitle>
                <Badge variant="outline">
                    <IconTrendingUp />
                    —
                </Badge>
            </CardHeader>
            <CardFooter class="flex-col items-start gap-1.5 text-sm">
                <div class="text-muted-foreground">
                    {{ card.footer }}
                </div>
            </CardFooter>
        </Card>
    </div>
</template>
