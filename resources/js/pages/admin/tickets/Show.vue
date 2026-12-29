<script setup lang="ts">
import {Head, Link, useForm} from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import AdminLayout from "@/layouts/AdminLayout.vue";
const props = defineProps<{
    ticket: Ticket
}>()
defineOptions({
    layout: AdminLayout
})

interface User {
    id: number
    name: string
    email: string
}

interface TicketMessage {
    id: number
    ticket_id: number
    user_id: number
    message: string
    file: string | null
    created_at: string
    user: User
}

interface Ticket {
    id: number
    user_id: number
    title: string
    description: string
    status: 'waiting' | 'answered' | 'closed'
    file: string | null
    created_at: string
    updated_at: string
    user: User
    messages: TicketMessage[]
}



// Status Label
function statusLabel(status: Ticket['status']) {
    const labels = {
        waiting: 'در انتظار پاسخ',
        answered: 'پاسخ داده شده',
        closed: 'بسته شده',
        accepted: 'تایید شماره یک',
        approved: 'تایید شماره نهایی',
    }

    return labels[status]
}

// Status Style
function statusClass(status: Ticket['status']) {
    const classes = {
        waiting: 'bg-amber-50 text-amber-700',
        answered: 'bg-emerald-50 text-emerald-700',
        closed: 'bg-gray-100 text-gray-600',
    }

    return classes[status]
}

// Date Format
function formatDate(date: string) {
    return new Date(date).toLocaleDateString('fa-IR', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    })
}

function formatDateTime(date: string) {
    return new Date(date).toLocaleString('fa-IR', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
    })
}

// File URL
function fileUrl(file: string) {
    return `/storage/${file}`
}

// File Name
function fileName(file: string) {
    return file.split('/').pop() || 'فایل پیوست'
}

// Sender Type
function isTicketOwner(message: TicketMessage) {
    return message.user_id === props.ticket.user_id
}



const form = useForm({
    message: '',
    status : false,

})

function answerTicket(status : boolean){
    form.status = status;
    form.post('/admin/tickets/accpet/' + props.ticket.id, {
        forceFormData: true,

        preserveScroll: true,

        onSuccess: () => {
            form.reset()
        },

        onError: (errors) => {
            console.log('Validation errors:', errors)
        },

        onFinish: () => {
            console.log('Request finished')
        },
    })
}




</script>

<template>
    <Head :title="`تیکت شماره ${ticket.id}`" />

    <div dir="rtl" class="space-y-7">

        <!-- Breadcrumb -->
        <div class="flex flex-wrap items-center gap-2 text-xs text-gray-400">

            <Link href="/" class="hover:text-gray-900">
                داشبورد
            </Link>

            <span>/</span>

            <Link href="/tickets" class="hover:text-gray-900">
                تیکت‌های من
            </Link>

            <span>/</span>

            <span class="text-gray-800">
                جزئیات تیکت #{{ ticket.id }}
            </span>

        </div>

        <!-- Header -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>

                <div class="flex flex-wrap items-center gap-3">

                    <h1 class="text-2xl font-extrabold text-gray-900">
                        جزئیات تیکت
                    </h1>

                    <span
                        class="rounded-full px-3 py-1.5 text-xs font-medium"
                        :class="statusClass(ticket.status)"
                    >
                        {{ statusLabel(ticket.status) }}
                    </span>

                </div>

                <p class="mt-2 text-sm text-gray-500">
                    مشاهده درخواست و مکالمات مربوط به آن
                </p>

            </div>

            <Link
                href="/tickets"
                class="flex h-11 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
            >
                ← بازگشت به تیکت‌ها
            </Link>

        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <!-- Main Content -->
            <div class="space-y-6 xl:col-span-2">

                <!-- Ticket Information -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-7">

                    <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center">

                        <div>

                            <p class="text-xs text-gray-400">
                                موضوع درخواست
                            </p>

                            <h2 class="mt-2 text-lg font-bold text-gray-900">
                                {{ ticket.title }}
                            </h2>

                        </div>

                        <span
                            dir="ltr"
                            class="w-fit rounded-lg bg-gray-100 px-3 py-2 text-sm font-bold text-gray-700"
                        >
                            #{{ ticket.id }}
                        </span>

                    </div>

                    <!-- Initial Description -->
                    <div class="pt-6">

                        <div class="flex items-center gap-3">

                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-900 text-sm font-bold text-white">
                                {{ ticket.user.name.charAt(0) }}
                            </div>

                            <div>

                                <p class="text-sm font-bold text-gray-900">
                                    {{ ticket.user.name }}
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    ثبت درخواست · {{ formatDateTime(ticket.created_at) }}
                                </p>

                            </div>

                        </div>

                        <div class="mt-5 rounded-xl bg-gray-50 p-5">

                            <p class="whitespace-pre-line text-sm leading-8 text-gray-600">
                                {{ ticket.description }}
                            </p>

                        </div>

                        <!-- Initial Attachment -->
                        <div v-if="ticket.file" class="mt-5">

                            <p class="mb-3 text-xs font-semibold text-gray-700">
                                فایل پیوست
                            </p>

                            <a
                                :href="fileUrl(ticket.file)"
                                target="_blank"
                                class="flex items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:bg-gray-50"
                            >

                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-sm font-bold text-red-500">
                                    FILE
                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="truncate text-xs font-semibold text-gray-800">
                                        {{ fileName(ticket.file) }}
                                    </p>

                                    <p class="mt-1 text-[10px] text-gray-400">
                                        مشاهده فایل پیوست
                                    </p>

                                </div>

                                <span class="text-xs text-gray-400">
                                    مشاهده ↗
                                </span>

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Conversation -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-7">

                    <div class="mb-7 flex items-center justify-between border-b border-gray-100 pb-5">

                        <div>

                            <h2 class="font-bold text-gray-900">
                                مکالمات تیکت
                            </h2>

                            <p class="mt-2 text-xs text-gray-400">
                                تاریخچه پیام‌های شما و تیم پشتیبانی
                            </p>

                        </div>

                        <span class="rounded-full bg-gray-100 px-3 py-1.5 text-xs text-gray-500">
                            {{ ticket.messages.length }} پیام
                        </span>

                    </div>

                    <div
                        v-if="ticket.messages.length"
                        class="space-y-7"
                    >

                        <div
                            v-for="message in ticket.messages"
                            :key="message.id"
                        >

                            <!-- Message Header -->
                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold"
                                    :class="isTicketOwner(message)
                                        ? 'bg-gray-900 text-white'
                                        : 'bg-blue-50 text-blue-700'"
                                >
                                    {{ message.user.name.charAt(0) }}
                                </div>

                                <div>

                                    <p class="text-sm font-bold text-gray-900">
                                        {{ message.user.name }}
                                    </p>

                                    <p class="mt-1 text-[11px] text-gray-400">
                                        {{ formatDateTime(message.created_at) }}
                                    </p>

                                </div>

                                <span
                                    class="mr-auto rounded-full px-2.5 py-1 text-[10px]"
                                    :class="isTicketOwner(message)
                                        ? 'bg-gray-100 text-gray-500'
                                        : 'bg-blue-50 text-blue-700'"
                                >
                                    {{ isTicketOwner(message) ? 'کاربر' : 'پشتیبانی' }}
                                </span>

                            </div>

                            <!-- Message Body -->
                            <div
                                class="mr-12 mt-3 rounded-2xl rounded-tr-none p-4"
                                :class="isTicketOwner(message)
                                    ? 'bg-gray-50'
                                    : 'border border-blue-100 bg-blue-50/50'"
                            >

                                <p class="whitespace-pre-line text-sm leading-8 text-gray-600">
                                    {{ message.message }}
                                </p>

                                <!-- Message Attachment -->
                                <a
                                    v-if="message.file"
                                    :href="fileUrl(message.file)"
                                    target="_blank"
                                    class="mt-4 flex items-center gap-2 rounded-lg border border-gray-200 bg-white p-3 text-xs text-gray-700 hover:bg-gray-50"
                                >
                                    <span>📎</span>
                                    {{ fileName(message.file) }}
                                    <span class="mr-auto">↗</span>
                                </a>

                            </div>

                        </div>

                    </div>

                    <!-- Empty Conversation -->
                    <div
                        v-else
                        class="py-12 text-center"
                    >

                        <div class="text-3xl text-gray-300">
                            ✉
                        </div>

                        <h3 class="mt-4 text-sm font-bold text-gray-700">
                            هنوز پیامی ثبت نشده است
                        </h3>

                        <p class="mt-2 text-xs text-gray-400">
                            پیام‌های جدید در این قسمت نمایش داده می‌شوند.
                        </p>

                    </div>

                    <!-- Reply Box -->
                    <div
                        v-if="ticket.status !== 'closed'"
                        class="mt-8 border-t border-gray-100 pt-6"
                    >

                        <h3 class="mb-4 text-sm font-bold text-gray-900">
                            ارسال پیام جدید
                        </h3>

                        <textarea
                            rows="5"
                            v-model="form.message"
                            placeholder="پیام خود را بنویسید"
                            class="w-full resize-none rounded-xl border
                            border-gray-200 bg-gray-50 p-4 text-sm leading-7 outline-none"
                        ></textarea>

                        <p v-if="form.errors" class="my-2 text-xs text-red-500">
                            {{ form.errors.message }}
                            {{ form.errors.status }}
                        </p>

                        <div class="flex flex-row gap-2">
                            <button @click="answerTicket(true)"  class="px-4 py-2 bg-slate-900 rounded-lg text-white">
                                تایید
                            </button>
                            <button @click="answerTicket(false)"  class="px-4 py-2 bg-red-700 rounded-lg text-white">
                                رد درخواست
                            </button>
                        </div>



                    </div>

                    <div
                        v-else
                        class="mt-8 rounded-xl bg-gray-50 p-4 text-center text-xs text-gray-500"
                    >
                        این تیکت بسته شده است و امکان ادامه مکالمه وجود ندارد.
                    </div>

                </div>

            </div>

            <!-- Ticket Sidebar -->
            <div class="space-y-6">

                <!-- Ticket Details -->
                <div class="rounded-2xl border border-gray-200 bg-white p-6">

                    <h2 class="font-bold text-gray-900">
                        اطلاعات تیکت
                    </h2>

                    <div class="mt-6 space-y-5">

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                شماره تیکت
                            </span>

                            <span dir="ltr" class="text-sm font-bold text-gray-800">
                                #{{ ticket.id }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                وضعیت
                            </span>

                            <span
                                class="rounded-full px-3 py-1.5 text-[11px]"
                                :class="statusClass(ticket.status)"
                            >
                                {{ statusLabel(ticket.status) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                تاریخ ثبت
                            </span>

                            <span class="text-xs text-gray-700">
                                {{ formatDate(ticket.created_at) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                آخرین بروزرسانی
                            </span>

                            <span class="text-xs text-gray-700">
                                {{ formatDate(ticket.updated_at) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                تعداد پیام‌ها
                            </span>

                            <span class="text-xs font-bold text-gray-700">
                                {{ ticket.messages.length }}
                            </span>
                        </div>

                    </div>

                </div>

                <!-- User Info -->
                <div class="rounded-2xl border border-gray-200 bg-white p-6">

                    <h2 class="font-bold text-gray-900">
                        ثبت‌کننده درخواست
                    </h2>

                    <div class="mt-5 flex items-center gap-3">

                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gray-900 text-sm font-bold text-white">
                            {{ ticket.user.name.charAt(0) }}
                        </div>

                        <div class="min-w-0">

                            <p class="truncate text-sm font-bold text-gray-900">
                                {{ ticket.user.name }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                کاربر ثبت‌کننده
                            </p>

                        </div>

                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-5">

                        <p class="text-xs text-gray-400">
                            ایمیل
                        </p>

                        <p dir="ltr" class="mt-2 break-all text-sm text-gray-700">
                            {{ ticket.user.email }}
                        </p>

                    </div>

                </div>

                <!-- Help -->
                <div class="rounded-2xl bg-gray-900 p-6 text-white">

                    <div class="text-2xl">?</div>

                    <h3 class="mt-4 font-bold">
                        راهنمای پشتیبانی
                    </h3>

                    <p class="mt-3 text-xs leading-7 text-gray-400">
                        برای پیگیری درخواست خود می‌توانید از طریق همین صفحه مکالمات تیکت را مشاهده کنید.
                    </p>

                    <Link
                        href="/tickets"
                        class="mt-5 flex h-10 items-center justify-center rounded-lg bg-white text-xs font-bold text-gray-900 transition hover:bg-gray-200"
                    >
                        بازگشت به تیکت‌ها
                    </Link>

                </div>

            </div>

        </div>

    </div>
</template>
