<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import { IconBell } from '@tabler/icons-vue'
import { computed, ref } from 'vue'
import axios from 'axios'

import { Badge } from '@/Components/ui/badge'
import { Button } from '@/Components/ui/button'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu'

const page = usePage()
const open = ref(false)
const items = ref<Array<{ id: string; data: { message: string; url?: string }; created_at: string }>>([])

const unreadCount = computed(() => (page.props.notifications as { unread_count: number })?.unread_count ?? 0)

async function loadNotifications() {
    const { data } = await axios.get(route('notifications.index'))
    items.value = data.notifications
}

async function onOpenChange(isOpen: boolean) {
    open.value = isOpen
    if (isOpen) {
        await loadNotifications()
    }
}

async function markAllRead() {
    await axios.post(route('notifications.read-all'))
    await loadNotifications()
    page.props.notifications = { unread_count: 0 }
}
</script>

<template>
    <DropdownMenu @update:open="onOpenChange">
        <DropdownMenuTrigger as-child>
            <Button variant="ghost" size="icon" class="relative">
                <IconBell class="size-5" />
                <Badge
                    v-if="unreadCount > 0"
                    class="absolute -top-1 -start-1 size-5 justify-center rounded-full p-0 text-xs"
                >
                    {{ unreadCount > 9 ? '9+' : unreadCount }}
                </Badge>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="start" class="w-80">
            <div class="flex items-center justify-between px-2 py-1.5">
                <span class="text-sm font-medium">التنبيهات</span>
                <Button v-if="unreadCount > 0" variant="ghost" size="sm" @click="markAllRead">
                    قراءة الكل
                </Button>
            </div>
            <DropdownMenuItem v-if="items.length === 0" disabled>
                لا توجد تنبيهات
            </DropdownMenuItem>
            <DropdownMenuItem v-for="item in items" :key="item.id" as-child>
                <Link :href="item.data.url ?? '#'" class="block w-full cursor-pointer">
                    <p class="text-sm">{{ item.data.message }}</p>
                    <p class="text-muted-foreground text-xs">{{ item.created_at }}</p>
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
