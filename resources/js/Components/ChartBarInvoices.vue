<script setup lang="ts">
import { computed } from 'vue'
import { VisAxis, VisGroupedBar, VisXYContainer } from '@unovis/vue'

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
    ChartCrosshair,
    ChartTooltip,
    ChartTooltipContent,
    componentToString,
} from '@/Components/ui/chart'

const props = withDefaults(
    defineProps<{
        data?: Array<{ type: string; label: string; count: number }>
    }>(),
    {
        data: () => [],
    },
)

type Data = { type: string; label: string; count: number; index: number }

const chartData = computed((): Data[] =>
    props.data.map((item, index) => ({
        ...item,
        index,
    })),
)

const chartConfig = computed(() => {
    const config: ChartConfig = {}

    chartData.value.forEach((item, index) => {
        config[item.type] = {
            label: item.label,
            color: `var(--chart-${(index % 5) + 1})`,
        }
    })

    return config
})

const yDomain = computed((): [number, number | undefined] => {
    const max = Math.max(...chartData.value.map((item) => item.count), 0)

    return [0, max === 0 ? undefined : Math.ceil(max * 1.1)]
})
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>فواتير الشهر</CardTitle>
            <CardDescription>عدد الفواتير المؤكدة والمؤرشفة حسب النوع</CardDescription>
        </CardHeader>
        <CardContent>
            <ChartContainer :config="chartConfig" class="aspect-auto h-[250px] w-full">
                <VisXYContainer :data="chartData" :margin="{ left: -24 }" :y-domain="yDomain">
                    <VisGroupedBar
                        :x="(d: Data) => d.index"
                        :y="(d: Data) => d.count"
                        :color="(d: Data) => chartConfig[d.type]?.color ?? 'var(--chart-1)'"
                        :rounded-corners="10"
                    />
                    <VisAxis
                        type="x"
                        :x="(d: Data) => d.index"
                        :tick-line="false"
                        :domain-line="false"
                        :grid-line="false"
                        :num-ticks="chartData.length"
                        :tick-format="(index: number) => chartData[Math.round(index)]?.label ?? ''"
                        :tick-values="chartData.map((item) => item.index)"
                    />
                    <VisAxis type="y" :num-ticks="3" :tick-line="false" :domain-line="false" />
                    <ChartTooltip />
                    <ChartCrosshair
                        :template="
                            componentToString(chartConfig, ChartTooltipContent, { hideLabel: true })
                        "
                        color="#0000"
                    />
                </VisXYContainer>
            </ChartContainer>
        </CardContent>
    </Card>
</template>
