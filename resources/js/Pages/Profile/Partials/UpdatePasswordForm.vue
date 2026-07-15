<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
        },
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation')
            }
            if (form.errors.current_password) {
                form.reset('current_password')
            }
        },
    })
}
</script>

<template>
    <section>
        <header class="mb-6">
            <h2 class="text-lg font-medium">تغيير كلمة المرور</h2>
            <p class="text-muted-foreground mt-1 text-sm">
                تأكد من استخدام كلمة مرور طويلة وعشوائية للحفاظ على أمان حسابك.
            </p>
        </header>

        <form @submit.prevent="updatePassword">
            <FieldGroup>
                <Field :data-invalid="!!form.errors.current_password">
                    <FieldLabel for="current_password">كلمة المرور الحالية</FieldLabel>
                    <Input
                        id="current_password"
                        v-model="form.current_password"
                        type="password"
                        autocomplete="current-password"
                        :aria-invalid="!!form.errors.current_password"
                    />
                    <FieldDescription v-if="form.errors.current_password" class="text-destructive">
                        {{ form.errors.current_password }}
                    </FieldDescription>
                </Field>

                <Field :data-invalid="!!form.errors.password">
                    <FieldLabel for="password">كلمة المرور الجديدة</FieldLabel>
                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="new-password"
                        :aria-invalid="!!form.errors.password"
                    />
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
