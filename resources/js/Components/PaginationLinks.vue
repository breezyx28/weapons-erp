<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

import { Button } from '@/Components/ui/button'

defineProps<{
    links: Array<{ url: string | null; label: string; active: boolean }>
}>()
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap gap-2">
        <Button
            v-for="link in links"
            :key="link.label"
            variant="outline"
            size="sm"
            :disabled="!link.url || link.active"
            as-child
        >
            <Link v-if="link.url" :href="link.url" v-html="link.label" />
            <span v-else v-html="link.label" />
        </Button>
    </div>
</template>
