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
    items?: PageBreadcrumb[]
}>()
</script>

<template>
    <Breadcrumb v-if="items?.length" class="text-muted-foreground text-xs">
        <BreadcrumbList>
            <template v-for="(item, index) in items" :key="`${item.label}-${index}`">
                <BreadcrumbItem>
                    <BreadcrumbLink v-if="item.href" as-child>
                        <Link :href="item.href">{{ item.label }}</Link>
                    </BreadcrumbLink>
                    <BreadcrumbPage v-else>{{ item.label }}</BreadcrumbPage>
                </BreadcrumbItem>
                <BreadcrumbSeparator v-if="index < items.length - 1" />
            </template>
        </BreadcrumbList>
    </Breadcrumb>
</template>
