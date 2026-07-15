<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

import ContactForm from '@/Components/ContactForm.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps<{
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
}>()

const form = useForm({
    name: props.trader.name,
    phone: props.trader.phone ?? '',
    national_id: props.trader.national_id ?? '',
    address: props.trader.address ?? '',
    city: props.trader.city ?? '',
    email: props.trader.email ?? '',
    notes: props.trader.notes ?? '',
    is_active: props.trader.is_active,
})

const submit = () => {
    form.put(route('traders.update', props.trader.id))
}
</script>

<template>
    <Head :title="`تعديل ${trader.name}`" />

    <AppLayout
        :title="`تعديل ${trader.name}`"
        :breadcrumbs="formBreadcrumbs('التجار', route('traders.index'), `تعديل ${trader.name}`)"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل بيانات التاجر</CardTitle>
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
