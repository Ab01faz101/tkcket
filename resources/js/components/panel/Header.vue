<script setup lang="ts">

import { ref, computed } from 'vue'

import {
    Link,
    usePage,
    router
} from '@inertiajs/vue3'

import { useAuth } from '@/composables/useAuth'

interface UserNotification {
    id: string
    type: string
    data: {
        title?: string
        message?: string
        url?: string
    }
    read_at: string | null
    created_at: string
}

interface SharedProps {
    auth: {
        user: User | null
        permissions: Permission | null
        notifications: UserNotification[]
    }
}

const page = usePage<SharedProps>()

const showNotifications = ref(false)

const notifications = computed(
    () => page.props.auth.notifications ?? []
)

const unreadCount = computed(() =>
    notifications.value.filter(item => !item.read_at).length
)

const openNotification = (notification: UserNotification) => {
    router.post(
        route('notifications.read', notification.id),
        {},
        {
            onSuccess: () => {
                showNotifications.value = false
            }
        }
    )
}

const { user, isAuthenticated } = useAuth()

defineEmits<{
    (e: 'toggle-sidebar'): void
}>()

</script>

<template>
    <header class="sticky top-0 z-40 h-[72px] border-b border-gray-200 bg-white">

        <div class="flex h-full items-center justify-between px-4 md:px-6">

            <!-- Right Section -->
            <div class="flex items-center gap-4">

                <!-- Mobile Menu -->
                <button
                    type="button"
                    @click="$emit('toggle-sidebar')"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-600 transition hover:bg-gray-100 lg:hidden"
                    aria-label="باز کردن منو"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-5 w-5"
                    >
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Brand -->
                <Link href="/" class="flex items-center gap-3">

                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-black text-lg font-bold text-white">
                        T
                    </div>

                    <div class="hidden sm:block">
                        <h1 class="text-sm font-extrabold text-gray-900">
                            Ticket Panel
                        </h1>

                        <p class="mt-1 text-[11px] text-gray-400">
                            سامانه پشتیبانی کاربران
                        </p>
                    </div>

                </Link>

            </div>

            <!-- Left Section -->
            <div class="flex items-center gap-3">

                <a href="/logout"
                   type="button"
                   class="relative flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition hover:bg-gray-100"
                   aria-label="اعلان‌ها"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
                    </svg>


                    <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
                </a>


                <!-- Notification -->
                <div class="relative">

                    <button
                        type="button"
                        @click="showNotifications = !showNotifications"
                        class="relative flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition hover:bg-gray-100"
                        aria-label="اعلان‌ها"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            class="h-5 w-5"
                        >
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        <span
                            v-if="unreadCount > 0"
                            class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full border-2 border-white bg-red-500 px-1 text-[9px] font-bold text-white"
                        >
                            {{ unreadCount > 9 ? '9+' : unreadCount }}
                        </span>
                    </button>

                    <!-- Dropdown -->
                    <div
                        v-if="showNotifications"
                        class="absolute left-0 top-12 z-50 w-80 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl"
                        dir="rtl"
                    >

                        <div class="flex items-center justify-between border-b p-4">
                            <h3 class="font-bold text-gray-800">
                                اعلان‌ها
                            </h3>

                            <span class="text-xs text-gray-500">
                                {{ unreadCount }} اعلان خوانده نشده
                            </span>
                        </div>

                        <div class="max-h-96 overflow-y-auto">

                            <div
                                v-if="notifications.length === 0"
                                class="p-8 text-center text-sm text-gray-400"
                            >
                                اعلانی برای نمایش وجود ندارد.
                            </div>

                            <button
                                v-for="notification in notifications"
                                :key="notification.id"
                                type="button"
                                @click="openNotification(notification)"
                                class="flex w-full items-start gap-3 border-b p-4 text-right transition hover:bg-gray-50"
                                :class="{
                                    'bg-blue-50/50': !notification.read_at
                                }"
                                            >
                                <span
                                    class="mt-1 h-2 w-2 shrink-0 rounded-full"
                                    :class="notification.read_at ? 'bg-gray-300' : 'bg-blue-500'"
                                ></span>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ notification.data.title }}
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-gray-500">
                                        {{ notification.data.message }}
                                    </p>

                                    <p class="mt-2 text-[10px] text-gray-400">
                                        {{ notification.created_at }}
                                    </p>
                                </div>
                            </button>

                        </div>

                    </div>

                </div>

                <div class="h-8 w-px bg-gray-200"></div>


                <!-- User Profile -->
                <div class="flex items-center gap-3">

                    <div class="hidden text-left sm:block">
                        <p class="text-sm font-bold text-gray-800">
                            {{ user.name }}
                        </p>

                        <p class="mt-1 text-[11px] text-gray-400">
                            کاربر عادی
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center
                     rounded-full bg-gray-900 text-sm font-bold text-white">
                        {{ user.name.charAt(0) }}
                    </div>

                </div>

            </div>

        </div>

    </header>
</template>
