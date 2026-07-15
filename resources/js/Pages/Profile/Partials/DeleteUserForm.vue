<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

import { Button } from '@/Components/ui/button'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/Components/ui/dialog'
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'

const open = ref(false)

const form = useForm({
    password: '',
})

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false
        },
        onFinish: () => {
            form.reset()
        },
    })
}
</script>

<template>
    <section class="flex flex-col gap-4">
        <header>
            <h2 class="text-lg font-medium">حذف الحساب</h2>
            <p class="text-muted-foreground mt-1 text-sm">
                بمجرد حذف حسابك، سيتم حذف جميع بياناته وموارده نهائياً. يرجى تحميل أي
                بيانات ترغب في الاحتفاظ بها قبل الحذف.
            </p>
        </header>

        <Dialog v-model:open="open">
            <DialogTrigger as-child>
                <Button variant="destructive">حذف الحساب</Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>هل أنت متأكد من حذف حسابك؟</DialogTitle>
                    <DialogDescription>
                        بمجرد حذف حسابك، سيتم حذف جميع بياناته نهائياً. يرجى إدخال كلمة
                        المرور لتأكيد الحذف.
                    </DialogDescription>
                </DialogHeader>
                <form @submit.prevent="deleteUser">
                    <FieldGroup>
                        <Field :data-invalid="!!form.errors.password">
                            <FieldLabel for="delete-password" class="sr-only">
                                كلمة المرور
                            </FieldLabel>
                            <Input
                                id="delete-password"
                                v-model="form.password"
                                type="password"
                                placeholder="كلمة المرور"
                                autocomplete="current-password"
                                :aria-invalid="!!form.errors.password"
                                @keyup.enter="deleteUser"
                            />
                            <FieldDescription v-if="form.errors.password" class="text-destructive">
                                {{ form.errors.password }}
                            </FieldDescription>
                        </Field>
                    </FieldGroup>
                    <DialogFooter class="mt-4 gap-2 sm:gap-0">
                        <Button type="button" variant="outline" @click="open = false">
                            إلغاء
                        </Button>
                        <Button type="submit" variant="destructive" :disabled="form.processing">
                            {{ form.processing ? 'جاري الحذف...' : 'حذف الحساب' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </section>
</template>
