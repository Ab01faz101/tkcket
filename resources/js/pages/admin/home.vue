
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { useAuth } from '@/composables/useAuth'
import AdminLayout from "@/layouts/AdminLayout.vue";
interface WebserviceLog {
    id: number;
    ticket_id: number;
    attempt_number: number;
    success: boolean;
    response_code: number | null;
    error_message: string | null;
    created_at: string;
}


const formatJson = (data: any) => {
    if (!data) return 'No data available';

    try {
        return JSON.stringify(
            typeof data === 'string' ? JSON.parse(data) : data,
            null,
            4
        );
    } catch {
        return String(data);
    }
};


const { user, isAuthenticated } = useAuth()

defineOptions({
    layout: AdminLayout
})




interface allTickets {
    all : number,
    waiting : number,
    accepted : number,
    closed  : number
}

interface ticket {
    id : number ,
    title : string ,
    status : string,
    created_at : string,
}

const props = defineProps<{
    ticketCount : allTickets,
    tickets : ticket,
    webserviceLogs: WebserviceLog[],
}>()





function formatDate(value: string) {
    return new Date(value).toLocaleDateString('fa-IR', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    })
}

function statusLabel(value: ticket['status']) {
    const labels = {
        waiting: 'در انتظار پاسخ',
        answered: 'پاسخ داده شده',
        closed: 'بسته شده',
    }

    return labels[value]
}

function statusClass(value: ticket['status']) {
    const classes = {
        waiting: 'bg-amber-50 text-amber-700',
        answered: 'bg-emerald-50 text-emerald-700',
        closed: 'bg-gray-100 text-gray-600',
    }

    return classes[value]
}

</script>

<template>
    <Head title="داشبورد کاربری" />

    <div class="space-y-7">

        <!-- Welcome Section -->
        <section class="flex flex-col justify-between gap-5 rounded-2xl bg-gray-900 p-6 text-white md:flex-row md:items-center md:p-8">

            <div>
                <span class="text-xs font-medium text-gray-400">
                    پنل ادمین / داشبورد
                </span>

                <h1 class="mt-4 text-2xl font-extrabold md:text-3xl">
                    {{user.name}}
                </h1>

                <p class="mt-3 text-sm leading-7 text-gray-400">
                    به پنل پشتیبانی خوش آمدید. از این قسمت می‌توانید درخواست‌های خود را مدیریت کنید.
                </p>
            </div>

            <Link
                href="/admin/tickets/"
                class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-gray-900 transition hover:bg-gray-200"
            >
                مدیریت تیکت ها
            </Link>

        </section>



        <div dir="ltr" class="rounded-xl overflow-hidden border border-slate-800 bg-[#111827] shadow-sm">

            <!-- Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800 bg-[#151e2b]">

                <div class="flex items-center gap-3">
                    <div class="flex gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                    </div>

                    <span class="text-sm font-medium text-slate-300">
                Webservice Logs
            </span>
                </div>

                <div class="flex items-center gap-2 text-xs text-slate-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ webserviceLogs.length }} Events
                </div>
            </div>

            <!-- Logs -->
            <div class="p-4 sm:p-5 max-h-[550px] overflow-y-auto font-mono">

                <div class="text-xs text-slate-500 mb-5">
                    <span class="text-slate-600">$</span>
                    monitoring webservice...
                </div>

                <div
                    v-for="log in webserviceLogs"
                    :key="log.id"
                    class="py-4 border-b border-slate-800/80 last:border-0"
                >

                    <!-- Log Header -->
                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div class="flex items-center gap-3">

                    <span class="text-xs text-slate-500">
                        #{{ log.id }}
                    </span>

                            <span
                                v-if="log.success"
                                class="px-2 py-1 rounded-md bg-emerald-500/10 text-emerald-400 text-[11px] font-medium"
                            >
                        SUCCESS
                    </span>

                            <span
                                v-else
                                class="px-2 py-1 rounded-md bg-red-500/10 text-red-400 text-[11px] font-medium"
                            >
                        FAILED
                    </span>

                            <span class="text-xs text-slate-500">
                        HTTP {{ log.response_code ?? 'N/A' }}
                    </span>

                        </div>

                        <span class="text-[11px] text-slate-500">
                    {{ formatDate(log.created_at) }}
                </span>

                    </div>

                    <!-- Log Summary -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-4">

                        <div>
                            <div class="text-[10px] text-slate-500 mb-1">
                                TICKET ID
                            </div>
                            <div class="text-xs text-slate-300">
                                #{{ log.ticket_id }}
                            </div>
                        </div>

                        <div>
                            <div class="text-[10px] text-slate-500 mb-1">
                                ATTEMPT
                            </div>
                            <div class="text-xs text-slate-300">
                                {{ log.attempt_number }}
                            </div>
                        </div>

                        <div>
                            <div class="text-[10px] text-slate-500 mb-1">
                                RESULT
                            </div>
                            <div
                                :class="log.success ? 'text-emerald-400' : 'text-red-400'"
                                class="text-xs"
                            >
                                {{ log.success ? 'Completed' : 'Request failed' }}
                            </div>
                        </div>

                    </div>

                    <!-- Error -->
                    <div
                        v-if="log.error_message"
                        class="mt-4 p-3 rounded-lg bg-red-500/5 border border-red-500/10"
                    >
                        <div class="text-[10px] text-red-400 mb-2">
                            ERROR
                        </div>

                        <p class="text-xs text-slate-400 break-words leading-6">
                            {{ log.error_message }}
                        </p>
                    </div>

                    <!-- Details -->
                    <div class="flex flex-wrap gap-4 mt-4">

                        <details class="flex-1 min-w-[180px]">
                            <summary class="cursor-pointer text-xs text-slate-400 hover:text-white transition-colors">
                                View Request Payload
                            </summary>

                            <pre class="mt-3 p-3 rounded-lg bg-[#0b1220] border border-slate-800 text-[11px] text-slate-300 overflow-x-auto whitespace-pre-wrap break-words leading-6">{{ formatJson(log.request_payload) }}</pre>
                        </details>

                        <details class="flex-1 min-w-[180px]">
                            <summary class="cursor-pointer text-xs text-slate-400 hover:text-white transition-colors">
                                View Response Body
                            </summary>

                            <pre class="mt-3 p-3 rounded-lg bg-[#0b1220] border border-slate-800 text-[11px] text-slate-300 overflow-x-auto whitespace-pre-wrap break-words leading-6">{{ log.response_body || 'No response received' }}</pre>
                        </details>

                    </div>

                </div>

                <!-- Empty State -->
                <div
                    v-if="webserviceLogs.length === 0"
                    class="py-12 text-center text-sm text-slate-500"
                >
                    No logs available.
                </div>

                <!-- Footer -->
                <div class="pt-4 text-xs text-slate-600">
                    <span class="text-slate-500">$</span>
                    Monitoring active
                    <span class="animate-pulse">_</span>
                </div>

            </div>
        </div>


        <!-- Statistics -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <!-- Total -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-sm">

                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-xl">
                        ▤
                    </div>

                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[11px] text-gray-500">
                        کل درخواست‌ها
                    </span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold text-gray-900">
                    {{ ticketCount.all  }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    مجموع تیکت‌های ثبت‌شده
                </p>

            </div>


            <!-- Pending -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-sm">

                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600">
                        ◷
                    </div>

                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] text-amber-700">
                        در حال بررسی
                    </span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold text-gray-900">
                    {{ ticketCount.waiting  }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    تیکت‌های منتظر پاسخ
                </p>

            </div>


            <!-- Answered -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-sm">

                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">
                        ✓
                    </div>

                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] text-emerald-700">
                        تکمیل شده
                    </span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold text-gray-900">
                    {{ ticketCount.accepted  }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    تیکت‌های پاسخ داده شده
                </p>

            </div>


            <!-- Closed -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 transition hover:shadow-sm">

                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl text-red-500">
                        ×
                    </div>

                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] text-red-600">
                        مختومه
                    </span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold text-gray-900">
                    {{ ticketCount.closed  }}
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    تیکت‌های بسته شده
                </p>

            </div>

        </section>


        <!-- Main Grid -->
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <!-- Recent Tickets -->
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white xl:col-span-2">

                <div class="flex items-center justify-between border-b border-gray-100 p-5 md:p-6">

                    <div>
                        <h2 class="font-bold text-gray-900">
                            آخرین تیکت‌ها
                        </h2>

                        <p class="mt-2 text-xs text-gray-400">
                            آخرین درخواست‌های ثبت‌شده توسط شما
                        </p>
                    </div>

                    <Link
                        href="/tickets"
                        class="text-xs font-semibold text-gray-600 transition hover:text-black"
                    >
                        مشاهده همه ←
                    </Link>

                </div>


                <div class="divide-y divide-gray-100">

                    <!-- Ticket 1 -->
                    <div
                        v-for="ticket in tickets"
                        :key="ticket.id"
                        class="flex flex-col justify-between gap-4 p-5 transition hover:bg-gray-50 sm:flex-row sm:items-center">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-lg">
                                ▤
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-gray-800">
                                    مشکل در پرداخت سفارش
                                </h3>

                                <p class="mt-2 text-xs text-gray-400">
                                    شماره تیکت:
                                    <span dir="ltr">#{{ ticket.id }}</span>
                                    <span class="mx-2">|</span>
                                    {{ formatDate(ticket.created_at) }}

                                </p>
                            </div>

                        </div>

                        <span class="w-fit rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700"
                              :class="statusClass(ticket.status)"
                        >
                            {{ statusLabel(ticket.status) }}
                        </span>

                    </div>



                </div>

                <div class="border-t border-gray-100 p-4 text-center">
                    <Link
                        href="/tickets"
                        class="text-xs font-semibold text-gray-500 hover:text-black"
                    >
                        مشاهده تمام تیکت‌ها
                    </Link>
                </div>

            </div>


            <!-- Side Column -->
            <div class="space-y-6">

                <!-- Ticket Summary -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5">

                    <h2 class="font-bold text-gray-900">
                        وضعیت درخواست‌ها
                    </h2>

                    <p class="mt-2 text-xs text-gray-400">
                        خلاصه وضعیت تیکت‌های شما
                    </p>

                    <!-- Progress -->
                    <div class="mt-6">

                        <div class="mb-3 flex items-center justify-between text-xs">
                            <span class="text-gray-500">
                                وضعیت کلی
                            </span>

                            <span class="font-bold text-gray-900">
                                {{ ticketCount.all }} تیکت
                            </span>
                        </div>

                        <div class="flex h-3 w-full overflow-hidden rounded-full bg-gray-100">

                            <div class="h-full bg-emerald-500"
                                 :style="{width : `${ticketCount.accepted ? (ticketCount.accepted / ticketCount.all) * 100 + '%' : 0 }`}" ></div>

                            <div class="h-full bg-amber-400"
                                 :style="{width : `${ticketCount.waiting ? (ticketCount.waiting / ticketCount.all) * 100 + '%' : 0}`}"></div>

                            <div class="h-full bg-gray-400"
                                 :style="{width : `${ticketCount.closed ? (ticketCount.closed / ticketCount.all) * 100 + '%' : 0 }`}"
                            ></div>

                        </div>

                    </div>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-center justify-between">

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                <span class="text-xs text-gray-500">
                                    پاسخ داده شده
                                </span>
                            </div>

                            <span class="text-sm font-bold text-gray-800">
                                {{ ticketCount.accepted  }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between">

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                <span class="text-xs text-gray-500">
                                    در انتظار پاسخ
                                </span>
                            </div>

                            <span class="text-sm font-bold text-gray-800">
                                {{ ticketCount.waiting  }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between">

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span>
                                <span class="text-xs text-gray-500">
                                    بسته شده
                                </span>
                            </div>

                            <span class="text-sm font-bold text-gray-800">
                                {{ ticketCount.closed  }}
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Support Card -->
                <div class="rounded-2xl bg-gray-900 p-6 text-white">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-xl">
                        ✉
                    </div>

                    <h2 class="mt-5 text-lg font-bold">
                        به کمک نیاز دارید؟
                    </h2>

                    <p class="mt-3 text-xs leading-7 text-gray-400">
                        در صورت بروز هرگونه مشکل می‌توانید از طریق سیستم پشتیبانی با کارشناسان ما در ارتباط باشید.
                    </p>

                    <Link
                        href="/tickets/create"
                        class="mt-5 flex h-11 items-center justify-center rounded-xl bg-white text-sm font-bold text-gray-900 transition hover:bg-gray-200"
                    >
                        ارسال درخواست جدید
                    </Link>

                </div>

            </div>

        </section>


        <!-- Footer -->
        <footer class="border-t border-gray-200 pt-5 text-center text-xs text-gray-400">
            تمامی حقوق این سامانه محفوظ است.
            <span dir="ltr">© 2026</span>
        </footer>

    </div>
</template>
