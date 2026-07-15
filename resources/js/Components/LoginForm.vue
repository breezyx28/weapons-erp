<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { Link } from '@inertiajs/vue3'
import { IconCircleCheck } from '@tabler/icons-vue'
import { computed } from 'vue'

import { cn } from '@/lib/utils'
import { Button } from '@/Components/ui/button'
import { Checkbox } from '@/Components/ui/checkbox'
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

const props = defineProps<{
    class?: HTMLAttributes['class']
    canResetPassword?: boolean
    status?: string
    processing?: boolean
    errors?: Record<string, string>
    email?: string
    password?: string
    remember?: boolean
}>()

const emit = defineEmits<{
    submit: []
    'update:email': [value: string]
    'update:password': [value: string]
    'update:remember': [value: boolean]
}>()

const isPasswordResetSuccess = computed(() =>
    Boolean(props.status?.includes('تم إعادة تعيين')),
)
</script>

<template>
    <div :class="cn('flex flex-col gap-6', props.class)">
        <Card>
            <CardHeader>
                <CardTitle>تسجيل الدخول</CardTitle>
                <CardDescription> أدخل بياناتك للوصول إلى لوحة التحكم </CardDescription>
            </CardHeader>
            <CardContent>
                <div
                    v-if="status && isPasswordResetSuccess"
                    class="bg-primary/10 text-primary mb-4 flex items-start gap-3 rounded-lg border border-primary/20 p-3 text-sm"
                >
                    <IconCircleCheck class="mt-0.5 size-4 shrink-0" />
                    <span>{{ status }}</span>
                </div>
                <div v-else-if="status" class="mb-4 text-sm font-medium text-primary">
                    {{ status }}
                </div>
                <form @submit.prevent="emit('submit')">
                    <FieldGroup>
                        <Field :data-invalid="!!errors?.email">
                            <FieldLabel for="email"> البريد الإلكتروني </FieldLabel>
                            <Input
                                id="email"
                                type="email"
                                placeholder="name@example.com"
                                required
                                autofocus
                                autocomplete="username"
                                :model-value="email"
                                :aria-invalid="!!errors?.email"
                                @update:model-value="emit('update:email', $event as string)"
                            />
                            <FieldDescription v-if="errors?.email" class="text-destructive">
                                {{ errors.email }}
                            </FieldDescription>
                        </Field>
                        <Field :data-invalid="!!errors?.password">
                            <div class="flex items-center">
                                <FieldLabel for="password"> كلمة المرور </FieldLabel>
                                <Link
                                    v-if="canResetPassword"
                                    :href="route('password.request')"
                                    class="ms-auto inline-block text-sm underline-offset-4 hover:underline"
                                >
                                    نسيت كلمة المرور؟
                                </Link>
                            </div>
                            <Input
                                id="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                :model-value="password"
                                :aria-invalid="!!errors?.password"
                                @update:model-value="emit('update:password', $event as string)"
                            />
                            <FieldDescription v-if="errors?.password" class="text-destructive">
                                {{ errors.password }}
                            </FieldDescription>
                        </Field>
                        <Field orientation="horizontal">
                            <Checkbox
                                id="remember"
                                :checked="remember"
                                @update:checked="emit('update:remember', $event as boolean)"
                            />
                            <FieldLabel for="remember" class="font-normal">
                                تذكرني
                            </FieldLabel>
                        </Field>
                        <Field>
                            <Button type="submit" :disabled="processing" class="w-full">
                                {{ processing ? 'جاري الدخول...' : 'تسجيل الدخول' }}
                            </Button>
                        </Field>
                    </FieldGroup>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
