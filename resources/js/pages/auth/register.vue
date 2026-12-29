<script setup lang="ts">

import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const register = () => {

    form.post('/auth/register', {

        preserveScroll: true,

        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },

    });

};

</script>

<template>

    <Head title="ثبت‌نام" />

    <section
        class="min-h-screen flex items-center justify-center bg-white px-5 py-16"
        dir="rtl"
    >
        <div class="w-full max-w-md">

            <!-- Header -->

            <div class="text-center mb-10">

                <h1 class="text-3xl font-extrabold text-black mb-3">
                    ایجاد حساب کاربری
                </h1>

                <p class="text-sm text-gray-500">
                    برای ثبت‌نام اطلاعات زیر را وارد کنید.
                </p>

            </div>

            <!-- Register Form -->

            <form
                @submit.prevent="register"
                class="space-y-6"
            >

                <!-- Name -->

                <div class="space-y-2">

                    <label
                        for="name"
                        class="block text-sm font-semibold text-black"
                    >
                        نام و نام خانوادگی
                    </label>

                    <input
                        v-model="form.name"
                        type="text"
                        id="name"
                        autocomplete="name"
                        placeholder="نام و نام خانوادگی خود را وارد کنید"
                        :class="form.errors.name ? 'border-red-500' : 'border-gray-200'"
                        class="w-full h-14 px-4 rounded-xl border bg-white text-sm text-black placeholder:text-gray-400 outline-none transition focus:border-black focus:ring-1 focus:ring-black"
                    />

                    <p
                        v-if="form.errors.name"
                        class="text-xs text-red-500"
                    >
                        {{ form.errors.name }}
                    </p>

                </div>

                <!-- Email -->

                <div class="space-y-2">

                    <label
                        for="email"
                        class="block text-sm font-semibold text-black"
                    >
                        ایمیل
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        id="email"
                        autocomplete="email"
                        placeholder="ایمیل خود را وارد کنید"
                        :class="form.errors.email ? 'border-red-500' : 'border-gray-200'"
                        class="w-full h-14 px-4 rounded-xl border bg-white text-sm text-black placeholder:text-gray-400 outline-none transition focus:border-black focus:ring-1 focus:ring-black"
                    />

                    <p
                        v-if="form.errors.email"
                        class="text-xs text-red-500"
                    >
                        {{ form.errors.email }}
                    </p>

                </div>

                <!-- Password -->

                <div class="space-y-2">

                    <label
                        for="password"
                        class="block text-sm font-semibold text-black"
                    >
                        رمز عبور
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        id="password"
                        autocomplete="new-password"
                        placeholder="رمز عبور خود را وارد کنید"
                        :class="form.errors.password ? 'border-red-500' : 'border-gray-200'"
                        class="w-full h-14 px-4 rounded-xl border bg-white text-sm text-black placeholder:text-gray-400 outline-none transition focus:border-black focus:ring-1 focus:ring-black"
                    />

                    <p
                        v-if="form.errors.password"
                        class="text-xs text-red-500"
                    >
                        {{ form.errors.password }}
                    </p>

                </div>

                <!-- Password Confirmation -->

                <div class="space-y-2">

                    <label
                        for="password_confirmation"
                        class="block text-sm font-semibold text-black"
                    >
                        تکرار رمز عبور
                    </label>

                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        id="password_confirmation"
                        autocomplete="new-password"
                        placeholder="رمز عبور خود را مجدداً وارد کنید"
                        :class="form.errors.password_confirmation ? 'border-red-500' : 'border-gray-200'"
                        class="w-full h-14 px-4 rounded-xl border bg-white text-sm text-black placeholder:text-gray-400 outline-none transition focus:border-black focus:ring-1 focus:ring-black"
                    />

                    <p
                        v-if="form.errors.password_confirmation"
                        class="text-xs text-red-500"
                    >
                        {{ form.errors.password_confirmation }}
                    </p>

                </div>

                <!-- Submit -->

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full h-14 rounded-xl bg-black text-white text-sm font-bold transition hover:bg-gray-800 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                >

                    {{ form.processing ? 'در حال ثبت‌نام...' : 'ثبت‌نام' }}

                </button>

            </form>

            <!-- Login -->

            <div class="mt-8 text-center">

                <p class="text-sm text-gray-500">

                    قبلاً حساب کاربری ساخته‌اید؟

                    <Link
                        href="/login"
                        class="font-bold text-black hover:underline underline-offset-4"
                    >
                        وارد شوید
                    </Link>

                </p>

            </div>

        </div>

    </section>

</template>
