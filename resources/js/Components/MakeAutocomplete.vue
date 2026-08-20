<script setup lang="ts">
import { ref, watch } from 'vue'
import axios from 'axios'

import { Input } from '@/Components/ui/input'

const props = withDefaults(
    defineProps<{
        modelValue: string
        placeholder?: string
        id?: string
    }>(),
    {
        placeholder: 'ابحث عن الصانع أو اكتب اسماً جديداً...',
    },
)

const emit = defineEmits<{
    'update:modelValue': [value: string]
}>()

const results = ref<string[]>([])
const showResults = ref(false)
const loading = ref(false)
const error = ref('')
let debounceTimer: ReturnType<typeof setTimeout> | null = null
let skipNextSearch = false

watch(
    () => props.modelValue,
    (value) => {
        if (debounceTimer) clearTimeout(debounceTimer)
        error.value = ''

        if (skipNextSearch) {
            skipNextSearch = false
            return
        }

        if (!value || value.length < 1) {
            results.value = []
            showResults.value = false
            return
        }

        debounceTimer = setTimeout(async () => {
            loading.value = true
            try {
                const { data } = await axios.get<Array<{ id: string; label: string }>>(
                    route('weapons.makes.search'),
                    { params: { q: value } },
                )
                results.value = data.map((item) => item.label)
                showResults.value = true
            } catch {
                results.value = []
                error.value = 'تعذر البحث عن الصانعين'
                showResults.value = true
            } finally {
                loading.value = false
            }
        }, 300)
    },
)

function selectMake(make: string) {
    skipNextSearch = true
    emit('update:modelValue', make)
    showResults.value = false
    error.value = ''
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
            :id="id"
            :model-value="modelValue"
            :placeholder="placeholder"
            autocomplete="off"
            @update:model-value="emit('update:modelValue', String($event ?? ''))"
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
                لا توجد نتائج — يمكنك كتابة اسم صانع جديد
            </li>
            <template v-else>
                <li
                    v-for="make in results"
                    :key="make"
                    class="hover:bg-accent cursor-pointer px-3 py-2 text-sm"
                    @mousedown.prevent="selectMake(make)"
                >
                    {{ make }}
                </li>
            </template>
        </ul>
    </div>
</template>
