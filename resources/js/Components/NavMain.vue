<script setup lang="ts">
import type { Component } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
    IconCertificate,
    IconCirclePlusFilled,
    IconFileInvoice,
    IconUserPlus,
    IconPlus,
} from '@tabler/icons-vue'
import { computed } from 'vue'

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu'
import {
    SidebarGroup,
    SidebarGroupContent,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/Components/ui/sidebar'

interface NavItem {
    title: string
    url: string
    icon?: Component
    disabled?: boolean
}

const props = defineProps<{
    items: NavItem[]
}>()

const page = usePage()

const currentUrl = computed(() => page.url)

const quickAddItems = [
    { title: 'سلاح جديد', href: () => route('weapons.create'), icon: IconPlus },
    { title: 'فاتورة جديدة', href: () => route('invoices.create'), icon: IconFileInvoice },
    { title: 'عميل جديد', href: () => route('customers.create'), icon: IconUserPlus },
    { title: 'تصديق جديد', href: () => route('certificates.create'), icon: IconCertificate },
] as const

function isActive(url: string): boolean {
    if (url === '#' || !url) {
        return false
    }

    try {
        const path = new URL(url, window.location.origin).pathname
        return currentUrl.value === path || currentUrl.value.startsWith(`${path}/`)
    } catch {
        return currentUrl.value === url || currentUrl.value.startsWith(`${url}/`)
    }
}
</script>

<template>
    <SidebarGroup>
        <SidebarGroupContent class="flex flex-col gap-2">
            <SidebarMenu>
                <SidebarMenuItem class="flex items-center gap-2">
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <SidebarMenuButton
                                tooltip="إضافة سريعة"
                                class="bg-primary text-primary-foreground hover:bg-primary/90 hover:text-primary-foreground active:bg-primary/90 active:text-primary-foreground min-w-8 duration-200 ease-linear"
                            >
                                <IconCirclePlusFilled />
                                <span>إضافة سريعة</span>
                            </SidebarMenuButton>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="start" class="w-48">
                            <DropdownMenuLabel>إضافة جديد</DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem v-for="item in quickAddItems" :key="item.title" as-child>
                                <Link :href="item.href()" dir="rtl" class="flex items-center gap-2">
                                    <component :is="item.icon" class="size-4" />
                                    {{ item.title }}
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </SidebarMenuItem>
            </SidebarMenu>
            <SidebarMenu>
                <SidebarMenuItem v-for="item in props.items" :key="item.title">
                    <SidebarMenuButton
                        v-if="item.disabled"
                        :tooltip="`${item.title} (قريباً)`"
                        disabled
                        class="opacity-50"
                    >
                        <component :is="item.icon" v-if="item.icon" />
                        <span>{{ item.title }}</span>
                    </SidebarMenuButton>
                    <SidebarMenuButton
                        v-else
                        :tooltip="item.title"
                        as-child
                        :is-active="isActive(item.url)"
                    >
                        <Link :href="item.url" dir="rtl">
                            <component :is="item.icon" v-if="item.icon" />
                            <span>{{ item.title }}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarGroupContent>
    </SidebarGroup>
</template>
