<script setup lang="ts">
import { ref, watch } from 'vue'
import axios from 'axios'
import { IconSearch } from '@tabler/icons-vue'

import { Input } from '@/Components/ui/input'

export interface WeaponCatalogResult {
    id: string
    label: string
    make: string
    model: string
    caliber: string
    variant?: string | null
    weapon_type_name?: string | null
    source: 'weapondata' | 'fallback'
}

const emit = defineEmits<{
    select: [item: WeaponCatalogResult]
}>()

const search = ref('')
const results = ref<WeaponCatalogResult[]>([])
const showResults = ref(false)
const loading = ref(false)
let debounceTimer: ReturnType<typeof setTimeout> | null = null

watch(search, (value) => {
    if (debounceTimer) clearTimeout(debounceTimer)

    if (!value || value.length < 2) {
        results.value = []
        showResults.value = false
        return
    }

    debounceTimer = setTimeout(async () => {
        loading.value = true
        try {
            const { data } = await axios.get<WeaponCatalogResult[]>(route('weapon-catalog.search'), {
                params: { q: value },
            })
            results.value = data
            showResults.value = true
        } catch {
            results.value = []
        } finally {
            loading.value = false
        }
    }, 350)
})

function selectItem(item: WeaponCatalogResult) {
    search.value = item.label
    showResults.value = false
    emit('select', item)
}

function hideResults() {
    setTimeout(() => {
        showResults.value = false
    }, 200)
}
</script>

<template>
    <div class="relative">
        <IconSearch class="text-muted-foreground absolute start-3 top-1/2 size-4 -translate-y-1/2" />
        <Input
            v-model="search"
            placeholder="ابحث في دليل الأسلحة (الصانع، الموديل، العيار)..."
            class="ps-9"
            autocomplete="off"
            @focus="showResults = results.length > 0"
            @blur="hideResults"
        />
        <p v-if="loading" class="text-muted-foreground mt-1 text-xs">جاري البحث...</p>
        <ul
            v-if="showResults && results.length > 0"
            class="bg-popover absolute z-20 mt-1 max-h-56 w-full overflow-auto rounded-md border shadow-md"
        >
            <li
                v-for="item in results"
                :key="item.id"
                class="hover:bg-accent cursor-pointer px-3 py-2 text-sm"
                @mousedown.prevent="selectItem(item)"
            >
                <span class="font-medium">{{ item.label }}</span>
                <span v-if="item.weapon_type_name" class="text-muted-foreground ms-2 text-xs">
                    {{ item.weapon_type_name }}
                </span>
            </li>
        </ul>
        <p
            v-else-if="showResults && search.length >= 2 && !loading"
            class="bg-popover text-muted-foreground absolute z-20 mt-1 w-full rounded-md border px-3 py-2 text-sm shadow-md"
        >
            لا توجد نتائج
        </p>
    </div>
</template>
