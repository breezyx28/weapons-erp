<script setup lang="ts">
import { ref, watch } from 'vue'
import axios from 'axios'

import { Input } from '@/Components/ui/input'

const props = defineProps<{
    modelValue: string | number
    initialLabel?: string
}>()

const emit = defineEmits<{
    'update:modelValue': [value: string]
    select: [item: { id: number; label: string }]
    clear: []
}>()

const search = ref(props.initialLabel ?? '')
const selectedLabel = ref(props.initialLabel ?? '')
const results = ref<Array<{ id: number; label: string }>>([])
const showResults = ref(false)
const loading = ref(false)
const error = ref('')
let debounceTimer: ReturnType<typeof setTimeout> | null = null
let skipNextSearch = false

function clearSelection() {
    if (String(props.modelValue ?? '') === '') {
        return
    }
    selectedLabel.value = ''
    emit('update:modelValue', '')
    emit('clear')
}

watch(search, (value) => {
    if (debounceTimer) clearTimeout(debounceTimer)
    error.value = ''

    if (skipNextSearch) {
        skipNextSearch = false
        return
    }

    if (String(props.modelValue ?? '') !== '' && value !== selectedLabel.value) {
        clearSelection()
    }

    if (!value || value.length < 1) {
        results.value = []
        showResults.value = false
        return
    }

    debounceTimer = setTimeout(async () => {
        loading.value = true
        try {
            const { data } = await axios.get(route('weapons.search'), { params: { q: value } })
            results.value = data
            showResults.value = true
        } catch {
            results.value = []
            error.value = 'تعذر البحث عن الأسلحة'
            showResults.value = true
        } finally {
            loading.value = false
        }
    }, 300)
})

function selectWeapon(weapon: { id: number; label: string }) {
    skipNextSearch = true
    selectedLabel.value = weapon.label
    emit('update:modelValue', String(weapon.id))
    search.value = weapon.label
    showResults.value = false
    error.value = ''
    emit('select', weapon)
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
            @focus="showResults = results.length > 0 || !!error"
            @blur="hideResults"
        />
        <ul
            v-if="showResults"
            class="bg-popover absolute z-10 mt-1 max-h-48 w-full overflow-auto rounded-md border shadow-md"
        >
            <li v-if="loading" class="text-muted-foreground px-3 py-2 text-sm">جاري البحث...</li>
            <li v-else-if="error" class="text-destructive px-3 py-2 text-sm">{{ error }}</li>
            <li v-else-if="results.length === 0" class="text-muted-foreground px-3 py-2 text-sm">
                لا توجد نتائج
            </li>
            <template v-else>
                <li
                    v-for="weapon in results"
                    :key="weapon.id"
                    class="hover:bg-accent cursor-pointer px-3 py-2 text-sm"
                    @mousedown.prevent="selectWeapon(weapon)"
                >
                    {{ weapon.label }}
                </li>
            </template>
        </ul>
    </div>
</template>
