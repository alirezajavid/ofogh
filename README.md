# افق

بازی ریاضی فارسی برای دانش‌آموزان دبستان. فرانت Quasar در `frontend/` و Laravel در `backend/` است.

## نیازمندی‌ها

PHP 8.2 یا بالاتر با افزونه‌های Laravel، شامل PDO MySQL، Mbstring، DOM و XMLWriter، به‌همراه Composer، Node.js 20.19+ یا 22.12+، MySQL، WeasyPrint و قلم Noto Sans Arabic. اجرای فرایند WeasyPrint باید برای worker مجاز باشد. نمونهٔ استقرار برای Linux، Nginx و PHP-FPM است.

## اجرای محلی

۱. در `backend/` دستور `composer install` را اجرا کنید، `.env.example` را به `.env` کپی کنید و کلید را با `php artisan key:generate` بسازید.

۲. تنظیمات اتصال MySQL را در `.env` وارد کنید. برای اجرای محلی `APP_URL=http://localhost:5173` مناسب است. برای تست اسکن از گوشی، یک URL قابل دسترسی از گوشی بگذارید.

۳. در همان پوشه:

```sh
php artisan migrate
php artisan ofogh:teacher 'خانم طوسی' teacher@example.org
php artisan serve
```

۴. سرور صف را در یک ترمینال جدا اجرا کنید: `php artisan queue:work --timeout=105`. اگر WeasyPrint خارج از PATH است، مسیر مطلق آن را با `WEASYPRINT_BIN` در `.env` تنظیم کنید.

۵. در `frontend/` دستورهای `npm ci` و `npm run dev` را اجرا کنید. فرم ورود در `http://localhost:5173` باز می‌شود.

## سرور و cron

- پروژه را در `/srv/ofogh/source` بگیرید. کاربر دپلوی باید بتواند در `/srv/ofogh` بنویسد. کاربر PHP و worker نیز باید بتوانند نسخه‌ها و فایل تنظیمات را بخوانند و در `shared/storage` بنویسند. پوشهٔ releases را با گروه مشترک PHP و دپلوی و مجوز ۲۷۵۰ بسازید تا گروه فایل‌ها به نسخه‌های جدید منتقل شود.
- یک دیتابیس و کاربر اختصاصی MySQL بسازید. فایل `/srv/ofogh/shared/.env` را از فایل نمونه بسازید و `APP_ENV=production`، `APP_DEBUG=false`، `SESSION_SECURE_COOKIE=true`، `QUEUE_CONNECTION=database`، `DB_CONNECTION=mysql` و اطلاعات دیتابیس را تنظیم کنید. `APP_URL` باید دامنهٔ ثابت و HTTPS باشد تا QRهای چاپ‌شده برای گوشی‌ها کار کنند. یک APP_KEY پایدار بسازید.
- پوشهٔ `/srv/ofogh/shared/storage` را از ساختار `backend/storage` ایجاد کنید. نمونهٔ Nginx و واحد systemd را از `deploy/` با مسیرهای سرور تنظیم کنید.
- یک بار `/srv/ofogh/source/deploy/update.sh` را اجرا کنید و سپس واحد worker را فعال کنید. حساب معلم را از مسیر `/srv/ofogh/current/backend` با دستور بالا بسازید.
- در crontab کاربر دپلوی، مسیر ابزارهای PHP، Node و Composer را در PATH قرار دهید:

```cron
*/2 * * * * OFOGH_HEALTH_URL=https://your-domain.example/up /srv/ofogh/source/deploy/update.sh >> /srv/ofogh/deploy.log 2>&1
```

اسکریپت با قفل، آخرین کامیت main را آماده می‌کند. قبل از جابه‌جایی نسخه، فرانت را بیلد و بک‌اند را نصب می‌کند و migrationها را اجرا می‌کند. برگشت symlink تغییرات MySQL را برنمی‌گرداند. از MySQL و shared/storage نسخهٔ پشتیبان بگیرید و migrationهای سازگار با نسخهٔ قبلی بنویسید. به‌روزرسانی خود اسکریپت اجرایی در پوشهٔ source از انتشار برنامه جداست.

## قواعد نسخهٔ اول

- برگهٔ عمومی مشترک با نام و QR جدا برای هر دانش‌آموز. نتیجهٔ تقسیم برای رمز، خارج‌قسمت است. درصد عملیات به نزدیک‌ترین تعداد سؤال گرد می‌شود.
- بازی شامل ۵۸ ضرب مرتب با جواب دورقمی است. پاسخ‌ها و مهلت ۱۰ ثانیه سمت سرور ثبت می‌شوند. سؤال‌های غلط یا تمام‌شده ابتدا مرور می‌شوند و پس از دو پاسخ درست در دو جلسه از اولویت خارج می‌شوند.
- گزارش مهارت بر اساس حداقل ۴ ترکیب تمرین‌شده در هر پایه و نرخ درستی است. آستانه‌های اولیه ۸۵٪ و ۶۵٪ هستند. سرعت، تعداد غلط‌ها، پایان زمان و تاریخچهٔ مرور جدا دیده می‌شوند.


## فونت رابط

رابط از B Nazanin نصب‌شده روی دستگاه یا فایل `storage/app/private/fonts/BNazanin.ttf` استفاده می‌کند.
برای استقرار فعلی، نسخهٔ دارای مجوز فونت را در `/var/www/javid/tina/shared/storage/app/private/fonts/BNazanin.ttf` با دسترسی خواندن برای PHP-FPM قرار دهید. مسیر مشترک بین به‌روزرسانی‌ها حفظ می‌شود. در نبود فونت، رابط با فونت سیستم نمایش داده می‌شود.
