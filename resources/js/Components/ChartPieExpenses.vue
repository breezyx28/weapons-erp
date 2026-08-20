<script setup lang="ts">
import { computed } from 'vue'
import { Donut } from '@unovis/ts'
import { VisDonut, VisSingleContainer } from '@unovis/vue'

import type { ChartConfig } from '@/Components/ui/chart'
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/Components/ui/card'
import {
    ChartContainer,
    ChartLegendContent,
    ChartTooltip,
    ChartTooltipContent,
    componentToString,
} from '@/Components/ui/chart'

const props = withDefaults(
    defineProps<{
        data?: Array<{ category: string; label: string; total: number }>
        title?: string
        description?: string
    }>(),
    {
        data: () => [],
        title: 'المنصرفات حسب التصنيف',
        description: 'توزيع منصرفات الشهر الحالي',
    },
)

type Data = { category: string; label: string; total: number; fill: string }

const chartData = computed((): Data[] =>
    props.data.map((item, index) => ({
        ...item,
        fill: `var(--chart-${(index % 5) + 1})`,
    })),
)

const chartConfig = computed(() => {
    const config: ChartConfig = {}

    chartData.value.forEach((item, index) => {
        config[item.category] = {
            label: item.label,
            color: `var(--chart-${(index % 5) + 1})`,
        }
    })

    return config
})
</script>

<template>
    <Card class="flex flex-col">
        <CardHeader class="items-center pb-0">
            <CardTitle>{{ title }}</CardTitle>
            <CardDescription>{{ description }}</CardDescription>
        </CardHeader>
        <CardContent class="flex-1 pb-0">
            <ChartContainer
                v-if="chartData.length"
                :config="chartConfig"
                class="mx-auto aspect-square max-h-[250px]"
            >
                <VisSingleContainer :data="chartData" :margin="{ top: 30, bottom: 30 }">
                    <VisDonut
                        :value="(d: Data) => d.total"
                        :color="(d: Data) => chartConfig[d.category]?.color"
                        :arc-width="30"
                    />
                    <ChartTooltip
                        :triggers="{
                            [Donut.selectors.segment]: componentToString(
                                chartConfig,
                                ChartTooltipContent,
                                { hideLabel: true },
                            )!,
                        }"
                    />
                </VisSingleContainer>
                <ChartLegendContent />
            </ChartContainer>
            <p v-else class="text-muted-foreground py-12 text-center text-sm">
                لا توجد منصرفات هذا الشهر
            </p>
        </CardContent>
    </Card>
</template>
