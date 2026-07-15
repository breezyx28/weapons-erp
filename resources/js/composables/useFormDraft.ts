import { onMounted, watch } from 'vue'
import { toast } from 'vue-sonner'

import { useDraftReminders } from '@/composables/useDraftReminders'

type DraftForm = object

const INERTIA_META_KEYS = new Set([
    'errors',
    'processing',
    'progress',
    'wasSuccessful',
    'recentlySuccessful',
    'isDirty',
    'hasErrors',
    'data',
    'transform',
    'defaults',
    'reset',
    'clearErrors',
    'setError',
    'setData',
    'cancel',
    'submit',
    'get',
    'post',
    'put',
    'patch',
    'delete',
])

function getSerializableData(form: DraftForm, exclude: Set<string>): Record<string, unknown> {
    const data: Record<string, unknown> = {}

    for (const [key, value] of Object.entries(form as Record<string, unknown>)) {
        if (exclude.has(key) || INERTIA_META_KEYS.has(key)) {
            continue
        }
        if (typeof value === 'function') {
            continue
        }
        if (value instanceof File) {
            continue
        }
        data[key] = value
    }

    return data
}

export function useFormDraft(
    key: string,
    form: DraftForm,
    options?: {
        exclude?: string[]
        debounceMs?: number
    },
) {
    const storageKey = `guns:draft:${key}`
    const exclude = new Set(options?.exclude ?? ['document'])
    const debounceMs = options?.debounceMs ?? 500
    const { refresh: refreshReminders } = useDraftReminders()
    let saveTimer: ReturnType<typeof setTimeout> | null = null

    function saveDraft() {
        try {
            const payload = {
                ...getSerializableData(form, exclude),
                __draftMeta: { savedAt: new Date().toISOString() },
            }
            localStorage.setItem(storageKey, JSON.stringify(payload))
            refreshReminders()
        } catch {
            // ignore storage errors
        }
    }

    function clearDraft() {
        localStorage.removeItem(storageKey)
        refreshReminders()
    }

    function restoreDraft(): boolean {
        try {
            const raw = localStorage.getItem(storageKey)
            if (!raw) {
                return false
            }

            const data = JSON.parse(raw) as Record<string, unknown>
            for (const [field, value] of Object.entries(data)) {
                if (field === '__draftMeta' || exclude.has(field) || !(field in form)) {
                    continue
                }
                ;(form as Record<string, unknown>)[field] = value
            }

            return true
        } catch {
            return false
        }
    }

    onMounted(() => {
        refreshReminders()

        const params = new URLSearchParams(window.location.search)
        if (params.get('restoreDraft') !== '1') {
            return
        }

        if (restoreDraft()) {
            toast.success('تم استعادة المسودة بنجاح')
        }

        params.delete('restoreDraft')
        const query = params.toString()
        const nextUrl = query
            ? `${window.location.pathname}?${query}`
            : window.location.pathname
        window.history.replaceState({}, '', nextUrl)
    })

    watch(
        form,
        () => {
            if (saveTimer) {
                clearTimeout(saveTimer)
            }
            saveTimer = setTimeout(saveDraft, debounceMs)
        },
        { deep: true },
    )

    return { clearDraft, saveDraft, restoreDraft }
}
