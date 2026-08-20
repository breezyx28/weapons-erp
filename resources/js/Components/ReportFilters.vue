<script setup lang="ts">
import { IconSearch } from '@tabler/icons-vue'

import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'

defineProps<{
    filters: Record<string, string | undefined>
    statuses?: Record<string, string>
    categories?: Record<string, string>
    weaponTypes?: Array<{ id: number; name: string }>
    customers?: Array<{ id: number; name: string }>
    showStatus?: boolean
    showCategory?: boolean
    showWeaponType?: boolean
    showCustomer?: boolean
    showDateRange?: boolean
    showDate?: boolean
    showSearch?: boolean
}>()

const emit = defineEmits<{
    apply: [filters: Record<string, string | undefined>]
}>()

const local = defineModel<Record<string, string>>('modelValue', { required: true })

function apply() {
    emit('apply', { ...local.value })
}

function reset() {
    Object.keys(local.value).forEach((k) => (local.value[k] = ''))
    apply()
}
</script>

<template>
    <div class="flex flex-wrap items-end gap-3 rounded-lg border p-4">
        <div v-if="showSearch" class="relative w-full max-w-sm sm:w-auto sm:flex-1">
            <label class="text-muted-foreground mb-1 block text-sm">بحث</label>
            <IconSearch class="text-muted-foreground absolute start-3 top-[calc(50%+0.625rem)] size-4 -translate-y-1/2" />
            <Input v-model="local.search" placeholder="بحث..." class="ps-9" @keyup.enter="apply" />
        </div>
        <div v-if="showDate || showDateRange">
            <label class="text-muted-foreground mb-1 block text-sm">من تاريخ</label>
            <Input v-model="local.date_from" type="date" />
        </div>
        <div v-if="showDateRange">
            <label class="text-muted-foreground mb-1 block text-sm">إلى تاريخ</label>
            <Input v-model="local.date_to" type="date" />
        </div>
        <div v-if="showDate && !showDateRange">
            <label class="text-muted-foreground mb-1 block text-sm">التاريخ</label>
            <Input v-model="local.date" type="date" />
        </div>
        <div v-if="showStatus && statuses">
            <label class="text-muted-foreground mb-1 block text-sm">الحالة</label>
            <Select v-model="local.status">
                <SelectTrigger class="w-40">
                    <SelectValue placeholder="الكل" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">الكل</SelectItem>
                    <SelectItem v-for="(label, value) in statuses" :key="value" :value="value">
                        {{ label }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>
        <div v-if="showCategory && categories">
            <label class="text-muted-foreground mb-1 block text-sm">التصنيف</label>
            <Select v-model="local.category">
                <SelectTrigger class="w-44">
                    <SelectValue placeholder="الكل" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">الكل</SelectItem>
                    <SelectItem v-for="(label, value) in categories" :key="value" :value="value">
                        {{ label }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>
        <div v-if="showWeaponType && weaponTypes">
            <label class="text-muted-foreground mb-1 block text-sm">نوع السلاح</label>
            <Select v-model="local.weapon_type_id">
                <SelectTrigger class="w-40">
                    <SelectValue placeholder="الكل" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="">الكل</SelectItem>
                    <SelectItem v-for="type in weaponTypes" :key="type.id" :value="String(type.id)">
                        {{ type.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>
        <div v-if="showCustomer && customers">
            <label class="text-muted-foreground mb-1 block text-sm">العميل</label>
            <Select v-model="local.customer_id">
                <SelectTrigger class="w-48">
                    <SelectValue placeholder="الكل" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="">الكل</SelectItem>
                    <SelectItem v-for="c in customers" :key="c.id" :value="String(c.id)">
                        {{ c.name }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>
        <Button type="button" @click="apply">تطبيق</Button>
        <Button type="button" variant="outline" @click="reset">إعادة تعيين</Button>
    </div>
</template>
