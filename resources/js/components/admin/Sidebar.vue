<script setup lang="ts">
import {Link, usePage} from '@inertiajs/vue3'
import {computed} from 'vue'
import {useAuth} from '@/composables/useAuth'

const {user, isAuthenticated} = useAuth()

const page = usePage()

// Current URL
const currentUrl = computed(() => page.url.split('?')[0])

// Active Menu
function isActive(path: string): boolean {
    return currentUrl.value === path
}

// Sidebar Props
defineProps<{
    mobileOpen: boolean
}>()

defineEmits<{
    (e: 'close'): void
}>()
</script>

<template>
    <div>

        <!-- Mobile Overlay -->
        <div
            v-if="mobileOpen"
            @click="$emit('close')"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="mobileOpen
                ? 'translate-x-0'
                : 'translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 right-0 z-50 flex h-screen w-72 flex-col border-l border-gray-200 bg-white transition-transform duration-300 lg:sticky lg:top-[72px] lg:z-30 lg:h-[calc(100vh-72px)] lg:w-64 lg:shrink-0"
        >

            <!-- Mobile Header -->
            <div class="flex h-[72px] items-center justify-between border-b border-gray-100 px-5 lg:hidden">

                <span class="font-bold text-gray-900">
                    منوی پنل
                </span>

                <button
                    type="button"
                    @click="$emit('close')"
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100"
                >
                    ✕
                </button>

            </div>

            <div class="flex-1 overflow-y-auto p-5">

                <!-- User Info -->
                <div
                    v-if="isAuthenticated && user"
                    class="mb-8 rounded-2xl bg-gray-50 p-4"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-black font-bold text-white">
                            {{ user.name.charAt(0) }}
                        </div>

                        <div class="min-w-0">

                            <p class="truncate text-sm font-bold text-gray-900">
                                {{ user.name }}
                            </p>

                            <p class="mt-1 truncate text-xs text-gray-400">
                                {{ user.email }}
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Menu Title -->
                <p class="mb-3 px-3 text-[11px] font-bold text-gray-400">
                    منوی اصلی
                </p>

                <!-- Navigation -->
                <nav class="space-y-2">

                    <!-- Dashboard -->
                    <Link
                        href="/admin"
                        @click="$emit('close')"
                        :class="isActive('/admin') && !isActive('/admin/*')
                        ? 'bg-gray-900 text-white'
                            : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-sm font-semibold transition"
                    >
                        <span class="text-lg">▦</span>
                        داشبورد
                    </Link>


                    <!-- Tickets List -->
                    <Link
                        href="/admin/tickets"
                        @click="$emit('close')"
                        :class="isActive('/admin/tickets') && !isActive('/tickets/create')
                            ? 'bg-gray-900 text-white'
                            : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-sm font-medium transition"
                    >
                        <span class="text-lg">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="size-5">
                                  <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                            </svg>

                        </span>

                        همه تیکت ها

                        <span
                            class="mr-auto rounded-full px-2 py-0.5 text-[10px] font-bold"
                            :class="isActive('/tickets') && !isActive('/tickets/create')
                                ? 'bg-white/15 text-white'
                                : 'bg-gray-100 text-gray-600'"
                        >
                            ۳
                        </span>

                    </Link>

                    <!-- Profile -->
                    <Link
                        href="/admin/users"
                        @click="$emit('close')"
                        :class="isActive('/profile')
                            ? 'bg-gray-900 text-white'
                            : 'text-gray-600 hover:bg-gray-100'"
                        class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-sm font-medium transition"
                    >
                        <span class="text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="size-5">
                              <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z"/>
                            </svg>
                        </span>

                        همه کاربران
                    </Link>

                </nav>

                <!-- Support -->
                <div class="mt-9">

                    <p class="mb-3 px-3 text-[11px] font-bold text-gray-400">
                        پشتیبانی
                    </p>

                    <div class="rounded-2xl border border-gray-200 p-4">

                        <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-xl bg-gray-100">
                            <span class="text-lg">✉</span>
                        </div>

                        <p class="text-sm font-bold text-gray-900">
                            نیاز به کمک دارید؟
                        </p>

                        <p class="mt-2 text-xs leading-6 text-gray-400">
                            درخواست خود را ثبت کنید تا کارشناسان پاسخگوی شما باشند.
                        </p>

                        <Link
                            href="/tickets/create"
                            @click="$emit('close')"
                            class="mt-4 flex h-10 items-center justify-center rounded-lg bg-gray-900 text-xs font-semibold text-white transition hover:bg-gray-700"
                        >
                            ثبت درخواست
                        </Link>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="border-t border-gray-100 p-5">

                <p class="text-center text-[11px] text-gray-400">
                    نسخه 1.0.0
                </p>

            </div>

        </aside>

    </div>
</template>
