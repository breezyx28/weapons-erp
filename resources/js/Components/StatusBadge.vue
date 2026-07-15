<script setup lang="ts">
import { Badge } from '@/Components/ui/badge'
import { cn } from '@/lib/utils'

const props = defineProps<{
    variant: 'success' | 'warning' | 'error' | 'info' | 'neutral'
    label: string
}>()

const variantClasses: Record<typeof props.variant, string> = {
    success: 'border-primary/30 bg-primary/10 text-primary',
    warning: 'border-chart-4/30 bg-chart-4/10 text-chart-4',
    error: 'border-destructive/30 bg-destructive/10 text-destructive',
    info: 'border-border bg-background text-foreground',
    neutral: 'border-transparent bg-secondary text-secondary-foreground',
}
</script>

<template>
    <Badge variant="outline" :class="cn(variantClasses[variant])">
        {{ label }}
    </Badge>
</template>
