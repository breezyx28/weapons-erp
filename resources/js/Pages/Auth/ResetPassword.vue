<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card'
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import GuestLayout from '@/Layouts/GuestLayout.vue'

const props = defineProps<{
    email: string
    token: string
}>()

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
})

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation')
        },
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="إعادة تعيين كلمة المرور" />

        <Card>
            <CardHeader>
                <CardTitle>إعادة تعيين كلمة المرور</CardTitle>
                <CardDescription>أدخل كلمة المرور الجديدة أدناه.</CardDescription>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit">
                    <FieldGroup>
                        <Field :data-invalid="!!form.errors.email">
                            <FieldLabel for="email">البريد الإلكتروني</FieldLabel>
                            <Input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                autofocus
                                autocomplete="username"
                                :aria-invalid="!!form.errors.email"
                            />
                            <FieldDescription v-if="form.errors.email" class="text-destructive">
                                {{ form.errors.email }}
                            </FieldDescription>
                        </Field>
                        <Field :data-invalid="!!form.errors.password">
                            <FieldLabel for="password">كلمة المرور الجديدة</FieldLabel>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                autocomplete="new-password"
                                :aria-invalid="!!form.errors.password"
                            />
                            <FieldDescription class="text-muted-foreground">
                                يجب أن تكون 8 أحرف على الأقل.
                            </FieldDescription>
                            <FieldDescription v-if="form.errors.password" class="text-destructive">
                                {{ form.errors.password }}
                            </FieldDescription>
                        </Field>
                        <Field :data-invalid="!!form.errors.password_confirmation">
                            <FieldLabel for="password_confirmation">تأكيد كلمة المرور</FieldLabel>
                            <Input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                :aria-invalid="!!form.errors.password_confirmation"
                            />
                            <FieldDescription
                                v-if="form.errors.password_confirmation"
                                class="text-destructive"
                            >
                                {{ form.errors.password_confirmation }}
                            </FieldDescription>
                        </Field>
                        <Field>
                            <Button type="submit" :disabled="form.processing" class="w-full">
                                {{ form.processing ? 'جاري الحفظ...' : 'إعادة تعيين كلمة المرور' }}
                            </Button>
                        </Field>
                        <Field>
                            <Button variant="outline" type="button" class="w-full" as-child>
                                <Link :href="route('login')">العودة لتسجيل الدخول</Link>
                            </Button>
                        </Field>
                    </FieldGroup>
                </form>
            </CardContent>
        </Card>
    </GuestLayout>
</template>
