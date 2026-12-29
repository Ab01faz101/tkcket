<script setup lang="ts">
import {Head , useForm , Link} from '@inertiajs/vue3';

const form = useForm({
    email : '',
    password : ''
});

const login = ()=>{
    form.post("/auth/login" , {
        preserveScroll: true,
    })
}

</script>

<template>
    <section class="min-h-screen flex items-center justify-center bg-white px-5 py-16" dir="rtl">
        <div class="w-full max-w-md">

            <!-- Header -->
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-black mb-3">
                    خوش برگشتی!
                </h1>
                <p class="text-sm text-gray-500">
                    برای ورود به حساب کاربری خود اطلاعات زیر را وارد کنید.
                </p>
            </div>

            <!-- Login Form -->
            <form
                @submit.prevent="login"
                class="space-y-6">

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-black">
                        ایمیل یا نام کاربری
                    </label>
                    <input
                        type="text"
                        id="email"
                        v-model="form.email"
                        :class="form.errors.email ? 'text-red-500' : ''"
                        placeholder="ایمیل یا نام کاربری خود را وارد کنید"
                        class="w-full h-14 px-4 rounded-xl border border-gray-200 bg-white text-sm text-black placeholder:text-gray-400 outline-none transition focus:border-black focus:ring-1 focus:ring-black"
                    >

                    <p v-if="form.errors.email" class="text-xs text-red-500">
                        {{ form.errors.email }}
                    </p>
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-sm font-semibold text-black">
                            رمز عبور
                        </label>
                        <a href="/forgot-password" class="text-xs text-gray-500 hover:text-black transition">
                            فراموشی رمز عبور؟
                        </a>
                    </div>

                    <input
                        type="password"
                        id="password"
                        v-model="form.password"
                        :class="form.errors.password ? 'border-red-500' : 'border-gray-200'"

                        placeholder="رمز عبور خود را وارد کنید"
                        class="w-full h-14 px-4 rounded-xl border border-gray-200 bg-white text-sm
                        text-black placeholder:text-gray-400 outline-none transition
                        focus:border-black focus:ring-1 focus:ring-black"
                    >

                    <p v-if="form.errors.password" class="text-xs text-red-500">
                        {{ form.errors.password }}
                    </p>
                </div>



                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full h-14 rounded-xl bg-black text-white text-sm font-bold transition hover:bg-gray-800 active:scale-[0.98]"
                >
                    ورود به حساب کاربری
                </button>

            </form>

            <!-- Register -->
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500">
                    هنوز حساب کاربری ندارید؟
                    <Link href="/register" class="font-bold text-black hover:underline underline-offset-4">
                        ثبت‌نام کنید
                    </Link>
                </p>
            </div>

        </div>
    </section>
</template>
inertia
