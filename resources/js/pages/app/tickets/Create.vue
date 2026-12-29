
<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'

defineOptions({
    layout: AppLayout
})

// File Input Reference
const fileInput = ref<HTMLInputElement | null>(null)

// Form
const form = useForm({
    title: '',
    description: '',
    file: null as File | null,
})

// Client-side file validation
const fileError = ref('')

const allowedTypes = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
]

const maxFileSize = 10 * 1024 * 1024

// Select File
function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement
    const file = input.files?.[0] ?? null

    fileError.value = ''
    form.clearErrors('file')

    if (!file) {
        form.file = null
        return
    }

    // Validate file type
    if (!allowedTypes.includes(file.type)) {
        fileError.value = 'فرمت فایل انتخاب شده مجاز نیست.'
        form.file = null
        input.value = ''
        return
    }

    // Validate file size
    if (file.size > maxFileSize) {
        fileError.value = 'حجم فایل نباید بیشتر از ۱۰ مگابایت باشد.'
        form.file = null
        input.value = ''
        return
    }

    form.file = file
}

// Remove File
function removeFile() {
    form.file = null
    fileError.value = ''

    if (fileInput.value) {
        fileInput.value.value = ''
    }
}

// Submit Form Permission
function submit() {
    if (form.processing) return

    fileError.value = ''

    form.post('/app/tickets', {
        forceFormData: true,

        preserveScroll: true,

        onSuccess: () => {
            form.reset()
            removeFile()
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
    <Head title="ثبت تیکت جدید" />

    <div dir="rtl" class="space-y-7">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-gray-400">
            <Link href="/app/dashboard" class="hover:text-gray-900">
                داشبورد
            </Link>

            <span>/</span>

            <Link href="/tickets" class="hover:text-gray-900">
                تیکت‌های من
            </Link>

            <span>/</span>

            <span class="text-gray-800">
                ثبت تیکت جدید
            </span>
        </div>

        <!-- Header -->
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">
                ثبت تیکت جدید
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                درخواست خود را ثبت کنید تا توسط کارشناسان بررسی شود.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <!-- Form -->
            <div class="xl:col-span-2">

                <form
                    @submit.prevent="submit"
                    class="rounded-2xl border border-gray-200 bg-white p-5 md:p-8"
                >

                    <div class="mb-7 border-b border-gray-100 pb-5">

                        <h2 class="font-bold text-gray-900">
                            اطلاعات درخواست
                        </h2>

                        <p class="mt-2 text-xs text-gray-400">
                            فیلدهای ستاره‌دار الزامی هستند.
                        </p>

                    </div>

                    <div class="space-y-6">

                        <!-- Title -->
                        <div>

                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                موضوع تیکت
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                v-model="form.title"
                                type="text"
                                placeholder="موضوع درخواست خود را وارد کنید"
                                class="h-12 w-full rounded-xl border border-gray-200 px-4 text-sm outline-none transition focus:border-gray-900"
                                :class="{
                                    'border-red-500': form.errors.title
                                }"
                            />

                            <p
                                v-if="form.errors.title"
                                class="mt-2 text-xs text-red-500"
                            >
                                {{ form.errors.title }}
                            </p>

                        </div>

                        <!-- Description -->
                        <div>

                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                توضیحات درخواست
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                v-model="form.description"
                                rows="7"
                                maxlength="1000"
                                placeholder="مشکل یا درخواست خود را به طور کامل شرح دهید..."
                                class="w-full resize-none rounded-xl border border-gray-200 p-4 text-sm leading-7 outline-none transition focus:border-gray-900"
                                :class="{
                                    'border-red-500': form.errors.description
                                }"
                            ></textarea>

                            <div class="mt-2 flex justify-between">

                                <p
                                    v-if="form.errors.description"
                                    class="text-xs text-red-500"
                                >
                                    {{ form.errors.description }}
                                </p>

                                <span class="mr-auto text-xs text-gray-400">
                                    {{ form.description.length }} / 1000
                                </span>

                            </div>

                        </div>

                        <!-- File Upload -->
                        <div>

                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                فایل پیوست

                                <span class="text-xs font-normal text-gray-400">
                                    (اختیاری)
                                </span>
                            </label>

                            <label
                                for="ticket-file"
                                class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 px-5 py-8 text-center transition hover:border-gray-400"
                                :class="{
                                    'border-red-400': fileError || form.errors.file
                                }"
                            >

                                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-xl shadow-sm">
                                    ↑
                                </div>

                                <p class="text-sm font-semibold text-gray-700">
                                    برای انتخاب فایل کلیک کنید
                                </p>

                                <p class="mt-2 text-xs text-gray-400">
                                    PDF، JPG، PNG یا GIF
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    حداکثر حجم مجاز: ۱۰ مگابایت
                                </p>

                                <input
                                    id="ticket-file"
                                    ref="fileInput"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png,.gif"
                                    class="hidden"
                                    @change="handleFileChange"
                                    :disabled="form.processing"
                                />

                            </label>

                            <!-- Selected File -->
                            <div
                                v-if="form.file"
                                class="mt-3 flex items-center justify-between rounded-xl border border-gray-200 p-3"
                            >

                                <div class="flex min-w-0 items-center gap-3">

                                    <span class="text-xl">
                                        📎
                                    </span>

                                    <div class="min-w-0">

                                        <p class="truncate text-xs font-semibold text-gray-700">
                                            {{ form.file.name }}
                                        </p>

                                        <p class="mt-1 text-[10px] text-gray-400">
                                            {{
                                                (form.file.size / 1024 / 1024).toFixed(2)
                                            }}
                                            MB
                                        </p>

                                    </div>

                                </div>

                                <button
                                    type="button"
                                    @click="removeFile"
                                    :disabled="form.processing"
                                    class="mr-3 shrink-0 text-xs text-red-500 hover:text-red-700 disabled:opacity-50"
                                >
                                    حذف فایل
                                </button>

                            </div>

                            <!-- File Errors -->
                            <p
                                v-if="fileError"
                                class="mt-2 text-xs text-red-500"
                            >
                                {{ fileError }}
                            </p>

                            <p
                                v-else-if="form.errors.file"
                                class="mt-2 text-xs text-red-500"
                            >
                                {{ form.errors.file }}
                            </p>

                        </div>

                        <!-- Upload Progress -->
                        <div
                            v-if="form.progress"
                            class="rounded-xl border border-gray-100 bg-gray-50 p-4"
                        >

                            <div class="mb-3 flex items-center justify-between">

                                <span class="text-xs font-semibold text-gray-600">
                                    در حال بارگذاری فایل...
                                </span>

                                <span
                                    dir="ltr"
                                    class="text-xs font-bold text-gray-900"
                                >
                                    {{ form.progress.percentage }}%
                                </span>

                            </div>

                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200">

                                <div
                                    class="h-full rounded-full bg-gray-900 transition-all duration-200"
                                    :style="{
                                        width: `${form.progress.percentage}%`
                                    }"
                                ></div>

                            </div>

                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">

                        <Link
                            href="/tickets"
                            class="flex h-12 items-center justify-center rounded-xl border border-gray-200 px-6 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                            :class="{
                                'pointer-events-none opacity-50': form.processing
                            }"
                        >
                            انصراف
                        </Link>

                        <button
                            type="submit"
                            :disabled="form.processing || !!fileError"
                            class="flex h-12 items-center justify-center gap-2 rounded-xl bg-gray-900 px-7 text-sm font-bold text-white transition hover:bg-gray-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >

                            <template v-if="form.processing">

                                <span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>

                                در حال ارسال...

                            </template>

                            <template v-else>

                                ثبت تیکت

                                <span>←</span>

                            </template>

                        </button>

                    </div>

                </form>

            </div>

            <!-- Guide -->
            <div class="space-y-5">

                <div class="rounded-2xl border border-gray-200 bg-white p-6">

                    <h2 class="font-bold text-gray-900">
                        راهنمای ثبت تیکت
                    </h2>

                    <div class="mt-6 space-y-5">

                        <div class="flex gap-3">

                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-bold">
                                ۱
                            </span>

                            <p class="text-xs leading-6 text-gray-500">
                                موضوع درخواست را واضح و مختصر بنویسید.
                            </p>

                        </div>

                        <div class="flex gap-3">

                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-bold">
                                ۲
                            </span>

                            <p class="text-xs leading-6 text-gray-500">
                                مشکل خود را با جزئیات توضیح دهید.
                            </p>

                        </div>

                        <div class="flex gap-3">

                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-bold">
                                ۳
                            </span>

                            <p class="text-xs leading-6 text-gray-500">
                                در صورت نیاز، تصویر یا فایل مرتبط را پیوست کنید.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Support Card -->
                <div class="rounded-2xl bg-gray-900 p-6 text-white">

                    <div class="text-2xl">
                        ✉
                    </div>

                    <h3 class="mt-4 font-bold">
                        پشتیبانی کاربران
                    </h3>

                    <p class="mt-3 text-xs leading-7 text-gray-400">
                        پس از ثبت درخواست، کارشناسان آن را بررسی کرده و پاسخ خود را در بخش تیکت‌ها ثبت می‌کنند.
                    </p>

                </div>

            </div>

        </div>

    </div>
</template>
