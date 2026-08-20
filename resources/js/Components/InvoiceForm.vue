<script setup lang="ts">
import InvoiceLineItems from '@/Components/InvoiceLineItems.vue'
import InvoiceTotals from '@/Components/InvoiceTotals.vue'
import InvoiceTypeSelector from '@/Components/InvoiceTypeSelector.vue'
import SearchableSelect from '@/Components/SearchableSelect.vue'
import { Link } from '@inertiajs/vue3'
import type { InertiaForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

import { Button } from '@/Components/ui/button'
import { Field, FieldGroup, FieldLabel } from '@/Components/ui/field'
import { Input } from '@/Components/ui/input'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Components/ui/select'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/Components/ui/tabs'
import { Textarea } from '@/Components/ui/textarea'

export interface InvoiceLine {
    weapon_id: string
    weapon_serial?: string
    description: string
    unit_price: number
    quantity: number
}

export interface InvoiceFormData {
    invoice_type: string
    invoice_date: string
    customer_id: string
    trader_id: string
    tax: number
    notes: string
    pdf_template: string
    payment_method: string
    lines: InvoiceLine[]
}

const props = withDefaults(
    defineProps<{
        form: InertiaForm<InvoiceFormData>
        types: Record<string, string>
        initialCustomerLabel?: string
        initialTraderLabel?: string
        cancelRoute: string
        pdfTemplates?: Record<string, string>
        paymentMethods?: Record<string, string>
    }>(),
    {
        initialCustomerLabel: '',
        initialTraderLabel: '',
        pdfTemplates: () => ({
            standard: 'قياسي',
            detailed: 'تفصيلي',
            compact: 'مختصر',
        }),
        paymentMethods: () => ({
            cash: 'نقداً',
            bank_transfer: 'تحويل بنكي',
            check: 'شيك',
            deferred: 'آجل',
        }),
    },
)

const emit = defineEmits<{ submit: [] }>()

const step = ref('type')
const steps = ['type', 'lines', 'review'] as const

const customerLabel = ref(props.initialCustomerLabel || '')
const traderLabel = ref(props.initialTraderLabel || '')

const subtotal = computed(() =>
    props.form.lines.reduce((sum, line) => sum + line.unit_price * line.quantity, 0),
)
const total = computed(() => subtotal.value + Number(props.form.tax || 0))

const recipientLabel = computed(() => {
    if (props.form.invoice_type === 'sale') {
        return customerLabel.value || '—'
    }
    return traderLabel.value || '—'
})

function onCustomerSelect(item: { id: number | string; label: string }) {
    customerLabel.value = item.label.split(' — ')[0] ?? item.label
}

function onTraderSelect(item: { id: number | string; label: string }) {
    traderLabel.value = item.label.split(' — ')[0] ?? item.label
}

function onCustomerClear() {
    customerLabel.value = ''
}

function onTraderClear() {
    traderLabel.value = ''
}

function addLine() {
    props.form.lines.push({
        weapon_id: '',
        description: '',
        unit_price: 0,
        quantity: 1,
    })
}

function removeLine(index: number) {
    props.form.lines.splice(index, 1)
}

function stepIndex(): number {
    return steps.indexOf(step.value as (typeof steps)[number])
}

function canProceedFromType(): boolean {
    if (!props.form.invoice_type || !props.form.invoice_date) {
        return false
    }
    if (props.form.invoice_type === 'sale') {
        return Boolean(props.form.customer_id)
    }
    if (props.form.invoice_type === 'receiving') {
        return Boolean(props.form.trader_id)
    }
    return true
}

function canProceedFromLines(): boolean {
    return props.form.lines.length > 0 && props.form.lines.every((line) => Boolean(line.weapon_id))
}

function nextStep() {
    const index = stepIndex()
    if (index < steps.length - 1) {
        step.value = steps[index + 1]
    }
}

function prevStep() {
    const index = stepIndex()
    if (index > 0) {
        step.value = steps[index - 1]
    }
}

if (props.form.lines.length === 0) {
    addLine()
}
</script>

<template>
    <form @submit.prevent="emit('submit')">
        <Tabs v-model="step" class="w-full">
            <TabsList class="grid w-full grid-cols-3">
                <TabsTrigger value="type">النوع والمستلم</TabsTrigger>
                <TabsTrigger value="lines">البنود</TabsTrigger>
                <TabsTrigger value="review">المراجعة</TabsTrigger>
            </TabsList>

            <TabsContent value="type">
                <FieldGroup class="pt-4">
                    <Field>
                        <FieldLabel>نوع الفاتورة *</FieldLabel>
                        <InvoiceTypeSelector v-model="form.invoice_type" :types="types" />
                    </Field>
                    <Field>
                        <FieldLabel for="invoice_date">تاريخ الفاتورة *</FieldLabel>
                        <Input id="invoice_date" v-model="form.invoice_date" type="date" required />
                    </Field>
                    <Field v-if="form.invoice_type === 'sale'">
                        <FieldLabel>العميل *</FieldLabel>
                        <SearchableSelect
                            v-model="form.customer_id"
                            route-name="customers.search"
                            :initial-label="customerLabel"
                            placeholder="ابحث بالاسم أو الهاتف أو رقم الهوية..."
                            @select="onCustomerSelect"
                            @clear="onCustomerClear"
                        />
                        <p v-if="form.errors.customer_id" class="text-destructive text-sm">
                            {{ form.errors.customer_id }}
                        </p>
                    </Field>
                    <Field v-if="form.invoice_type === 'receiving'">
                        <FieldLabel>التاجر *</FieldLabel>
                        <SearchableSelect
                            v-model="form.trader_id"
                            route-name="traders.search"
                            :initial-label="traderLabel"
                            placeholder="ابحث بالاسم أو الهاتف أو رقم الهوية..."
                            @select="onTraderSelect"
                            @clear="onTraderClear"
                        />
                        <p v-if="form.errors.trader_id" class="text-destructive text-sm">
                            {{ form.errors.trader_id }}
                        </p>
                    </Field>
                    <Field>
                        <FieldLabel>طريقة الدفع</FieldLabel>
                        <Select v-model="form.payment_method">
                            <SelectTrigger>
                                <SelectValue placeholder="اختر طريقة الدفع" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="(label, value) in paymentMethods"
                                    :key="value"
                                    :value="value"
                                >
                                    {{ label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </Field>
                    <Field>
                        <FieldLabel>قالب PDF</FieldLabel>
                        <Select v-model="form.pdf_template">
                            <SelectTrigger>
                                <SelectValue placeholder="اختر القالب" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="(label, value) in pdfTemplates"
                                    :key="value"
                                    :value="value"
                                >
                                    {{ label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </Field>
                    <div class="flex justify-end">
                        <Button type="button" :disabled="!canProceedFromType()" @click="nextStep">
                            التالي
                        </Button>
                    </div>
                </FieldGroup>
            </TabsContent>

            <TabsContent value="lines">
                <FieldGroup class="pt-4">
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <FieldLabel>بنود الفاتورة *</FieldLabel>
                            <Button type="button" variant="outline" size="sm" @click="addLine">
                                إضافة سلاح
                            </Button>
                        </div>
                        <InvoiceLineItems
                            :lines="form.lines"
                            :errors="form.errors"
                            @remove="removeLine"
                        />
                    </div>

                    <Field>
                        <FieldLabel for="tax">الضريبة</FieldLabel>
                        <Input id="tax" v-model.number="form.tax" type="number" min="0" step="0.01" />
                    </Field>

                    <InvoiceTotals :subtotal="subtotal" :tax="Number(form.tax || 0)" :total="total" />

                    <div class="flex justify-between gap-2">
                        <Button type="button" variant="outline" @click="prevStep"> السابق </Button>
                        <Button type="button" :disabled="!canProceedFromLines()" @click="nextStep">
                            التالي
                        </Button>
                    </div>
                </FieldGroup>
            </TabsContent>

            <TabsContent value="review">
                <FieldGroup class="pt-4">
                    <div class="rounded-lg border p-4 text-sm">
                        <dl class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <dt class="text-muted-foreground">نوع الفاتورة</dt>
                                <dd class="font-medium">{{ types[form.invoice_type] ?? form.invoice_type }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">التاريخ</dt>
                                <dd class="font-medium">{{ form.invoice_date }}</dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">المستلم</dt>
                                <dd class="font-medium">{{ recipientLabel }}</dd>
                            </div>
                            <div v-if="form.payment_method">
                                <dt class="text-muted-foreground">طريقة الدفع</dt>
                                <dd class="font-medium">
                                    {{ paymentMethods[form.payment_method] ?? form.payment_method }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">قالب PDF</dt>
                                <dd class="font-medium">
                                    {{ pdfTemplates[form.pdf_template] ?? form.pdf_template }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-muted-foreground">عدد البنود</dt>
                                <dd class="font-medium">{{ form.lines.length }}</dd>
                            </div>
                        </dl>
                    </div>

                    <InvoiceTotals :subtotal="subtotal" :tax="Number(form.tax || 0)" :total="total" />

                    <Field>
                        <FieldLabel for="notes">ملاحظات</FieldLabel>
                        <Textarea id="notes" v-model="form.notes" rows="3" />
                    </Field>

                    <div class="flex justify-between gap-2">
                        <Button type="button" variant="outline" @click="prevStep"> السابق </Button>
                        <div class="flex gap-2">
                            <Button type="submit" :disabled="form.processing"> حفظ </Button>
                            <Button variant="outline" type="button" as-child>
                                <Link :href="cancelRoute"> إلغاء </Link>
                            </Button>
                        </div>
                    </div>
                </FieldGroup>
            </TabsContent>
        </Tabs>
    </form>
</template>
