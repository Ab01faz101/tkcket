<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch, onBeforeUnmount } from 'vue'
import AdminLayout from "@/layouts/AdminLayout.vue";
import { useForm } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'

const page = usePage<SharedProps>()
const selectedTickets = ref<number[]>([])
const selectedStatus = ref('accepted')


const form = useForm({
    tickets: [] as number[],
    status: 'accepted',
})

function submitBulk(){
    form.tickets = selectedTickets.value
    form.status = selectedStatus.value


    form.post('/admin/tickets/bulk-update' , {
        preserveScroll: true,
        onSuccess: () => {
            selectedTickets.value = []
        },
    });
}



defineOptions({
    layout: AdminLayout
})

// Types
interface Ticket {
    id: number
    title: string
    description: string
    status: 'waiting' | 'answered' | 'closed'
    file: string | null
    created_at: string
}

interface PaginationLink {
    url: string | null
    label: string
    active: boolean
}

interface TicketPagination {
    data: Ticket[]
    current_page: number
    last_page: number
    total: number
    from: number | null
    to: number | null
    links: PaginationLink[]
}

interface TicketStats {
    total: number
    waiting: number
    answered: number
    closed: number
}

interface TicketFilters {
    search: string
    status: string
}

// Props from Laravel Controller
const props = defineProps<{
    tickets: TicketPagination
    stats: TicketStats
    filters: TicketFilters
}>()

// Search & Filter
const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status ?? '')

const loading = ref(false)

let searchTimeout: ReturnType<typeof setTimeout> | undefined

function applyFilters() {
    loading.value = true

    router.get('/admin/tickets', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,

        onFinish: () => {
            loading.value = false
        }
    })
}

watch([search, status], () => {
    if (searchTimeout) {
        clearTimeout(searchTimeout)
    }

    searchTimeout = setTimeout(() => {
        applyFilters()
    }, 500)
})

onBeforeUnmount(() => {
    if (searchTimeout) {
        clearTimeout(searchTimeout)
    }
})

// Status Label
function statusLabel(value: Ticket['status']) {
    const labels = {
        waiting: 'در انتظار پاسخ',
        answered: 'پاسخ داده شده',
        closed: 'بسته شده',
        rejected: 'رد درخواست',
        accepted: 'تایید شماره یک',
        approved: 'تایید شماره نهایی',
    }

    return labels[value]
}

// Status Style
function statusClass(value: Ticket['status']) {
    const classes = {
        waiting: 'bg-amber-50 text-amber-700',
        answered: 'bg-emerald-50 text-emerald-700',
        closed: 'bg-gray-100 text-gray-600',
    }

    return classes[value]
}

// Date Format
function formatDate(value: string) {
    return new Date(value).toLocaleDateString('fa-IR', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    })
}

// Clear Filters
function clearFilters() {
    search.value = ''
    status.value = ''
}
</script>

<template>
    <Head title="تیکت‌های من" />

    <div dir="rtl" class="space-y-7">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-gray-400">
            <Link href="/" class="hover:text-gray-900">
                داشبورد
            </Link>

            <span>/</span>

            <span class="text-gray-800">
                تیکت‌های من
            </span>
        </div>

        <!-- Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">
                    تیکت‌های ارسال شده
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    در این بخش می‌توانید درخواست‌های پشتیبانی خود را مشاهده کنید.
                </p>
            </div>


        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <!-- Total -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-xs text-gray-500">
                    مجموع تیکت‌ها
                </p>

                <div class="mt-3 flex items-end justify-between">
                    <h2 class="text-3xl font-extrabold text-gray-900">
                        {{ stats.total }}
                    </h2>

                    <span class="text-xl text-gray-400">▤</span>
                </div>
            </div>

            <!-- Waiting -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-xs text-gray-500">
                    در انتظار پاسخ
                </p>

                <div class="mt-3 flex items-end justify-between">
                    <h2 class="text-3xl font-extrabold text-amber-600">
                        {{ stats.waiting }}
                    </h2>

                    <span class="text-xl text-amber-500">◷</span>
                </div>
            </div>

            <!-- Closed -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <p class="text-xs text-gray-500">
                    تیکت‌های بسته شده
                </p>

                <div class="mt-3 flex items-end justify-between">
                    <h2 class="text-3xl font-extrabold text-emerald-600">
                        {{ stats.closed }}
                    </h2>

                    <span class="text-xl text-emerald-500">✓</span>
                </div>
            </div>

        </div>


        <div class="flex flex-row gap-2 " :class="selectedTickets.length === 0 ? 'opacity-50' : '' ">
            <select
                v-model="selectedStatus"
                :disabled="selectedTickets.length === 0"
                class="rounded-lg  px-4 py-2 text-sm"
                :class="selectedTickets.length === 0 ? 'cursor-not-allowed' : 'border' "
            >
                <option value="accepted">تایید اولیه</option>
                <option value="approve"
                        v-if="page.props.auth.permissions.some(p => p.name === 'full')"

                >تایید نهایی</option>
                <option value="closed">بستن تیکت</option>
                <option value="rejected">رد درخواست</option>
            </select>

            <button
                @click="submitBulk"
                :disabled="selectedTickets.length === 0"
                :class="selectedTickets.length > 0
        ? 'bg-slate-900 text-white hover:bg-slate-950'
        : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                class="rounded-lg px-4 py-2 text-sm font-bold transition"
            >
                فعال کردن گروهی
            </button>
        </div>

        <div v-if="Object.keys(form.errors).length" class="mt-3 space-y-2">

            <p
                v-for="(error, key) in form.errors"
                :key="key"
                class="text-sm text-red-600"
            >
                {{ error }}
            </p>

        </div>

        <!-- Tickets Table -->
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

            <!-- Table Header -->
            <div class="border-b border-gray-100 p-5 md:p-6">

                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                    <div>
                        <h2 class="font-bold text-gray-900">
                            لیست درخواست‌ها
                        </h2>

                        <p class="mt-2 text-xs text-gray-400">
                            تمام درخواست‌های ثبت‌شده توسط شما
                        </p>
                    </div>

                    <!-- Search -->
                    <div class="relative w-full lg:max-w-xs">

                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                            ⌕
                        </span>

                        <input
                            v-model="search"
                            type="text"
                            placeholder="جستجو در تیکت‌ها..."
                            class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50 pr-10 pl-4 text-xs outline-none transition focus:border-gray-900"
                        />

                    </div>

                </div>

                <!-- Filters -->
                <div class="mt-5 flex flex-wrap gap-3">

                    <select
                        v-model="status"
                        class="h-10 rounded-xl border border-gray-200 bg-white px-4 text-xs text-gray-600 outline-none focus:border-gray-900"
                    >
                        <option value="">
                            تمام وضعیت‌ها
                        </option>

                        <option value="waiting">
                            در انتظار پاسخ
                        </option>

                        <option value="accepted">
                            پاسخ داده شده
                        </option>

                        <option value="approved">
                            تایید شده
                        </option>

                        <option value="closed">
                            بسته شده
                        </option>
                    </select>

                    <button
                        v-if="search || status"
                        type="button"
                        @click="clearFilters"
                        class="h-10 rounded-xl border border-gray-200 px-4 text-xs text-gray-500 hover:bg-gray-50"
                    >
                        پاک کردن فیلترها
                    </button>

                </div>

            </div>

            <!-- Loading -->
            <div
                v-if="loading"
                class="flex items-center justify-center gap-3 py-10 text-sm text-gray-500"
            >
                <span class="h-5 w-5 animate-spin rounded-full border-2 border-gray-200 border-t-gray-900"></span>
                در حال دریافت اطلاعات...
            </div>



            <template v-else>

                <!-- Table -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[650px] text-right">

                        <thead class="bg-gray-50">
                        <tr class="text-xs text-gray-500">

                            <th class="px-6 py-4 font-semibold">
                                عمللات
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                شماره تیکت
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                کاربر
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                موضوع
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                وضعیت
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                تاریخ ثبت
                            </th>

                            <th class="px-6 py-4 font-semibold">
                                جزئیات
                            </th>

                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                        <tr
                            v-for="ticket in tickets"
                            :key="ticket.id"
                            class="transition hover:bg-gray-50"
                        >
                            <td class="px-6 py-5 text-xs font-bold text-gray-800">
                                <input
                                    type="checkbox"
                                    v-model="selectedTickets"
                                    :value="ticket.id"
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                >
                            </td>

                            <td class="px-6 py-5 text-xs font-bold text-gray-800">
                                    <span dir="ltr">
                                        #{{ ticket.id }}
                                    </span>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ ticket.user.name }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ ticket.title }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                    <span
                                        class="rounded-full px-3 py-1.5 text-[11px] font-medium"
                                        :class="statusClass(ticket.status)"
                                    >
                                        {{ statusLabel(ticket.status) }}
                                    </span>
                            </td>

                            <td class="px-6 py-5 text-xs text-gray-500">
                                {{ formatDate(ticket.created_at) }}
                            </td>

                            <td class="px-6 py-5">
                                <Link
                                    :href="`/admin/tickets/${ticket.id}`"
                                    class="text-sm font-bold text-gray-700 hover:text-black"
                                >
                                    مشاهده ←
                                </Link>
                            </td>

                        </tr>

                        <!-- Empty State -->
                        <tr v-if="tickets.length === 0">

                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="text-3xl text-gray-300">
                                    ▤
                                </div>

                                <h3 class="mt-4 text-sm font-bold text-gray-700">
                                    تیکتی یافت نشد
                                </h3>

                                <p class="mt-2 text-xs text-gray-400">
                                    هنوز تیکتی ثبت نکرده‌اید یا نتیجه‌ای برای جستجوی شما وجود ندارد.
                                </p>

                                <Link
                                    href="/tickets/create"
                                    class="mt-5 inline-flex h-10 items-center justify-center rounded-lg bg-gray-900 px-5 text-xs font-semibold text-white"
                                >
                                    ثبت تیکت جدید
                                </Link>

                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->


            </template>



        </div>

    </div>
</template>
