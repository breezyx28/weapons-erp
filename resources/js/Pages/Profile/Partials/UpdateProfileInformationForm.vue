<script setup lang="ts">
import { Link, useForm, usePage } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'

defineProps<{
    mustVerifyEmail?: boolean
    status?: string
}>()

const user = usePage().props.auth.user!

const form = useForm({
    name: user?.name ?? '',
    email: user?.email ?? '',
})
</script>

<template>
    <section>
        <header class="mb-6">
            <h2 class="text-lg font-medium">معلومات الملف الشخصي</h2>
            <p class="text-muted-foreground mt-1 text-sm">
                تحديث معلومات حسابك وعنوان بريدك الإلكتروني.
            </p>
        </header>

        <form @submit.prevent="form.patch(route('profile.update'))">
            <FieldGroup>
                <Field :data-invalid="!!form.errors.name">
                    <FieldLabel for="name">الاسم</FieldLabel>
                    <Input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        :aria-invalid="!!form.errors.name"
                    />
                    <FieldDescription v-if="form.errors.name" class="text-destructive">
                        {{ form.errors.name }}
                    </FieldDescription>
                </Field>

                <Field :data-invalid="!!form.errors.email">
                    <FieldLabel for="email">البريد الإلكتروني</FieldLabel>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="username"
                        :aria-invalid="!!form.errors.email"
                    />
                    <FieldDescription v-if="form.errors.email" class="text-destructive">
                        {{ form.errors.email }}
                    </FieldDescription>
                </Field>

                <div v-if="mustVerifyEmail && user.email_verified_at === null">
                    <p class="text-sm">
                        بريدك الإلكتروني غير مؤكد.
                        <Link
                            :href="route('verification.send')"
                            method="post"
                            as="button"
                            class="text-primary underline-offset-4 hover:underline"
                        >
                            انقر هنا لإعادة إرسال رسالة التأكيد.
                        </Link>
                    </p>
                    <div
                        v-show="status === 'verification-link-sent'"
                        class="mt-2 text-sm font-medium text-primary"
                    >
                        تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">حفظ</Button>
                    <p v-if="form.recentlySuccessful" class="text-muted-foreground text-sm">
                        تم الحفظ.
                    </p>
                </div>
            </FieldGroup>
        </form>
    </section>
</template>
