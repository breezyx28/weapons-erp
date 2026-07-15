<script setup lang="ts">
import StatusBadge from '@/Components/StatusBadge.vue'

defineProps<{
    status: string
    label: string
}>()

const variants: Record<string, 'success' | 'warning' | 'error' | 'info' | 'neutral'> = {
    active: 'success',
    expiring_soon: 'warning',
    expired: 'error',
    revoked: 'error',
    pending: 'warning',
}
</script>

<template>
    <StatusBadge :variant="variants[status] ?? 'neutral'" :label="label" />
</template>
