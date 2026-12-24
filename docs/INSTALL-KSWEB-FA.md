# اجرای سایت تیزاندیش در KSWEB

این مخزن دو خروجی دارد: نسخه PHP برای KSWEB و نسخه HTML استاتیک برای GitHub Pages. برای اجرای محلی در گوشی، از نسخه PHP استفاده کن.

## نصب روی گوشی

1. ZIP مخزن را از GitHub دریافت و استخراج کن.
2. پوشه پروژه را در مسیر وب‌سرور قرار بده؛ برای نمونه `htdocs/tizandish-studio`. فایل `index.php` باید مستقیماً داخل همین پوشه باشد.
3. در KSWEB یکی از وب‌سرورها را اجرا کن.
4. نشانی متناسب با وب‌سرور را باز کن:
   - Lighttpd با پورت 8080: `http://127.0.0.1:8080/tizandish-studio/`
   - Apache با پورت 8000: `http://127.0.0.1:8000/tizandish-studio/`

اگر نام پوشه یا پورت متفاوت است، همان مقدار را در نشانی جایگزین کن.

## ویرایش سایت

- نام، توضیحات و راه‌های ارتباطی: `config/site.php`
- خدمات: `content/services.php`
- نمونه‌کارها: `content/projects.php`
- منابع کتابخانه: `content/resources.php`
- ظاهر: `assets/css/style.css`
- منوی موبایل و جست‌وجوی کتابخانه: `assets/js/app.js`

برای عمومی‌کردن یک پروژه، فقط پس از آماده‌بودن اطلاعات و تأیید انتشار، مقدار `visible` آن را در `content/projects.php` برابر `true` قرار بده.

## انتشار در GitHub Pages

GitHub Pages فایل PHP را اجرا نمی‌کند. گردش‌کار `.github/workflows/pages.yml` همان صفحه‌های PHP موجود را با PHP CLI به HTML تبدیل می‌کند و خروجی `dist/` را منتشر می‌کند. این کار کد اصلی را جایگزین نمی‌کند؛ نسخه KSWEB همچنان PHP باقی می‌ماند.

برای ساخت خروجی در محیط دارای PHP CLI:

```bash
php scripts/build-static.php
```

## پیش‌نیازها و نکات

- نسخه PHP 8.0 یا جدیدتر پیشنهاد می‌شود.
- نسخه PHP به دیتابیس، Composer، Node.js یا CDN نیاز ندارد.
- اسکریپت ساخت استاتیک به PHP CLI و قابلیت `proc_open` نیاز دارد؛ GitHub Actions این محیط را فراهم می‌کند.
- رمز، توکن یا اطلاعات خصوصی را به مخزن عمومی اضافه نکن.


## فعال‌سازی انتشار آنلاین (فقط بار اول)

1. در GitHub مخزن `tizandish-studio` را باز کن.
2. وارد **Settings → Pages** شو.
3. در بخش **Build and deployment**، مقدار **Source** را روی **GitHub Actions** قرار بده.
4. پس از ادغام نسخه آماده انتشار در شاخه `main`، گردش‌کار `Build and publish Tizandish Studio` خروجی استاتیک را می‌سازد و منتشر می‌کند.
5. نتیجه را از زبانه **Actions** و وضعیت محیط **github-pages** بررسی کن.

GitHub Pages فایل PHP را اجرا نمی‌کند؛ به همین دلیل این پروژه با حفظ نسخه PHP برای KSWEB، از خروجی HTML استاتیک استفاده می‌کند.
