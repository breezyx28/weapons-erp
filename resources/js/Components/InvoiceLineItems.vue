<script setup lang="ts">
import WeaponSelector from '@/Components/WeaponSelector.vue'
import { IconTrash } from '@tabler/icons-vue'

import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import type { InvoiceLine } from '@/Components/InvoiceForm.vue'

defineProps<{
    lines: InvoiceLine[]
    errors: Record<string, string>
}>()

const emit = defineEmits<{ remove: [index: number] }>()

function onWeaponSelect(line: InvoiceLine, item: { id: number; label: string }) {
    const serial = item.label.split(' — ')[0]?.trim()
    line.weapon_serial = serial || item.label
}

function onWeaponClear(line: InvoiceLine) {
    line.weapon_serial = undefined
}
</script>

<template>
    <div class="flex flex-col gap-3">
        <div
            v-for="(line, index) in lines"
            :key="index"
            class="grid gap-3 rounded-lg border p-3 sm:grid-cols-12"
        >
            <div class="sm:col-span-4">
                <WeaponSelector
                    v-model="line.weapon_id"
                    :initial-label="line.weapon_serial"
                    @select="onWeaponSelect(line, $event)"
                    @clear="onWeaponClear(line)"
                />
            </div>
            <div class="sm:col-span-3">
                <Input v-model="line.description" placeholder="الوصف" />
            </div>
            <div class="sm:col-span-2">
                <Input v-model.number="line.unit_price" type="number" min="0" step="0.01" placeholder="السعر" />
            </div>
            <div class="sm:col-span-1">
                <Input v-model.number="line.quantity" type="number" min="1" placeholder="الكمية" />
            </div>
            <div class="flex items-center justify-between sm:col-span-2">
                <span class="text-sm font-medium">
                    {{ (line.unit_price * line.quantity).toFixed(2) }}
                </span>
                <Button
                    v-if="lines.length > 1"
                    type="button"
                    variant="ghost"
                    size="icon"
                    @click="emit('remove', index)"
                >
                    <IconTrash class="size-4" />
                </Button>
            </div>
        </div>
        <p v-if="errors.lines" class="text-destructive text-sm">{{ errors.lines }}</p>
    </div>
</template>
