<script setup lang="ts">
import { Field, FieldDescription, FieldLabel } from '@/Components/ui/field'
import { useField } from 'vee-validate'

const props = defineProps<{
    name: string
    label: string
    required?: boolean
}>()

const { errorMessage, meta } = useField(() => props.name)
</script>

<template>
    <Field :data-invalid="!!errorMessage && meta.touched">
        <FieldLabel :for="name">
            {{ label }}
            <span v-if="required" class="text-destructive">*</span>
        </FieldLabel>
        <slot :invalid="!!errorMessage && meta.touched" />
        <FieldDescription v-if="errorMessage && meta.touched" class="text-destructive">
            {{ errorMessage }}
        </FieldDescription>
    </Field>
</template>
