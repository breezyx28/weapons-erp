<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { dashboardBreadcrumb } from '@/lib/breadcrumbs';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();
</script>

<template>
    <Head title="الملف الشخصي" />

    <AppLayout
        title="الملف الشخصي"
        :breadcrumbs="[dashboardBreadcrumb, { label: 'الملف الشخصي' }]"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <div class="mx-auto max-w-3xl space-y-6">
                <div class="bg-card rounded-lg border p-6 shadow-sm">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-card rounded-lg border p-6 shadow-sm">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-card rounded-lg border p-6 shadow-sm">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
