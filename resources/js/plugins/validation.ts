import { configure, defineRule } from 'vee-validate'
import { required, email, min, confirmed } from '@vee-validate/rules'

defineRule('required', required)
defineRule('email', email)
defineRule('min', min)
defineRule('confirmed', confirmed)

configure({
    generateMessage: (ctx) => {
        const messages: Record<string, string> = {
            required: `${ctx.field} مطلوب`,
            email: `${ctx.field} غير صالح`,
            min: `${ctx.field} يجب أن يكون ${String((ctx.rule?.params as unknown[])?.[0] ?? '')} أحرف على الأقل`,
            confirmed: `${ctx.field} غير متطابق`,
        }
        return messages[ctx.rule?.name ?? ''] ?? `${ctx.field} غير صالح`
    },
})
