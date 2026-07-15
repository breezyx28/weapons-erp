export type PageBreadcrumb = {
    label: string
    href?: string
}

export const dashboardBreadcrumb: PageBreadcrumb = {
    label: 'لوحة التحكم',
    href: route('dashboard'),
}

export function formBreadcrumbs(
    indexLabel: string,
    indexHref: string,
    currentLabel: string,
): PageBreadcrumb[] {
    return [
        dashboardBreadcrumb,
        { label: indexLabel, href: indexHref },
        { label: currentLabel },
    ]
}
