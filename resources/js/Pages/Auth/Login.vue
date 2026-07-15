<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import { onMounted } from 'vue'

import LoginForm from '@/Components/LoginForm.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'

const REMEMBER_EMAIL_KEY = 'alfarid.remembered_email'

defineProps<{
    canResetPassword?: boolean
    status?: string
}>()

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

onMounted(() => {
    const saved = localStorage.getItem(REMEMBER_EMAIL_KEY)
    if (saved) {
        form.email = saved
        form.remember = true
    }
})

const submit = () => {
    if (form.remember) {
        localStorage.setItem(REMEMBER_EMAIL_KEY, form.email)
    } else {
        localStorage.removeItem(REMEMBER_EMAIL_KEY)
    }

    form.post(route('login'), {
        onFinish: () => {
            form.reset('password')
        },
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="تسجيل الدخول" />

        <LoginForm
            :can-reset-password="canResetPassword"
            :status="status"
            :processing="form.processing"
            :errors="form.errors"
            v-model:email="form.email"
            v-model:password="form.password"
            v-model:remember="form.remember"
            @submit="submit"
        />
    </GuestLayout>
</template>
