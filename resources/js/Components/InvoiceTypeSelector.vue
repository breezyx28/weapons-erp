<script setup lang="ts">
import { Button } from '@/Components/ui/button'

defineProps<{
    types: Record<string, string>
    modelValue: string
}>()

const emit = defineEmits<{
    'update:modelValue': [value: string]
}>()
</script>

<template>
    <div class="flex gap-2">
        <Button
            v-for="(label, value) in types"
            :key="value"
            :variant="modelValue === value ? 'default' : 'outline'"
            type="button"
            @click="emit('update:modelValue', value)"
        >
            {{ label }}
        </Button>
    </div>
</template>
