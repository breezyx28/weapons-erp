<script setup lang="ts">
import AppSidebar from '@/Components/AppSidebar.vue'
import PageBreadcrumbs, { type PageBreadcrumb } from '@/Components/PageBreadcrumbs.vue'
import SiteHeader from '@/Components/SiteHeader.vue'
import { SidebarInset, SidebarProvider } from '@/Components/ui/sidebar'

defineProps<{
    title?: string
    breadcrumbs?: PageBreadcrumb[]
}>()
</script>

<template>
    <SidebarProvider
        dir="ltr"
        :style="{
            '--sidebar-width': 'calc(var(--spacing) * 72)',
            '--header-height': 'calc(var(--spacing) * 12)',
        }"
    >
        <SidebarInset dir="rtl" lang="ar">
            <SiteHeader :title="title" />
            <div class="flex flex-1 flex-col">
                <div
                    v-if="breadcrumbs?.length"
                    class="border-b px-4 py-2 lg:px-6"
                >
                    <PageBreadcrumbs :items="breadcrumbs" />
                </div>
                <div class="@container/main flex flex-1 flex-col gap-2">
                    <slot />
                </div>
            </div>
        </SidebarInset>
        <AppSidebar side="right" variant="inset" />
    </SidebarProvider>
</template>
