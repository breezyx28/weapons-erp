<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import CertificateForm from '@/Components/CertificateForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    certificate: {
        id: number
        weapon_id: number
        weapon_serial: string | null
        certificate_number: string
        issued_at: string
        expires_at: string
        status: string
        issuing_authority: string | null
        notes: string | null
    }
    statuses: Record<string, string>
}>()

const form = useForm({
    weapon_id: String(props.certificate.weapon_id),
    certificate_number: props.certificate.certificate_number,
    issued_at: props.certificate.issued_at,
    expires_at: props.certificate.expires_at,
    status: props.certificate.status,
    issuing_authority: props.certificate.issuing_authority ?? '',
    notes: props.certificate.notes ?? '',
    document: null as File | null,
})

const submit = () => {
    form.transform((data) => ({ ...data, _method: 'put' })).post(route('certificates.update', props.certificate.id), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head :title="`تعديل ${certificate.certificate_number}`" />

    <AppLayout
        :title="`تعديل ${certificate.certificate_number}`"
        :breadcrumbs="formBreadcrumbs('التصاديق', route('certificates.index'), `تعديل ${certificate.certificate_number}`)"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل التصديق</CardTitle>
                </CardHeader>
                <CardContent>
                    <CertificateForm
                        :form="form"
                        :statuses="statuses"
                        :weapon-serial="certificate.weapon_serial ?? undefined"
                        :cancel-route="route('certificates.show', certificate.id)"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
