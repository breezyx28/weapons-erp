<script setup lang="ts">
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import {
    IconLicense,
    IconDashboard,
    IconFileInvoice,
    IconReport,
    IconSettings,
    IconShield,
    IconHistory,
    IconTruck,
    IconUsers,
    IconUsersGroup,
    IconWallet,
} from '@tabler/icons-vue'

import NavMain from '@/Components/NavMain.vue'
import NavSecondary from '@/Components/NavSecondary.vue'
import NavUser from '@/Components/NavUser.vue'
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/Components/ui/sidebar'

const props = withDefaults(
    defineProps<{
        side?: 'left' | 'right'
        variant?: 'sidebar' | 'floating' | 'inset'
    }>(),
    {
        side: 'right',
        variant: 'inset',
    },
)

const page = usePage()

const user = computed(() => {
    const authUser = page.props.auth?.user
    return {
        name: authUser?.name ?? '',
        email: authUser?.email ?? '',
        avatar: '',
    }
})

const isAdmin = computed(() => page.props.auth?.is_admin === true)

const navMain = computed(() => {
    const items = [
        { title: 'لوحة التحكم', url: route('dashboard'), icon: IconDashboard },
        { title: 'الأسلحة', url: route('weapons.index'), icon: IconShield },
        { title: 'التصاديق', url: route('certificates.index'), icon: IconLicense },
        { title: 'التجار', url: route('traders.index'), icon: IconTruck },
        { title: 'العملاء', url: route('customers.index'), icon: IconUsersGroup },
        { title: 'الفواتير', url: route('invoices.index'), icon: IconFileInvoice },
        { title: 'المنصرفات', url: route('expenses.index'), icon: IconWallet },
        { title: 'التقارير', url: route('reports.index'), icon: IconReport },
    ]

    if (isAdmin.value) {
        items.push({ title: 'المستخدمون', url: route('users.index'), icon: IconUsers })
        items.push({ title: 'سجل التدقيق', url: route('audit.index'), icon: IconHistory })
    }

    return items
})

const navSecondary = [{ title: 'الإعدادات', url: route('profile.edit'), icon: IconSettings }]
</script>

<template>
    <Sidebar :side="props.side" :variant="props.variant" collapsible="offcanvas">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child class="data-[slot=sidebar-menu-button]:!p-1.5">
                        <Link :href="route('dashboard')" dir="rtl">
                            <div
                                class="bg-primary text-primary-foreground flex size-8 items-center justify-center rounded-md text-sm font-bold"
                            >
                                ف
                            </div>
                            <span class="text-base font-semibold">الفريد</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>
        <SidebarContent>
            <NavMain :items="navMain" />
            <NavSecondary :items="navSecondary" class="mt-auto" />
        </SidebarContent>
        <SidebarFooter>
            <NavUser :user="user" />
        </SidebarFooter>
    </Sidebar>
</template>
