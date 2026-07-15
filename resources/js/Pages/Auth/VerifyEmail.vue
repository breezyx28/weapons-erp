<script setup lang="ts">
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{ status?: string }>();

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
</script>

<template>
    <GuestLayout>
        <Head title="تأكيد البريد الإلكتروني" />

        <div class="mb-4 text-sm text-muted-foreground">
            شكراً للتسجيل! قبل البدء، يرجى تأكيد بريدك الإلكتروني عبر الرابط الذي أرسلناه. إذا لم يصلك البريد، يمكنك طلب إرسال رابط جديد.
        </div>

        <div v-if="verificationLinkSent" class="text-primary mb-4 text-sm font-medium">
            تم إرسال رابط تأكيد جديد إلى بريدك الإلكتروني.
        </div>

        <form @submit.prevent="submit">
            <div class="mt-4 flex items-center justify-between">
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    إعادة إرسال رابط التأكيد
                </PrimaryButton>
                <Link :href="route('logout')" method="post" as="button" class="text-sm underline"> تسجيل الخروج </Link>
            </div>
        </form>
    </GuestLayout>
</template>
