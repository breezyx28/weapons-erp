<script setup lang="ts">
import { Button } from '@/Components/ui/button'

const props = defineProps<{
    baseUrl: string
    query: Record<string, string | undefined>
}>()

function exportUrl(format: 'pdf' | 'csv') {
    const params = new URLSearchParams()
    Object.entries(props.query).forEach(([k, v]) => {
        if (v) params.set(k, v)
    })
    params.set('export', format)
    return `${props.baseUrl}?${params.toString()}`
}
</script>

<template>
    <div class="flex gap-2">
        <Button variant="outline" size="sm" as-child>
            <a :href="exportUrl('pdf')" target="_blank">تصدير PDF</a>
        </Button>
        <Button variant="outline" size="sm" as-child>
            <a :href="exportUrl('csv')">تصدير CSV</a>
        </Button>
    </div>
</template>
