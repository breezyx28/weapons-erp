<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import {
    IconArrowsExchange,
    IconCertificate,
    IconChartBar,
    IconFileInvoice,
    IconWallet,
} from '@tabler/icons-vue'

import { Card, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    reports: Array<{
        title: string
        description: string
        route: string
    }>
}>()

const icons = [IconChartBar, IconFileInvoice, IconWallet, IconCertificate, IconArrowsExchange]
</script>

<template>
    <Head title="التقارير" />

    <AppLayout
        title="التقارير"
        :breadcrumbs="[
            { label: 'لوحة التحكم', href: route('dashboard') },
            { label: 'التقارير' },
        ]"
    >
        <div class="grid gap-4 px-4 py-4 sm:grid-cols-2 lg:px-6 lg:grid-cols-2">
            <Link v-for="(report, i) in reports" :key="report.route" :href="route(report.route)">
                <Card class="hover:border-primary h-full transition-colors">
                    <CardHeader>
                        <component :is="icons[i]" class="text-primary mb-2 size-8" />
                        <CardTitle>{{ report.title }}</CardTitle>
                        <CardDescription>{{ report.description }}</CardDescription>
                    </CardHeader>
                </Card>
            </Link>
        </div>
    </AppLayout>
</template>
