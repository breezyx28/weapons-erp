<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import {
    IconArrowsExchange,
    IconCertificate,
    IconFileInvoice,
    IconPlus,
    IconWallet,
} from '@tabler/icons-vue'

import { Card, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card'

const actions = [
    {
        title: 'فاتورة جديدة',
        description: 'إنشاء فاتورة بيع أو استلام',
        href: () => route('invoices.create'),
        icon: IconFileInvoice,
    },
    {
        title: 'منصرف جديد',
        description: 'تسجيل منصرف للمحل',
        href: () => route('expenses.create'),
        icon: IconWallet,
    },
    {
        title: 'إضافة سلاح',
        description: 'تسجيل سلاح جديد في المخزون',
        href: () => route('weapons.create'),
        icon: IconPlus,
    },
    {
        title: 'تصاديق تنتهي قريباً',
        description: 'عرض التصاديق التي تنتهي خلال 30 يوماً',
        href: () => route('certificates.expiring'),
        icon: IconCertificate,
    },
    {
        title: 'الحركة اليومية',
        description: 'تقرير حركات الأسلحة',
        href: () => route('reports.daily-movements.index'),
        icon: IconArrowsExchange,
    },
] as const
</script>

<template>
    <div class="grid grid-cols-1 gap-4 px-4 sm:grid-cols-2 lg:px-6 xl:grid-cols-5">
        <Link v-for="action in actions" :key="action.title" :href="action.href()">
            <Card class="hover:border-primary h-full transition-colors">
                <CardHeader>
                    <component :is="action.icon" class="text-primary mb-2 size-8" />
                    <CardTitle class="text-base">{{ action.title }}</CardTitle>
                    <CardDescription>{{ action.description }}</CardDescription>
                </CardHeader>
            </Card>
        </Link>
    </div>
</template>
