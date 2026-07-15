<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'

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

const form = useForm({
    password: '',
})

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => {
            form.reset()
        },
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="تأكيد كلمة المرور" />

        <Card>
            <CardHeader>
                <CardTitle>تأكيد كلمة المرور</CardTitle>
                <CardDescription>
                    هذه منطقة آمنة من التطبيق. يرجى تأكيد كلمة المرور قبل المتابعة.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit">
                    <FieldGroup>
                        <Field :data-invalid="!!form.errors.password">
                            <FieldLabel for="password">كلمة المرور</FieldLabel>
                            <Input
                                id="password"
                                v-model="form.password"
                                type="password"
                                required
                                autofocus
                                autocomplete="current-password"
                                :aria-invalid="!!form.errors.password"
                            />
                            <FieldDescription v-if="form.errors.password" class="text-destructive">
                                {{ form.errors.password }}
                            </FieldDescription>
                        </Field>
                        <Field>
                            <Button type="submit" :disabled="form.processing" class="w-full">
                                {{ form.processing ? 'جاري التأكيد...' : 'تأكيد' }}
                            </Button>
                        </Field>
                    </FieldGroup>
                </form>
            </CardContent>
        </Card>
    </GuestLayout>
</template>
