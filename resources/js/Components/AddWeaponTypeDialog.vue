<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'
import { IconPlus } from '@tabler/icons-vue'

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
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import { Textarea } from '@/Components/ui/textarea'

const emit = defineEmits<{
    created: [type: { id: number; name: string }]
}>()

const open = ref(false)
const name = ref('')
const description = ref('')
const error = ref('')
const processing = ref(false)

async function submit() {
    error.value = ''
    processing.value = true

    try {
        const { data } = await axios.post<{ id: number; name: string }>(route('weapon-types.store'), {
            name: name.value,
            description: description.value || undefined,
        })

        emit('created', data)
        name.value = ''
        description.value = ''
        open.value = false
    } catch (e: unknown) {
        if (axios.isAxiosError(e) && e.response?.data?.errors?.name?.[0]) {
            error.value = e.response.data.errors.name[0]
        } else {
            error.value = 'تعذر إضافة النوع. حاول مرة أخرى.'
        }
    } finally {
        processing.value = false
    }
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <Button type="button" variant="outline" size="sm">
                <IconPlus data-icon="inline-start" />
                نوع جديد
            </Button>
        </DialogTrigger>
        <DialogContent dir="rtl" class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>إضافة نوع سلاح</DialogTitle>
                <DialogDescription>أضف نوعاً جديداً إلى القائمة المحلية.</DialogDescription>
            </DialogHeader>
            <form @submit.prevent="submit">
                <FieldGroup>
                    <Field :data-invalid="!!error">
                        <FieldLabel for="weapon-type-name">اسم النوع *</FieldLabel>
                        <Input
                            id="weapon-type-name"
                            v-model="name"
                            placeholder="مثال: بندقية صيد"
                            required
                            :aria-invalid="!!error"
                        />
                        <p v-if="error" class="text-destructive text-sm">{{ error }}</p>
                    </Field>
                    <Field>
                        <FieldLabel for="weapon-type-description">الوصف</FieldLabel>
                        <Textarea
                            id="weapon-type-description"
                            v-model="description"
                            rows="2"
                            placeholder="وصف اختياري"
                        />
                    </Field>
                </FieldGroup>
                <DialogFooter class="mt-4 gap-2 sm:justify-start">
                    <Button type="submit" :disabled="processing">
                        {{ processing ? 'جاري الحفظ...' : 'حفظ' }}
                    </Button>
                    <Button type="button" variant="outline" @click="open = false">إلغاء</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
