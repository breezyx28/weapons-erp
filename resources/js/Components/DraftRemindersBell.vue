<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { IconClipboardList } from '@tabler/icons-vue'
import { onMounted, ref } from 'vue'

import { useDraftReminders } from '@/composables/useDraftReminders'
import { formatDraftSavedAt } from '@/lib/draftReminders'
import { Badge } from '@/Components/ui/badge'
import { Button } from '@/Components/ui/button'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu'

const open = ref(false)
const { reminders, count, refresh } = useDraftReminders()

onMounted(refresh)

function onOpenChange(isOpen: boolean) {
    open.value = isOpen
    if (isOpen) {
        refresh()
    }
}
</script>

<template>
    <DropdownMenu @update:open="onOpenChange">
        <DropdownMenuTrigger as-child>
            <Button variant="ghost" size="icon" class="relative">
                <IconClipboardList class="size-5" />
                <Badge
                    v-if="count > 0"
                    class="absolute -top-1 -start-1 size-5 justify-center rounded-full p-0 text-xs"
                >
                    {{ count > 9 ? '9+' : count }}
                </Badge>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="start" class="w-80">
            <div class="flex items-center justify-between px-2 py-1.5">
                <span class="text-sm font-medium">التذكيرات</span>
                <Button v-if="count > 0" variant="ghost" size="sm" as-child>
                    <Link :href="route('reminders.index')">عرض الكل</Link>
                </Button>
            </div>
            <DropdownMenuItem v-if="reminders.length === 0" disabled>
                لا توجد تذكيرات
            </DropdownMenuItem>
            <template v-for="reminder in reminders.slice(0, 5)" :key="reminder.key">
                <DropdownMenuItem as-child>
                    <Link :href="reminder.restoreUrl" class="block w-full cursor-pointer">
                        <p class="text-sm font-medium">{{ reminder.title }}</p>
                        <p class="text-muted-foreground text-xs">{{ reminder.description }}</p>
                        <p v-if="reminder.savedAt" class="text-muted-foreground text-xs">
                            {{ formatDraftSavedAt(reminder.savedAt) }}
                        </p>
                    </Link>
                </DropdownMenuItem>
            </template>
            <DropdownMenuSeparator v-if="reminders.length > 0" />
            <DropdownMenuItem v-if="reminders.length > 0" as-child>
                <Link :href="route('reminders.index')" class="w-full cursor-pointer text-center text-sm">
                    صفحة التذكيرات
                </Link>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
