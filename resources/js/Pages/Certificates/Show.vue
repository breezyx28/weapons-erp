<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

import CertificateStatusBadge from '@/Components/CertificateStatusBadge.vue'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    certificate: {
        id: number
        certificate_number: string
        status: string
        status_label: string
        issuing_authority: string | null
        document_url: string | null
        notes: string | null
        issued_at: string
        expires_at: string
        days_remaining: number
        creator: string | null
    }
    weapon: {
        id: number
        serial_number: string
        weapon_type: string | null
    } | null
}>()
</script>

<template>
    <Head :title="certificate.certificate_number" />

    <AppLayout :title="certificate.certificate_number">
        <div class="flex flex-col gap-4 px-4 py-4 lg:px-6 md:gap-6 md:py-6">
            <div class="flex gap-2">
                <Button as-child>
                    <Link :href="route('certificates.edit', certificate.id)"> تعديل </Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="route('certificates.index')"> العودة للقائمة </Link>
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        {{ certificate.certificate_number }}
                        <CertificateStatusBadge
                            :status="certificate.status"
                            :label="certificate.status_label"
                        />
                    </CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div v-if="weapon">
                        <p class="text-muted-foreground text-sm">السلاح</p>
                        <Link :href="route('weapons.show', weapon.id)" class="text-primary hover:underline">
                            {{ weapon.serial_number }}
                        </Link>
                        <p class="text-muted-foreground text-sm">{{ weapon.weapon_type }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">الجهة المصدرة</p>
                        <p>{{ certificate.issuing_authority ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">تاريخ البداية</p>
                        <p>{{ certificate.issued_at }}</p>
                    </div>
                    <div>
                        <p class="text-muted-foreground text-sm">تاريخ الانتهاء</p>
                        <p>{{ certificate.expires_at }} ({{ certificate.days_remaining }} يوم)</p>
                    </div>
                    <div v-if="certificate.creator">
                        <p class="text-muted-foreground text-sm">أنشئ بواسطة</p>
                        <p>{{ certificate.creator }}</p>
                    </div>
                    <div v-if="certificate.document_url" class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">المستند</p>
                        <a :href="certificate.document_url" target="_blank" class="text-primary hover:underline">
                            عرض المستند
                        </a>
                    </div>
                    <div v-if="certificate.notes" class="sm:col-span-2">
                        <p class="text-muted-foreground text-sm">ملاحظات</p>
                        <p>{{ certificate.notes }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
