export const DRAFT_PREFIX = 'guns:draft:'

export type DraftReminder = {
    key: string
    title: string
    description: string
    url: string
    restoreUrl: string
    savedAt: string | null
    preview: string
}

const DRAFT_META: Record<string, { title: string; description: string; routeName: string }> = {
    'weapons.create': {
        title: 'إضافة سلاح',
        description: 'مسودة غير محفوظة من جلسة سابقة',
        routeName: 'weapons.create',
    },
    'invoices.create': {
        title: 'فاتورة جديدة',
        description: 'مسودة غير محفوظة من جلسة سابقة',
        routeName: 'invoices.create',
    },
    'certificates.create': {
        title: 'إضافة تصديق',
        description: 'مسودة غير محفوظة من جلسة سابقة',
        routeName: 'certificates.create',
    },
}

function buildPreview(data: Record<string, unknown>): string {
    const parts: string[] = []

    for (const [field, value] of Object.entries(data)) {
        if (field === '__draftMeta') {
            continue
        }
        if (value == null || value === '') {
            continue
        }
        if (Array.isArray(value) && value.length === 0) {
            continue
        }

        const text =
            typeof value === 'object'
                ? JSON.stringify(value).slice(0, 48)
                : String(value).slice(0, 48)

        parts.push(text)
        if (parts.length >= 2) {
            break
        }
    }

    return parts.join(' · ') || '—'
}

export function scanDraftReminders(): DraftReminder[] {
    const results: DraftReminder[] = []

    for (let index = 0; index < localStorage.length; index++) {
        const storageKey = localStorage.key(index)
        if (!storageKey?.startsWith(DRAFT_PREFIX)) {
            continue
        }

        const key = storageKey.slice(DRAFT_PREFIX.length)
        const meta = DRAFT_META[key]
        if (!meta) {
            continue
        }

        try {
            const raw = localStorage.getItem(storageKey)
            if (!raw) {
                continue
            }

            const data = JSON.parse(raw) as Record<string, unknown>
            const draftMeta = data.__draftMeta as { savedAt?: string } | undefined
            const url = route(meta.routeName)

            results.push({
                key,
                title: meta.title,
                description: meta.description,
                url,
                restoreUrl: `${url}${url.includes('?') ? '&' : '?'}restoreDraft=1`,
                savedAt: draftMeta?.savedAt ?? null,
                preview: buildPreview(data),
            })
        } catch {
            // ignore invalid entries
        }
    }

    return results.sort((a, b) => (b.savedAt ?? '').localeCompare(a.savedAt ?? ''))
}

export function dismissDraftReminder(key: string): void {
    localStorage.removeItem(`${DRAFT_PREFIX}${key}`)
}

export function formatDraftSavedAt(savedAt: string | null): string {
    if (!savedAt) {
        return ''
    }

    const date = new Date(savedAt)
    if (Number.isNaN(date.getTime())) {
        return ''
    }

    const diffMs = date.getTime() - Date.now()
    const diffMinutes = Math.round(diffMs / 60_000)
    const rtf = new Intl.RelativeTimeFormat('ar', { numeric: 'auto' })

    if (Math.abs(diffMinutes) < 60) {
        return rtf.format(diffMinutes, 'minute')
    }

    const diffHours = Math.round(diffMinutes / 60)
    if (Math.abs(diffHours) < 24) {
        return rtf.format(diffHours, 'hour')
    }

    const diffDays = Math.round(diffHours / 24)
    return rtf.format(diffDays, 'day')
}
