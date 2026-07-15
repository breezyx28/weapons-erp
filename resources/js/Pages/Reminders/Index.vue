<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { IconClipboardList, IconRestore, IconTrash } from '@tabler/icons-vue'
import { onMounted } from 'vue'

import { useDraftReminders } from '@/composables/useDraftReminders'
import { formatDraftSavedAt } from '@/lib/draftReminders'
import { dashboardBreadcrumb } from '@/lib/breadcrumbs'
import { Button } from '@/Components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card'
import AppLayout from '@/Layouts/AppLayout.vue'

const { reminders, count, refresh, dismiss, dismissAll } = useDraftReminders()

onMounted(refresh)

function restoreReminder(restoreUrl: string) {
    router.visit(restoreUrl)
}
</script>

<template>
    <Head title="التذكيرات" />

    <AppLayout
        title="التذكيرات"
        :breadcrumbs="[dashboardBreadcrumb, { label: 'التذكيرات' }]"
    >
        <div class="px-4 py-4 lg:px-6 md:py-6">
            <Card class="mx-auto max-w-3xl">
                <CardHeader class="flex flex-row items-start justify-between gap-4">
                    <div>
                        <CardTitle class="flex items-center gap-2">
                            <IconClipboardList class="size-5" />
                            التذكيرات
                            <span
                                v-if="count > 0"
                                class="bg-primary text-primary-foreground inline-flex size-6 items-center justify-center rounded-full text-xs font-medium"
                            >
                                {{ count > 9 ? '9+' : count }}
                            </span>
                        </CardTitle>
                        <CardDescription>
                            مسودات النماذج غير المحفوظة من جلسات سابقة
                        </CardDescription>
                    </div>
                    <Button
                        v-if="count > 0"
                        variant="outline"
                        size="sm"
                        @click="dismissAll"
                    >
                        <IconTrash data-icon="inline-start" />
                        تجاهل الكل
                    </Button>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="reminders.length === 0"
                        class="text-muted-foreground flex flex-col items-center gap-2 py-12 text-center"
                    >
                        <IconClipboardList class="size-10 opacity-40" />
                        <p class="text-sm">لا توجد تذكيرات حالياً</p>
                    </div>
                    <ul v-else class="divide-y">
                        <li
                            v-for="reminder in reminders"
                            :key="reminder.key"
                            class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div class="min-w-0 flex-1">
                                <p class="font-medium">{{ reminder.title }}</p>
                                <p class="text-muted-foreground text-sm">{{ reminder.description }}</p>
                                <p v-if="reminder.preview !== '—'" class="text-muted-foreground mt-1 truncate text-xs">
                                    {{ reminder.preview }}
                                </p>
                                <p v-if="reminder.savedAt" class="text-muted-foreground mt-1 text-xs">
                                    {{ formatDraftSavedAt(reminder.savedAt) }}
                                </p>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <Button size="sm" @click="restoreReminder(reminder.restoreUrl)">
                                    <IconRestore data-icon="inline-start" />
                                    استعادة
                                </Button>
                                <Button variant="outline" size="sm" @click="dismiss(reminder.key)">
                                    تجاهل
                                </Button>
                            </div>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
