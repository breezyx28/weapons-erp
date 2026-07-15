<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <div class="bg-muted flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
        <div class="flex w-full max-w-sm flex-col gap-6">
            <Link href="/" class="flex flex-col items-center gap-2 self-center font-medium">
                <div class="bg-primary text-primary-foreground flex size-10 items-center justify-center rounded-md">
                    <span class="text-lg font-bold">ف</span>
                </div>
                <span class="sr-only">الفريد</span>
            </Link>
            <slot />
        </div>
    </div>
</template>
