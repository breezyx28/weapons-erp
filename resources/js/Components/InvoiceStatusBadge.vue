<script setup lang="ts">
import StatusBadge from '@/Components/StatusBadge.vue'

defineProps<{
    status: string
    label: string
}>()

const variants: Record<string, 'success' | 'warning' | 'error' | 'info' | 'neutral'> = {
    draft: 'warning',
    confirmed: 'success',
    archived: 'info',
}
</script>

<template>
    <StatusBadge :variant="variants[status] ?? 'neutral'" :label="label" />
</template>
