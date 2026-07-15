<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import CertificateForm from '@/Components/CertificateForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { useFormDraft } from '@/composables/useFormDraft'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    statuses: Record<string, string>
}>()

const form = useForm({
    weapon_id: '',
    certificate_number: '',
    issued_at: '',
    expires_at: '',
    status: 'active',
    issuing_authority: '',
    notes: '',
    document: null as File | null,
})

const { clearDraft } = useFormDraft('certificates.create', form, { exclude: ['document'] })

const submit = () => {
    form.post(route('certificates.store'), {
        forceFormData: true,
        onSuccess: () => clearDraft(),
    })
}
</script>

<template>
    <Head title="إضافة تصديق" />

    <AppLayout
        title="إضافة تصديق"
        :breadcrumbs="formBreadcrumbs('التصاديق', route('certificates.index'), 'إضافة تصديق')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تسجيل تصديق جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <CertificateForm
                        :form="form"
                        :statuses="statuses"
                        :cancel-route="route('certificates.index')"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
