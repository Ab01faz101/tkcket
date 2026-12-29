<div align="center">

# سامانه مدیریت تیکت

**سامانه ثبت، بررسی، تأیید و ارسال درخواست‌ها به وب‌سرویس**

<p>
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-13.17-FF2D20?logo=laravel&logoColor=white" alt="Laravel"></a>
  <a href="https://vuejs.org"><img src="https://img.shields.io/badge/Vue.js-3.5-4FC08D?logo=vuedotjs&logoColor=white" alt="Vue.js"></a>
  <a href="https://inertiajs.com"><img src="https://img.shields.io/badge/Inertia.js-3.0-9553E9?logo=inertia&logoColor=white" alt="Inertia.js"></a>
  <a href="https://www.typescriptlang.org"><img src="https://img.shields.io/badge/TypeScript-5.2-3178C6?logo=typescript&logoColor=white" alt="TypeScript"></a>
  <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-4.3-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS"></a>
  <a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP"></a>
</p>

**مخزن پروژه:** [Ab01faz101/tkcket](https://github.com/Ab01faz101/tkcket)

</div>

---

## معرفی پروژه

این پروژه یک سامانه مدیریت تیکت است که امکان ثبت درخواست توسط کاربران، بررسی و تأیید مرحله‌ای توسط مدیران و ارسال نهایی درخواست به وب‌سرویس را فراهم می‌کند.

فرایند بررسی تیکت در دو مرحله مدیریتی انجام می‌شود:

1. مدیر اول، تیکت را بررسی و تأیید اولیه می‌کند.
2. پس از تأیید اولیه، مدیر دوم بررسی نهایی را انجام داده و پاسخ را از طریق وب‌سرویس ارسال می‌کند.

## فناوری‌ها و نسخه‌های اصلی

| فناوری | نسخه / ابزار |
|---|---|
| PHP | `^8.3` |
| Laravel | `^13.17` |
| Inertia.js Laravel | `^3.0` |
| Vue.js | `^3.5.13` |
| Inertia.js Vue 3 | `^3.0.0` |
| TypeScript | `^5.2.2` |
| Tailwind CSS | `^4.3.5` |
| Vite Plus | ابزار ساخت و اجرای فرانت‌اند |

## پیش‌نیازها

پیش از نصب پروژه، موارد زیر را روی سیستم نصب کنید:

- PHP نسخه 8.3 یا بالاتر، مطابق محدودیت‌های پروژه
- Composer
- Node.js و npm
- پایگاه داده مورد استفاده پروژه (برای مثال MySQL)
- Git

## دریافت پروژه

```bash
git clone https://github.com/Ab01faz101/tkcket.git
cd tkcket
```

## نصب و راه‌اندازی

### ۱. نصب وابستگی‌های PHP

```bash
composer install
```

### ۲. ایجاد فایل تنظیمات محیطی

در ویندوز:

```bash
copy .env.example .env
```

در Linux و macOS:

```bash
cp .env.example .env
```

### ۳. تنظیم اتصال پایگاه داده

اطلاعات اتصال پایگاه داده را در فایل `.env` وارد کنید. نمونه تنظیمات برای MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticket
DB_USERNAME=root
DB_PASSWORD=
```

مقادیر بالا نمونه هستند و باید با تنظیمات محیط اجرا مطابقت داشته باشند.

### ۴. تولید کلید برنامه

```bash
php artisan key:generate
```

### ۵. اجرای Migrationها

```bash
php artisan migrate
```

### ۶. اجرای Seederها

برای ایجاد داده‌های اولیه و حساب‌های تعریف‌شده در Seederهای پروژه:

```bash
php artisan db:seed
```

برای اجرای Migrationها و Seederها به‌صورت متوالی:

```bash
php artisan migrate --seed
```

> **توجه:** اجرای مجدد Seederها ممکن است داده‌های اولیه را دوباره ایجاد کند؛ رفتار Seederهای پروژه را بررسی کنید. دستور `migrate:fresh` تمام جدول‌ها را حذف می‌کند و نباید روی پایگاه داده دارای اطلاعات مهم اجرا شود.

### ۷. نصب وابستگی‌های فرانت‌اند

```bash
npm install
```

## اجرای پروژه

### روش پیشنهادی

در صورت تعریف اسکریپت `dev` در `composer.json`، سرویس‌های توسعه را با دستور زیر اجرا کنید:

```bash
composer run dev
```

این دستور مطابق تنظیمات `composer.json` پروژه اجرا می‌شود. در صورت اجرا نشدن Vite یا سایر سرویس‌ها، آن‌ها را جداگانه اجرا کنید.

### اجرای جداگانه سرویس‌ها

ترمینال اول ــ سرور Laravel:

```bash
php artisan serve
```

ترمینال دوم ــ فرانت‌اند:

```bash
npm run dev
```

ترمینال سوم ــ پردازش صف‌ها (در صورت استفاده پروژه از صف دیتابیس):

```bash
php artisan queue:work database --tries=0 --timeout=600
```

سپس آدرسی را که Laravel در ترمینال نمایش می‌دهد (معمولاً `http://127.0.0.1:8000`) در مرورگر باز کنید.

### ساخت نسخه Production

```bash
npm run build
```

برای پردازش صف‌ها در محیط اجرا، Worker باید به‌عنوان یک پردازش مستقل و پایدار اجرا شود؛ اجرای `queue:work` بخشی از فرایند Build فرانت‌اند نیست.

## حساب‌های کاربری اولیه

پس از اجرای Seederهای پروژه، حساب‌های زیر برای آزمایش فرایند مدیریتی در نظر گرفته شده‌اند:

| نقش | نام کاربری | رمز عبور |
|---|---|---|
| مدیر اول ــ تأیید اولیه | `admin@gmail.com` | `admin123` |
| مدیر دوم ــ تأیید نهایی و ارسال به وب‌سرویس | `admin2@gmail.com` | `admin123` |

> **هشدار امنیتی:** این اطلاعات صرفاً برای محیط توسعه و آزمایش هستند. پیش از استقرار پروژه در محیط عملیاتی، رمزهای عبور را تغییر دهید و از انتشار اطلاعات ورود واقعی در مخزن عمومی خودداری کنید.

## راهنمای گردش کار سامانه

فرایند اصلی استفاده از سامانه به ترتیب زیر است:

<ol>
  <li><strong>ثبت‌نام کاربر:</strong> کاربر حساب کاربری خود را در سامانه ایجاد می‌کند.</li>
  <li><strong>ورود کاربر:</strong> کاربر با حساب خود وارد سامانه می‌شود.</li>
  <li><strong>ثبت تیکت:</strong> کاربر درخواست یا تیکت موردنظر را ثبت می‌کند.</li>
  <li><strong>ورود مدیر اول:</strong> مدیر اول با حساب <code>admin@gmail.com</code> وارد سامانه می‌شود.</li>
  <li><strong>تأیید اولیه:</strong> مدیر اول تیکت ثبت‌شده را بررسی و در صورت تأیید، آن را به مرحله بعد ارجاع می‌دهد.</li>
  <li><strong>ورود مدیر دوم:</strong> مدیر دوم با حساب <code>admin2@gmail.com</code> وارد سامانه می‌شود.</li>
  <li><strong>تأیید نهایی و ارسال:</strong> مدیر دوم تیکت تأییدشده را بررسی نهایی کرده و پاسخ را از طریق وب‌سرویس ارسال می‌کند.</li>
</ol>

```text
ثبت‌نام کاربر
      |
      v
ورود کاربر و ثبت تیکت
      |
      v
بررسی توسط مدیر اول
      |
      v
تأیید اولیه تیکت
      |
      v
بررسی توسط مدیر دوم
      |
      v
تأیید نهایی و ارسال پاسخ به وب‌سرویس
```

## دستورات پرکاربرد

| دستور | کاربرد |
|---|---|
| `composer install` | نصب وابستگی‌های PHP |
| `php artisan key:generate` | تولید کلید برنامه |
| `php artisan migrate` | اجرای Migrationها |
| `php artisan db:seed` | اجرای Seederها |
| `php artisan migrate --seed` | اجرای Migration و Seeder |
| `php artisan serve` | اجرای سرور توسعه Laravel |
| `php artisan queue:work database --tries=0 --timeout=600` | اجرای پردازش صف دیتابیس |
| `npm install` | نصب وابستگی‌های فرانت‌اند |
| `npm run dev` | اجرای محیط توسعه فرانت‌اند |
| `npm run build` | ساخت خروجی Production |
| `composer run dev` | اجرای اسکریپت توسعه تعریف‌شده در Composer |

## نکات مهم

- پیش از اجرای Migration، اتصال پایگاه داده در فایل `.env` را بررسی کنید.
- فایل `.env` و اطلاعات محرمانه را در مخزن Git قرار ندهید.
- برای نصب وابستگی‌ها از فایل‌های قفل‌شده پروژه، یعنی `composer.lock` و `package-lock.json`، استفاده کنید.
- برای کارکرد صحیح ارسال‌های مبتنی بر صف، پردازشگر Queue باید فعال باشد.
- تنظیمات و دسترسی وب‌سرویس باید در محیط اجرا به‌درستی پیکربندی شده باشند.
- نسخه‌های دقیق وابستگی‌ها را می‌توانید در فایل‌های `composer.json` و `package.json` بررسی کنید.

## مشارکت و گزارش مشکل

برای مشاهده کد منبع، ثبت Issue یا مشارکت در توسعه پروژه به مخزن زیر مراجعه کنید:

[مشاهده مخزن پروژه در GitHub](https://github.com/Ab01faz101/tkcket)
