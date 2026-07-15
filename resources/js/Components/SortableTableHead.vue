<script setup lang="ts">
import { IconChevronDown, IconChevronUp, IconSelector } from '@tabler/icons-vue'

import { TableHead } from '@/Components/ui/table'
import { cn } from '@/lib/utils'

const props = defineProps<{
    column: string
    label: string
    sort?: string
    direction?: 'asc' | 'desc'
    class?: string
}>()

const emit = defineEmits<{
    sort: [column: string, direction: 'asc' | 'desc']
}>()

function toggleSort() {
    const nextDirection =
        props.sort === props.column && props.direction === 'asc' ? 'desc' : 'asc'
    emit('sort', props.column, nextDirection)
}
</script>

<template>
    <TableHead :class="cn('whitespace-nowrap', props.class)">
        <button
            type="button"
            class="hover:text-foreground inline-flex items-center gap-1 font-medium transition-colors"
            @click="toggleSort"
        >
            {{ label }}
            <IconChevronUp
                v-if="sort === column && direction === 'asc'"
                class="size-3.5 opacity-70"
            />
            <IconChevronDown
                v-else-if="sort === column && direction === 'desc'"
                class="size-3.5 opacity-70"
            />
            <IconSelector v-else class="size-3.5 opacity-40" />
        </button>
    </TableHead>
</template>
