<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { IconDotsVertical, IconLogout, IconUserCircle } from '@tabler/icons-vue'

import { Avatar, AvatarFallback, AvatarImage } from '@/Components/ui/avatar'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu'
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/Components/ui/sidebar'

interface User {
    name: string
    email: string
    avatar: string
}

const props = defineProps<{
    user: User
}>()

const { isMobile } = useSidebar()

const initials = props.user.name
    .split(' ')
    .map((part) => part[0])
    .join('')
    .slice(0, 2)
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        size="lg"
                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                    >
                        <Avatar class="size-8 rounded-lg">
                            <AvatarImage :src="user.avatar" :alt="user.name" />
                            <AvatarFallback class="rounded-lg">
                                {{ initials || 'م' }}
                            </AvatarFallback>
                        </Avatar>
                        <div class="grid flex-1 text-start text-sm leading-tight">
                            <span class="truncate font-medium">{{ user.name }}</span>
                            <span class="text-muted-foreground truncate text-xs">
                                {{ user.email }}
                            </span>
                        </div>
                        <IconDotsVertical class="ms-auto size-4" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>
                <DropdownMenuContent
                    class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                    :side="isMobile ? 'bottom' : 'left'"
                    :side-offset="4"
                    align="end"
                >
                    <DropdownMenuLabel class="p-0 font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <Avatar class="size-8 rounded-lg">
                                <AvatarImage :src="user.avatar" :alt="user.name" />
                                <AvatarFallback class="rounded-lg">
                                    {{ initials || 'م' }}
                                </AvatarFallback>
                            </Avatar>
                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-medium">{{ user.name }}</span>
                                <span class="text-muted-foreground truncate text-xs">
                                    {{ user.email }}
                                </span>
                            </div>
                        </div>
                    </DropdownMenuLabel>
                    <DropdownMenuSeparator />
                    <DropdownMenuGroup>
                        <DropdownMenuItem as-child>
                            <Link :href="route('profile.edit')" dir="rtl">
                                <IconUserCircle />
                                الملف الشخصي
                            </Link>
                        </DropdownMenuItem>
                    </DropdownMenuGroup>
                    <DropdownMenuSeparator />
                    <DropdownMenuItem as-child>
                        <Link :href="route('logout')" method="post" as="button" dir="rtl" class="w-full">
                            <IconLogout />
                            تسجيل الخروج
                        </Link>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>
