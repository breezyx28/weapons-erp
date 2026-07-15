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
    form.post(route('customers.store'))
}
</script>

<template>
    <Head title="إضافة عميل" />

    <AppLayout
        title="إضافة عميل"
        :breadcrumbs="formBreadcrumbs('العملاء', route('customers.index'), 'إضافة عميل')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تسجيل عميل جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <ContactForm
                        :form="form"
                        type="customer"
                        :cancel-route="route('customers.index')"
                        @submit="submit"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
