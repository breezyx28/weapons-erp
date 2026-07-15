const CURRENCY_SUFFIX = 'ج.س'

export function formatCurrency(amount: number | string | null | undefined): string {
    const value = Number(amount ?? 0)
    return `${value.toLocaleString('ar-SD', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ${CURRENCY_SUFFIX}`
}

export function formatCurrencyCompact(amount: number | string | null | undefined): string {
    const value = Number(amount ?? 0)
    return `${value.toLocaleString('ar-SD', { maximumFractionDigits: 0 })} ${CURRENCY_SUFFIX}`
}
