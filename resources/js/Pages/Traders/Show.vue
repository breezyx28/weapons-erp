<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

import { Badge } from '@/Components/ui/badge'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    trader: {
        id: number
        name: string
        phone: string | null
        national_id: string | null
        address: string | null
        city: string | null
        email: string | null
        notes: string | null
        is_active: boolean
    }
    invoices: Array<{
        id: number
        invoice_number: string
        type: string
        status: string
        total: string
        created_at: string
    }>
}>()
</script>

<template>
    <Head :title="trader.name" />

    <AppLayout :title="trader.name">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex gap-2">
                <Button as-child>
                    <Link :href="route('traders.edit', trader.id)"> تعديل </Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="route('traders.index')"> العودة للقائمة </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        {{ trader.name }}
                        <Badge :variant="trader.is_active ? 'outline' : 'secondary'">
                            {{ trader.is_active ? 'نشط' : 'غير نشط' }}
                        </Badge>
                    </CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-muted-foreground text-sm">الهاتف</p>
                        <p>{{ trader.phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">رقم الهوية</p>
                        <p>{{ trader.national_id ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">المدينة</p>
                        <p>{{ trader.city ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">البريد الإلكتروني</p>
                        <p>{{ trader.email ?? '—' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">العنوان</p>
                        <p>{{ trader.address ?? '—' }}</p>
                    </div>
                    <div v-if="trader.notes" class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">ملاحظات</p>
                        <p>{{ trader.notes }}</p>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>الفواتير المرتبطة</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table v-if="invoices.length > 0">
                        <TableHeader>
                            <TableRow>
                                <TableHead>رقم الفاتورة</TableHead>
                                <TableHead>النوع</TableHead>
                                <TableHead>الحالة</TableHead>
                                <TableHead>المبلغ</TableHead>
                                <TableHead>التاريخ</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="invoice in invoices" :key="invoice.id">
                                <TableCell>
                                    <Link :href="route('invoices.show', invoice.id)" class="hover:underline">
                                        {{ invoice.invoice_number }}
                                    </Link>
                                </TableCell>
                                <TableCell>{{ invoice.type }}</TableCell>
                                <TableCell>{{ invoice.status }}</TableCell>
                                <TableCell>{{ invoice.total }}</TableCell>
                                <TableCell>{{ invoice.created_at }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                    <p v-else class="text-muted-foreground text-sm">لا توجد فواتير مرتبطة</p>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
