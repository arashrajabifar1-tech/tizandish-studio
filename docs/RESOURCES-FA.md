# منابع آماده برای سایت تیزاندیش

کتابخانه قابل جست‌وجوی سایت از فایل `content/resources.php` تغذیه می‌شود. صفحه کتابخانه، لینک‌های رسمی منابع را نشان می‌دهد؛ سورس ثالث را بدون بررسی مجوز و امنیت کپی یا بازتوزیع نمی‌کنیم.

## CMSهای PHP

- **Bludit** — انتخاب پیشنهادی برای بررسی پنل مدیریت سبک و فایل‌محور: https://github.com/bludit/bludit
- **WonderCMS** — گزینه بسیار کوچک برای وب‌سایت‌های ساده: https://github.com/WonderCMS/wondercms
- **Grav** — CMS فایل‌محور با اکوسیستم بزرگ‌تر قالب و افزونه: https://github.com/getgrav/grav

## قالب‌ها و رابط کاربری

- قالب‌های رسمی Bludit: https://themes.bludit.com/
- Start Bootstrap: https://startbootstrap.com/
- HTML5 UP: https://html5up.net/
- Tabler: https://github.com/tabler/tabler
- AdminLTE: https://github.com/ColorlibHQ/AdminLTE

## افزونه‌ها و ابزارها

- افزونه‌های رسمی Bludit: https://plugins.bludit.com/
- Pico CSS: https://github.com/picocss/pico

## قواعد انتخاب و نصب

1. تاریخ آخرین به‌روزرسانی، نسخه و سازگاری با PHP و CMS را بررسی کن.
2. فایل LICENSE و مجوز فونت، عکس، آیکون و assetها را بخوان.
3. ابتدا در نسخه آزمایشی نصب و تست کن؛ افزونه‌ها دسترسی بالقوه به محتوا و فایل‌های سایت دارند.
4. ابزارهای هم‌پوشان یا سنگین را هم‌زمان نصب نکن.
5. اگر مجوز بازتوزیع اجازه نمی‌دهد، فقط لینک رسمی و دستور نصب را نگه دار.
6. توکن GitHub یا اطلاعات ورود را داخل کد سایت، مخزن عمومی یا فایل‌های قابل دانلود قرار نده.

## معماری کتابخانه

- داده‌ها: `content/resources.php`
- صفحه نمایش و فیلترها: بخش `library` در `index.php`
- جست‌وجو و فیلتر سمت مرورگر: `assets/js/app.js`
- استایل کارت‌ها و فیلترها: `assets/css/style.css`

مستندات رسمی Bludit: https://docs.bludit.com/en/
