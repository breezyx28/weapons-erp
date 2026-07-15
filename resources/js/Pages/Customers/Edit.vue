<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import ContactForm from '@/Components/ContactForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
    customer: {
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
}>()

const form = useForm({
    name: props.customer.name,
    phone: props.customer.phone ?? '',
    national_id: props.customer.national_id ?? '',
    address: props.customer.address ?? '',
    city: props.customer.city ?? '',
    email: props.customer.email ?? '',
    notes: props.customer.notes ?? '',
    is_active: props.customer.is_active,
})

const submit = () => {
    form.put(route('customers.update', props.customer.id))
}
</script>

<template>
    <Head :title="`تعديل ${customer.name}`" />

    <AppLayout
        :title="`تعديل ${customer.name}`"
        :breadcrumbs="formBreadcrumbs('العملاء', route('customers.index'), `تعديل ${customer.name}`)"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل بيانات العميل</CardTitle>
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
