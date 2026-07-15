<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import ContactForm from '@/Components/ContactForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const form = useForm({
    name: '',
    phone: '',
    national_id: '',
    address: '',
    city: '',
    email: '',
    notes: '',
    is_active: true,
})

const submit = () => {
    form.post(route('traders.store'))
}
</script>

<template>
    <Head title="إضافة تاجر" />

    <AppLayout
        title="إضافة تاجر"
        :breadcrumbs="formBreadcrumbs('التجار', route('traders.index'), 'إضافة تاجر')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تسجيل تاجر جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <ContactForm
                        :form="form"
                        type="trader"
                        :cancel-route="route('traders.index')"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
