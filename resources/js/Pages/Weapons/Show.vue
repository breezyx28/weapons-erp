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
    weapon: {
        id: number
        serial_number: string
        weapon_type: string | null
        make: string | null
        model: string | null
        caliber: string | null
        status: string
        status_label: string
        purchase_date: string | null
        notes: string | null
    }
    movements: Array<{
        id: number
        movement_type: string
        from_status: string | null
        to_status: string | null
        notes: string | null
        performer: string | null
        created_at: string | null
    }>
}>()
</script>

<template>
    <Head :title="`سلاح ${weapon.serial_number}`" />

    <AppLayout :title="`سلاح ${weapon.serial_number}`">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex gap-2">
                <Button as-child>
                    <Link :href="route('weapons.edit', weapon.id)"> تعديل </Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="route('weapons.index')"> العودة للقائمة </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        {{ weapon.serial_number }}
                        <Badge variant="outline">{{ weapon.status_label }}</Badge>
                    </CardTitle>
                </CardHeader>
                <CardContent class="grid gap-3 sm:grid-cols-2">
                    <div><span class="text-muted-foreground">النوع:</span> {{ weapon.weapon_type ?? '—' }}</div>
                    <div><span class="text-muted-foreground">الصانع:</span> {{ weapon.make ?? '—' }}</div>
                    <div><span class="text-muted-foreground">الموديل:</span> {{ weapon.model ?? '—' }}</div>
                    <div><span class="text-muted-foreground">العيار:</span> {{ weapon.caliber ?? '—' }}</div>
                    <div><span class="text-muted-foreground">تاريخ الشراء:</span> {{ weapon.purchase_date ?? '—' }}</div>
                    <div class="sm:col-span-2">
                        <span class="text-muted-foreground">ملاحظات:</span> {{ weapon.notes ?? '—' }}
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>سجل الحركة</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>التاريخ</TableHead>
                                <TableHead>النوع</TableHead>
                                <TableHead>من</TableHead>
                                <TableHead>إلى</TableHead>
                                <TableHead>بواسطة</TableHead>
                                <TableHead>ملاحظات</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-if="movements.length === 0">
                                <TableCell colspan="6" class="text-muted-foreground text-center">
                                    لا توجد حركات
                                </TableCell>
                            </TableRow>
                            <TableRow v-for="movement in movements" :key="movement.id">
                                <TableCell>{{ movement.created_at ?? '—' }}</TableCell>
                                <TableCell>{{ movement.movement_type }}</TableCell>
                                <TableCell>{{ movement.from_status ?? '—' }}</TableCell>
                                <TableCell>{{ movement.to_status ?? '—' }}</TableCell>
                                <TableCell>{{ movement.performer ?? '—' }}</TableCell>
                                <TableCell>{{ movement.notes ?? '—' }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
