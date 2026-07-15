import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

export function useTableSort(
    routeName: string,
    getParams: () => Record<string, string | undefined>,
    defaults: { sort?: string; direction?: 'asc' | 'desc' } = {},
) {
    const sort = ref(defaults.sort ?? 'created_at')
    const direction = ref<'asc' | 'desc'>(defaults.direction ?? 'desc')

    function onSort(column: string, nextDirection: 'asc' | 'desc') {
        sort.value = column
        direction.value = nextDirection
        router.get(
            route(routeName),
            {
                ...getParams(),
                sort: column,
                direction: nextDirection,
            },
            { preserveState: true, replace: true },
        )
    }

    return { sort, direction, onSort }
}
