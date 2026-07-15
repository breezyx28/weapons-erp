<script setup lang="ts">
import { formatCurrency } from '@/lib/currency'

defineProps<{
    subtotal: number
    tax: number
    total: number
}>()
</script>

<template>
    <div class="bg-muted/50 rounded-lg border p-4 text-sm">
        <div class="flex justify-between py-1">
            <span>المجموع الفرعي</span>
            <span>{{ formatCurrency(subtotal) }}</span>
        </div>
        <div class="flex justify-between py-1">
            <span>الضريبة</span>
            <span>{{ formatCurrency(tax) }}</span>
        </div>
        <div class="flex justify-between border-t pt-2 font-medium">
            <span>الإجمالي</span>
            <span>{{ formatCurrency(total) }}</span>
        </div>
    </div>
</template>
