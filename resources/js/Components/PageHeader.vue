<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/Components/ui/breadcrumb'

export type PageBreadcrumb = {
    label: string
    href?: string
}

defineProps<{
    title?: string
    breadcrumbs?: PageBreadcrumb[]
}>()
</script>

<template>
    <div class="flex min-w-0 flex-1 flex-col gap-1">
        <Breadcrumb v-if="breadcrumbs?.length">
            <BreadcrumbList>
                <template v-for="(item, index) in breadcrumbs" :key="`${item.label}-${index}`">
                    <BreadcrumbItem>
                        <BreadcrumbLink v-if="item.href" as-child>
                            <Link :href="item.href">{{ item.label }}</Link>
                        </BreadcrumbLink>
                        <BreadcrumbPage v-else>{{ item.label }}</BreadcrumbPage>
                    </BreadcrumbItem>
                    <BreadcrumbSeparator v-if="index < breadcrumbs.length - 1" />
                </template>
            </BreadcrumbList>
        </Breadcrumb>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 v-if="title" class="text-base font-medium">
                {{ title }}
            </h1>
            <div v-if="$slots.actions" class="flex flex-wrap items-center gap-2">
                <slot name="actions" />
            </div>
        </div>
    </div>
</template>
