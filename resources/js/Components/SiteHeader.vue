<script setup lang="ts">
import NotificationBell from '@/Components/NotificationBell.vue'
import DraftRemindersBell from '@/Components/DraftRemindersBell.vue'
import { Separator } from '@/Components/ui/separator'
import { SidebarTrigger } from '@/Components/ui/sidebar'

withDefaults(
    defineProps<{
        title?: string
    }>(),
    {
        title: 'لوحة التحكم',
    },
)
</script>

<template>
    <header
        class="flex h-(--header-height) shrink-0 items-center gap-2 border-b transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-(--header-height)"
    >
        <div class="flex w-full items-center gap-1 px-4 lg:gap-2 lg:px-6">
            <h1 class="flex-1 text-base font-medium">
                {{ title }}
            </h1>
            <Separator orientation="vertical" class="mx-2 data-[orientation=vertical]:h-4" />
            <DraftRemindersBell />
            <NotificationBell />
            <SidebarTrigger class="-mr-1 rotate-180" />
        </div>
    </header>
</template>
