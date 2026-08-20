<script setup lang="ts">
import { computed, ref } from 'vue'
import { VisArea, VisAxis, VisLine, VisXYContainer } from '@unovis/vue'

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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'

const props = withDefaults(
    defineProps<{
        data?: Array<{ date: string; expenses: number }>
        title?: string
        description?: string
        showRangeSelect?: boolean
    }>(),
    {
        data: () => [],
        title: 'المنصرفات',
        description: 'إجمالي المنصرفات خلال الفترة المحددة',
        showRangeSelect: true,
    },
)

type Data = { date: Date; expenses: number }

const parsedData = computed((): Data[] =>
    props.data.map((item) => ({
        date: new Date(item.date),
        expenses: item.expenses,
    })),
)

const chartConfig = {
    expenses: {
        label: 'المنصرفات',
        color: 'var(--chart-2)',
    },
} satisfies ChartConfig

const svgDefs = `
  <linearGradient id="fillExpenses" x1="0" y1="0" x2="0" y2="1">
    <stop
      offset="5%"
      stop-color="var(--color-expenses)"
      stop-opacity="0.8"
    />
    <stop
      offset="95%"
      stop-color="var(--color-expenses)"
      stop-opacity="0.1"
    />
  </linearGradient>
`

const timeRange = ref('90d')

const filterRange = computed(() => {
    if (!props.showRangeSelect) {
        return parsedData.value
    }

    const days = timeRange.value === '7d' ? 7 : timeRange.value === '30d' ? 30 : 90
    const cutoff = new Date()
    cutoff.setDate(cutoff.getDate() - days + 1)
    cutoff.setHours(0, 0, 0, 0)

    return parsedData.value.filter((item) => item.date >= cutoff)
})

const yDomain = computed((): [number, number] => {
    const max = Math.max(...filterRange.value.map((item) => item.expenses), 0)
    const ceiling = max === 0 ? 1000 : Math.ceil(max * 1.1)

    return [0, ceiling]
})

function formatDate(value: number | Date) {
    return new Date(value).toLocaleDateString('ar-SD', {
        month: 'short',
        day: 'numeric',
        year: props.showRangeSelect ? undefined : 'numeric',
    })
}
</script>

<template>
    <Card class="pt-0">
        <CardHeader class="flex items-center gap-2 space-y-0 border-b py-5 sm:flex-row">
            <div class="grid flex-1 gap-1">
                <CardTitle>{{ title }}</CardTitle>
                <CardDescription>{{ description }}</CardDescription>
            </div>
            <Select v-if="showRangeSelect" v-model="timeRange">
                <SelectTrigger
                    class="hidden w-[160px] rounded-lg sm:ms-auto sm:flex"
                    aria-label="اختر الفترة"
                >
                    <SelectValue placeholder="آخر 90 يوماً" />
                </SelectTrigger>
                <SelectContent class="rounded-xl">
                    <SelectItem value="90d" class="rounded-lg"> آخر 90 يوماً </SelectItem>
                    <SelectItem value="30d" class="rounded-lg"> آخر 30 يوماً </SelectItem>
                    <SelectItem value="7d" class="rounded-lg"> آخر 7 أيام </SelectItem>
                </SelectContent>
            </Select>
        </CardHeader>
        <CardContent class="px-2 pt-4 sm:px-6 sm:pt-6 pb-4">
            <ChartContainer :config="chartConfig" class="aspect-auto h-[250px] w-full" :cursor="false">
                <VisXYContainer
                    :data="filterRange"
                    :svg-defs="svgDefs"
                    :margin="{ left: -40 }"
                    :y-domain="yDomain"
                >
                    <VisArea
                        :x="(d: Data) => d.date"
                        :y="(d: Data) => d.expenses"
                        color="url(#fillExpenses)"
                        :opacity="0.6"
                    />
                    <VisLine
                        :x="(d: Data) => d.date"
                        :y="(d: Data) => d.expenses"
                        :color="chartConfig.expenses.color"
                        :line-width="2"
                    />
                    <VisAxis
                        type="x"
                        :x="(d: Data) => d.date"
                        :tick-line="false"
                        :domain-line="false"
                        :grid-line="false"
                        :num-ticks="6"
                        :tick-format="(d: number) => formatDate(d)"
                    />
                    <VisAxis type="y" :num-ticks="3" :tick-line="false" :domain-line="false" />
                    <ChartTooltip />
                    <ChartCrosshair
                        :template="
                            componentToString(chartConfig, ChartTooltipContent, {
                                labelFormatter: (d) => formatDate(d),
                            })
                        "
                        :color="chartConfig.expenses.color"
                    />
                </VisXYContainer>
            </ChartContainer>
        </CardContent>
    </Card>
</template>
