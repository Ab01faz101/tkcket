
<script setup lang="ts">
import { ref } from 'vue'

import Header from '@/components/panel/Header.vue'
import Sidebar from '@/components/panel/Sidebar.vue'

const sidebarOpen = ref(false)

function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
}

function closeSidebar() {
    sidebarOpen.value = false
}
</script>

<template>
    <div dir="rtl" class="min-h-screen bg-gray-50">

        <!-- Header -->
        <Header @toggle-sidebar="toggleSidebar" />

        <div class="flex min-h-[calc(100vh-72px)]">

            <!-- Sidebar -->
            <Sidebar
                :mobile-open="sidebarOpen"
                @close="closeSidebar"
            />

            <!-- Main Content -->
            <main class="min-w-0 flex-1 p-4 md:p-6 lg:p-8">

                <div class="mx-auto w-full max-w-7xl">
                    <slot />
                </div>

            </main>

        </div>

    </div>
</template>
