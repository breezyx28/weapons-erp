<script setup lang="ts">
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Components/ui/table'

withDefaults(
    defineProps<{
        data?: Array<{
            time: string | null
            weapon_serial: string | null
            movement_type: string
            from_status: string | null
            to_status: string | null
            performer: string | null
            notes: string | null
        }>
    }>(),
    {
        data: () => [],
    },
)
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>آخر الحركات</CardTitle>
            <CardDescription>آخر 10 حركات على الأسلحة</CardDescription>
        </CardHeader>
        <CardContent class="px-0 pb-0">
            <div class="rounded-lg border-x-0 border-b-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>الوقت</TableHead>
                            <TableHead>السلاح</TableHead>
                            <TableHead>نوع الحركة</TableHead>
                            <TableHead>من</TableHead>
                            <TableHead>إلى</TableHead>
                            <TableHead>المستخدم</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-if="data.length === 0">
                            <TableCell colspan="6" class="text-muted-foreground h-24 text-center">
                                لا توجد حركات مسجلة
                            </TableCell>
                        </TableRow>
                        <TableRow v-for="(row, index) in data" :key="index">
                            <TableCell>{{ row.time ?? '—' }}</TableCell>
                            <TableCell>{{ row.weapon_serial ?? '—' }}</TableCell>
                            <TableCell>{{ row.movement_type }}</TableCell>
                            <TableCell>{{ row.from_status ?? '—' }}</TableCell>
                            <TableCell>{{ row.to_status ?? '—' }}</TableCell>
                            <TableCell>{{ row.performer ?? '—' }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </CardContent>
    </Card>
</template>
