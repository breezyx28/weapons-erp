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

const props = defineProps<{
    user: {
        id: number
        name: string
        username: string
        email: string | null
        is_active: boolean
        role: string
    }
    roles: string[]
}>()

const form = useForm({
    name: props.user.name,
    username: props.user.username,
    email: props.user.email ?? '',
    password: '',
    password_confirmation: '',
    role: props.user.role,
    is_active: props.user.is_active,
})

const submit = () => {
    form.put(route('users.update', props.user.id))
}
</script>

<template>
    <Head title="تعديل مستخدم" />

    <AppLayout
        title="تعديل مستخدم"
        :breadcrumbs="formBreadcrumbs('المستخدمون', route('users.index'), `تعديل ${user.name}`)"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-2xl">
                <CardHeader>
                    <CardTitle>تعديل {{ user.name }}</CardTitle>
                </CardHeader>
                <CardContent>
                    <form @submit.prevent="submit">
                        <FieldGroup>
                            <Field>
                                <FieldLabel for="name">الاسم *</FieldLabel>
                                <Input id="name" v-model="form.name" required />
                            </Field>
                            <Field>
                                <FieldLabel for="username">اسم المستخدم *</FieldLabel>
                                <Input id="username" v-model="form.username" required />
                            </Field>
                            <Field>
                                <FieldLabel for="email">البريد الإلكتروني</FieldLabel>
                                <Input id="email" v-model="form.email" type="email" />
                            </Field>
                            <Field>
                                <FieldLabel for="password">كلمة مرور جديدة</FieldLabel>
                                <Input id="password" v-model="form.password" type="password" />
                                <p class="text-muted-foreground text-sm">اتركها فارغة إذا لم ترد التغيير</p>
                            </Field>
                            <Field>
                                <FieldLabel for="password_confirmation">تأكيد كلمة المرور</FieldLabel>
                                <Input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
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
