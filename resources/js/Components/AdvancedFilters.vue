<script setup lang="ts">
import { ref } from 'vue'
import { IconChevronDown, IconFilter } from '@tabler/icons-vue'

import { Button } from '@/Components/ui/button'
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/Components/ui/tooltip'
import { cn } from '@/lib/utils'

defineProps<{
    tooltip?: string
}>()

const open = ref(false)
</script>

<template>
    <TooltipProvider>
        <div class="flex flex-col gap-3">
            <div class="flex items-center gap-2">
                <Tooltip v-if="tooltip">
                    <TooltipTrigger as-child>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            @click="open = !open"
                        >
                            <IconFilter data-icon="inline-start" />
                            فلاتر متقدمة
                            <IconChevronDown
                                :class="cn('size-4 transition-transform', open && 'rotate-180')"
                            />
                        </Button>
                    </TooltipTrigger>
                    <TooltipContent>{{ tooltip }}</TooltipContent>
                </Tooltip>
                <Button
                    v-else
                    type="button"
                    variant="outline"
                    size="sm"
                    @click="open = !open"
                >
                    <IconFilter data-icon="inline-start" />
                    فلاتر متقدمة
                    <IconChevronDown
                        :class="cn('size-4 transition-transform', open && 'rotate-180')"
                    />
                </Button>
                <slot name="toolbar" />
            </div>
            <div
                v-show="open"
                class="grid gap-4 rounded-lg border p-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <slot />
            </div>
        </div>
    </TooltipProvider>
</template>
