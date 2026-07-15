<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import axios from 'axios'

import { Input } from '@/Components/ui/input'

const props = defineProps<{
    modelValue: string | number
    initialLabel?: string
}>()

const emit = defineEmits<{
    'update:modelValue': [value: string]
}>()

const search = ref(props.initialLabel ?? '')
const results = ref<Array<{ id: number; label: string }>>([])
const showResults = ref(false)
let debounceTimer: ReturnType<typeof setTimeout> | null = null

const selectedId = computed({
    get: () => String(props.modelValue ?? ''),
    set: (val) => emit('update:modelValue', val),
})

watch(search, (value) => {
    if (debounceTimer) clearTimeout(debounceTimer)
    if (!value || value.length < 1) {
        results.value = []
        return
    }
    debounceTimer = setTimeout(async () => {
        const { data } = await axios.get(route('weapons.search'), { params: { q: value } })
        results.value = data
        showResults.value = true
    }, 300)
})

function selectWeapon(weapon: { id: number; label: string }) {
    selectedId.value = String(weapon.id)
    search.value = weapon.label
    showResults.value = false
}

function hideResults() {
    setTimeout(() => {
        showResults.value = false
    }, 200)
}
</script>

<template>
    <div class="relative">
        <Input
            v-model="search"
            placeholder="ابحث برقم السلاح..."
            autocomplete="off"
            @focus="showResults = results.length > 0"
            @blur="hideResults"
        />
        <input type="hidden" :value="selectedId" />
        <ul
            v-if="showResults && results.length > 0"
            class="bg-popover absolute z-10 mt-1 max-h-48 w-full overflow-auto rounded-md border shadow-md"
        >
            <li
                v-for="weapon in results"
                :key="weapon.id"
                class="hover:bg-accent cursor-pointer px-3 py-2 text-sm"
                @mousedown.prevent="selectWeapon(weapon)"
            >
                {{ weapon.label }}
            </li>
        </ul>
    </div>
</template>
