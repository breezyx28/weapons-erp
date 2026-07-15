<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { Checkbox } from '@/Components/ui/checkbox'
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'
import { formBreadcrumbs } from '@/lib/breadcrumbs'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps<{
    roles: string[]
}>()

const form = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'user',
    is_active: true,
})

const submit = () => {
    form.post(route('users.store'))
}
</script>

<template>
    <Head title="إضافة مستخدم" />

    <AppLayout
        title="إضافة مستخدم"
        :breadcrumbs="formBreadcrumbs('المستخدمون', route('users.index'), 'إضافة مستخدم')"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>إنشاء مستخدم جديد</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit">
                        <FieldGroup>
                            <Field>
                                <FieldLabel for="name">الاسم *</FieldLabel>
                                <Input id="name" v-model="form.name" required />
                                <p v-if="form.errors.name" class="text-destructive text-sm">{{ form.errors.name }}</p>
                            </Field>
                            <Field>
                                <FieldLabel for="username">اسم المستخدم *</FieldLabel>
                                <Input id="username" v-model="form.username" required />
                                <p v-if="form.errors.username" class="text-destructive text-sm">
                                    {{ form.errors.username }}
                                </p>
                            </Field>
                            <Field>
                                <FieldLabel for="email">البريد الإلكتروني</FieldLabel>
                                <Input id="email" v-model="form.email" type="email" />
                            </Field>
                            <Field>
                                <FieldLabel for="password">كلمة المرور *</FieldLabel>
                                <Input id="password" v-model="form.password" type="password" required />
                                <p v-if="form.errors.password" class="text-destructive text-sm">
                                    {{ form.errors.password }}
                                </p>
                            </Field>
                            <Field>
                                <FieldLabel for="password_confirmation">تأكيد كلمة المرور *</FieldLabel>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    required
                                />
                            </Field>
                            <Field>
                                <FieldLabel>الدور *</FieldLabel>
                                <Select v-model="form.role">
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="admin">مدير النظام</SelectItem>
                                        <SelectItem value="user">مستخدم</SelectItem>
                                    </SelectContent>
                                </Select>
                            </Field>
                            <Field orientation="horizontal">
                                <Checkbox id="is_active" :checked="form.is_active" @update:checked="form.is_active = $event as boolean" />
                                <FieldLabel for="is_active">نشط</FieldLabel>
                            </Field>
                            <div class="flex gap-2">
                                <Button type="submit" :disabled="form.processing"> حفظ </Button>
                                <Button variant="outline" type="button" as-child>
                                    <Link :href="route('users.index')"> إلغاء </Link>
                                </Button>
                            </div>
                        </FieldGroup>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
