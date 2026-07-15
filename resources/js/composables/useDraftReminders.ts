import { computed, ref } from 'vue'

import {
    dismissDraftReminder,
    scanDraftReminders,
    type DraftReminder,
} from '@/lib/draftReminders'

const reminders = ref<DraftReminder[]>([])
let storageListenerBound = false

function bindStorageListener(refresh: () => void): void {
    if (storageListenerBound || typeof window === 'undefined') {
        return
    }

    storageListenerBound = true
    window.addEventListener('storage', refresh)
}

export function useDraftReminders() {
    function refresh(): void {
        reminders.value = scanDraftReminders()
    }

    bindStorageListener(refresh)

    function dismiss(key: string): void {
        dismissDraftReminder(key)
        refresh()
    }

    function dismissAll(): void {
        for (const reminder of reminders.value) {
            dismissDraftReminder(reminder.key)
        }
        refresh()
    }

    const count = computed(() => reminders.value.length)

    return {
        reminders,
        count,
        refresh,
        dismiss,
        dismissAll,
    }
}
