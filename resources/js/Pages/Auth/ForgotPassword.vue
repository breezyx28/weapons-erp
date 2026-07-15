<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { IconCircleCheck } from '@tabler/icons-vue'
import { computed } from 'vue'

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
    status?: string
}>()

const form = useForm({
    email: '',
})

const sent = computed(() => Boolean(props.status))

const submit = () => {
    form.post(route('password.email'), {
        preserveScroll: true,
    })
}
</script>

<template>
    <GuestLayout>
        <Head title="نسيت كلمة المرور" />

        <Card>
            <CardHeader>
                <CardTitle>نسيت كلمة المرور</CardTitle>
                <CardDescription>
                    {{
                        sent
                            ? 'تحقق من بريدك الإلكتروني لإكمال العملية.'
                            : 'أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور.'
                    }}
                </CardDescription>
            </CardHeader>
            <CardContent>
                <div
                    v-if="sent"
                    class="flex flex-col items-center gap-4 py-2 text-center"
                >
                    <div class="bg-primary/10 text-primary flex size-12 items-center justify-center rounded-full">
                        <IconCircleCheck class="size-6" />
                    </div>
                    <p class="text-sm font-medium text-primary">
                        {{ status }}
                    </p>
                    <p class="text-muted-foreground text-sm">
                        تحقق من البريد الوارد والرسائل غير المرغوبة. قد يستغرق وصول الرسالة بضع دقائق.
                    </p>
                    <Button variant="outline" class="w-full" as-child>
                        <Link :href="route('login')">العودة لتسجيل الدخول</Link>
                    </Button>
                </div>

                <form v-else @submit.prevent="submit">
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
                        <Field>
                            <Button type="submit" :disabled="form.processing" class="w-full">
                                {{ form.processing ? 'جاري الإرسال...' : 'إرسال رابط الاستعادة' }}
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
