<script setup lang="ts">
import { formatCurrency, formatCurrencyCompact } from '@/lib/currency'

import { Card, CardContent } from '@/Components/ui/card'

export type InlineStat = {
    label: string
    value: number | string
    format?: 'currency' | 'currency-compact'
}

defineProps<{
    stats: InlineStat[]
}>()

function displayValue(stat: InlineStat): string {
    if (stat.format === 'currency') {
        return formatCurrency(stat.value)
    }
    if (stat.format === 'currency-compact') {
        return formatCurrencyCompact(stat.value)
    }
    return String(stat.value)
}
</script>

<template>
    <div class="grid grid-cols-2 gap-3 @xl/main:grid-cols-4">
        <Card v-for="stat in stats" :key="stat.label" class="py-0">
            <CardContent class="flex flex-col gap-1 p-4">
                <p class="text-muted-foreground text-xs">{{ stat.label }}</p>
                <p class="text-lg font-semibold tabular-nums">{{ displayValue(stat) }}</p>
            </CardContent>
        </Card>
    </div>
</template>
