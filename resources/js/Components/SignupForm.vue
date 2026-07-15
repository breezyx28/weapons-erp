<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { Link } from '@inertiajs/vue3'

import { cn } from '@/lib/utils'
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

const props = defineProps<{
    class?: HTMLAttributes['class']
}>()
</script>

<template>
    <div :class="cn('flex flex-col gap-6', props.class)">
        <Card>
            <CardHeader>
                <CardTitle>إنشاء حساب</CardTitle>
                <CardDescription>
                    أدخل بياناتك لإنشاء حساب جديد
                </CardDescription>
            </CardHeader>
            <CardContent>
                <form>
                    <FieldGroup>
                        <Field>
                            <FieldLabel for="name"> الاسم الكامل </FieldLabel>
                            <Input id="name" type="text" placeholder="محمد أحمد" required />
                        </Field>
                        <Field>
                            <FieldLabel for="email"> البريد الإلكتروني </FieldLabel>
                            <Input
                                id="email"
                                type="email"
                                placeholder="name@example.com"
                                required
                            />
                            <FieldDescription>
                                لن نشارك بريدك الإلكتروني مع أي طرف آخر.
                            </FieldDescription>
                        </Field>
                        <Field>
                            <FieldLabel for="password"> كلمة المرور </FieldLabel>
                            <Input id="password" type="password" required />
                            <FieldDescription>يجب أن تكون 8 أحرف على الأقل.</FieldDescription>
                        </Field>
                        <Field>
                            <FieldLabel for="confirm-password"> تأكيد كلمة المرور </FieldLabel>
                            <Input id="confirm-password" type="password" required />
                            <FieldDescription>يرجى تأكيد كلمة المرور.</FieldDescription>
                        </Field>
                        <FieldGroup>
                            <Field>
                                <Button type="submit" class="w-full"> إنشاء الحساب </Button>
                                <FieldDescription class="text-center">
                                    لديك حساب بالفعل؟
                                    <Link :href="route('login')" class="underline underline-offset-4">
                                        تسجيل الدخول
                                    </Link>
                                </FieldDescription>
                            </Field>
                        </FieldGroup>
                    </FieldGroup>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
