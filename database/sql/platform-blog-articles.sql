-- OctoShop platform blog tutorial articles
-- Repository: mr-masoud-momeni/cms-9
-- Target branch: feature/platform-blog
-- Import this file through phpMyAdmin > SQL.
-- Author: users.id = 1
-- Platform articles: shop_id = NULL
-- Default image must exist at public/upload/images/default/post.webp
-- Re-running this script skips platform articles with an existing matching slug.
-- No schema changes or migrations are performed.

SET NAMES utf8mb4;
START TRANSACTION;

-- 1. راهنمای شروع کار با پنل فروشنده اکتوشاپ
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'راهنمای شروع کار با پنل فروشنده اکتوشاپ', '<p>پنل فروشنده مرکز مدیریت فروشگاه شما در اکتوشاپ است. از این بخش می‌توانید محصولات و مقاله‌های فروشگاه را ثبت و ویرایش کنید، سفارش‌ها را بررسی کنید و تنظیمات مربوط به فروشگاه و روش‌های پرداخت را مدیریت کنید.</p>
<h2>از کجا شروع کنیم؟</h2>
<p>بعد از ورود به پنل، ابتدا مشخصات فروشگاه و روش دریافت وجه را بررسی کنید. سپس چند محصول را با عنوان، توضیحات، تصویر، قیمت و موجودی دقیق ثبت کنید. در پایان، ویترین فروشگاه را باز کنید و نمایش اطلاعات را از دید مشتری بررسی کنید.</p>
<h2>بخش‌های پرکاربرد پنل</h2>
<ul><li><strong>محصولات:</strong> ثبت، ویرایش و مدیریت موجودی کالاها.</li><li><strong>مقاله‌ها:</strong> انتشار راهنما و محتوای مرتبط با فروشگاه.</li><li><strong>سفارش‌ها:</strong> بررسی سفارش‌ها و پیگیری وضعیت پرداخت و ارسال.</li><li><strong>تنظیمات فروشگاه:</strong> مدیریت اطلاعات و ظاهر پایه ویترین.</li><li><strong>روش‌های پرداخت:</strong> تنظیم پرداخت آنلاین یا کارت‌به‌کارت.</li></ul>
<p>پیشنهاد می‌کنیم قبل از معرفی فروشگاه به مشتریان، یک سفارش آزمایشی ثبت کنید تا با روند خرید و مدیریت سفارش آشنا شوید.</p>', 'octoshop-seller-dashboard-guide', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'octoshop-seller-dashboard-guide'
);

-- 2. تکمیل اطلاعات و تنظیمات فروشگاه در اکتوشاپ
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'تکمیل اطلاعات و تنظیمات فروشگاه در اکتوشاپ', '<p>اطلاعات فروشگاه به مشتری کمک می‌کند کسب‌وکار شما را بشناسد و با اطمینان بیشتری خرید کند. از بخش تنظیمات پنل فروشنده، اطلاعات اصلی ویترین را بررسی و تکمیل کنید.</p>
<h2>چه مواردی را بررسی کنیم؟</h2>
<ul><li><strong>نام فروشگاه:</strong> نامی روشن و قابل تشخیص انتخاب کنید.</li><li><strong>توضیحات فروشگاه:</strong> در چند جمله توضیح دهید چه محصولاتی عرضه می‌کنید و مشتری چه انتظاری می‌تواند داشته باشد.</li><li><strong>لوگو:</strong> تصویری واضح و متناسب با هویت بصری برند بارگذاری کنید.</li><li><strong>هزینه ارسال:</strong> مبلغ ارسال را مطابق شیوه فروش خود تنظیم کنید.</li></ul>
<p>بعد از ذخیره تغییرات، صفحه اصلی فروشگاه را باز کنید و از درست نمایش داده‌شدن اطلاعات مطمئن شوید. اطلاعات تماس یا شرایطی را که در پنل برای آن‌ها فیلدی وجود ندارد، در توضیحات مناسب فروشگاه درج کنید.</p>', 'edit-octoshop-store-settings', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'edit-octoshop-store-settings'
);

-- 3. آموزش افزودن محصول به فروشگاه اکتوشاپ
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'آموزش افزودن محصول به فروشگاه اکتوشاپ', '<p>برای نمایش یک کالا در ویترین فروشگاه، از بخش محصولات پنل فروشنده گزینه افزودن محصول را انتخاب کنید. اطلاعات دقیق باعث می‌شود مشتری محصول را بهتر بشناسد و پیش از سفارش پاسخ پرسش‌های اصلی خود را پیدا کند.</p>
<h2>اطلاعات محصول</h2>
<ul><li><strong>عنوان:</strong> نام دقیق و قابل فهم محصول.</li><li><strong>توضیحات:</strong> ویژگی‌ها، کاربرد، جنس، ابعاد یا نکات مهم کالا.</li><li><strong>تصویر:</strong> تصویر واضح و مرتبط با محصول؛ هنگام ثبت محصول بارگذاری تصویر لازم است.</li><li><strong>قیمت:</strong> مبلغ فروش محصول.</li><li><strong>واحد:</strong> واحد فروش یا شمارش کالا.</li><li><strong>موجودی:</strong> تعداد قابل فروش.</li></ul>
<h2>قبل از ذخیره</h2>
<p>عنوان و توضیحات را بازبینی کنید، از خوانا بودن تصویر مطمئن شوید و موجودی را با تعداد واقعی کالا هماهنگ نگه دارید. اگر فروش شما در کانال‌های دیگری هم انجام می‌شود، موجودی فروشگاه را پس از هر تغییر به‌روزرسانی کنید.</p>', 'add-product-to-octoshop', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'add-product-to-octoshop'
);

-- 4. ویرایش قیمت و موجودی محصولات
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'ویرایش قیمت و موجودی محصولات', '<p>قیمت و موجودی باید با وضعیت واقعی کالا هماهنگ باشد. اطلاعات قدیمی ممکن است باعث ثبت سفارش با قیمت نادرست یا برای کالای ناموجود شود.</p>
<h2>به‌روزرسانی محصول</h2>
<p>در فهرست محصولات پنل فروشنده، محصول موردنظر را باز کنید و قیمت، واحد یا موجودی آن را اصلاح کنید. پس از ذخیره، ویترین را بررسی کنید تا مطمئن شوید تغییرات درست نمایش داده می‌شوند.</p>
<h2>رزرو موقت موجودی</h2>
<p>در جریان ثبت سفارش، موجودی موردنیاز برای مدت کوتاهی رزرو می‌شود تا از فروش هم‌زمان همان موجودی جلوگیری شود. زمان رزرو عادی پنج دقیقه است. در پرداخت کارت‌به‌کارت، پس از ثبت رسید توسط خریدار، سفارش تا زمان بررسی فروشنده در وضعیت انتظار تأیید قرار می‌گیرد و رزرو موجودی حفظ می‌شود.</p>
<p>اگر فروش خارج از سایت انجام شد یا کالایی دوباره تأمین شد، موجودی پنل را نیز به‌روز کنید.</p>', 'update-product-price-and-stock', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'update-product-price-and-stock'
);

-- 5. تنظیم پرداخت آنلاین در فروشگاه
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'تنظیم پرداخت آنلاین در فروشگاه', '<p>با فعال‌کردن درگاه پرداخت آنلاین، مشتری می‌تواند هزینه سفارش را از مسیر پرداخت بانکی پرداخت کند. برای این کار ابتدا باید از ارائه‌دهنده درگاه، سرویس و اطلاعات اتصال موردنیاز را دریافت کرده باشید.</p>
<h2>مراحل کلی راه‌اندازی</h2>
<ol><li>وارد پنل فروشنده شوید و بخش تنظیمات پرداخت یا درگاه‌ها را باز کنید.</li><li>درگاه موردنظر را انتخاب کنید.</li><li>اطلاعاتی را که شرکت ارائه‌دهنده درگاه در اختیار شما قرار داده، در فیلدهای مربوط وارد کنید.</li><li>تنظیمات را ذخیره کنید.</li></ol>
<h2>نکات مهم</h2>
<p>اطلاعات اتصال درگاه محرمانه هستند و نباید در اختیار افراد غیرمجاز قرار بگیرند. پس از تنظیم، یک خرید آزمایشی انجام دهید و مسیر پرداخت و بازگشت به فروشگاه را بررسی کنید. اگر درگاه خطا می‌دهد، ابتدا صحت اطلاعات اتصال و فعال‌بودن سرویس را از ارائه‌دهنده پیگیری کنید.</p>', 'setup-online-payment-octoshop', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'setup-online-payment-octoshop'
);

-- 6. فعال‌سازی و مدیریت پرداخت کارت‌به‌کارت
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'فعال‌سازی و مدیریت پرداخت کارت‌به‌کارت', '<p>اگر می‌خواهید مشتری مبلغ سفارش را مستقیم به کارت بانکی فروشگاه واریز کند، می‌توانید روش پرداخت کارت‌به‌کارت را در پنل تنظیم کنید.</p>
<h2>ثبت اطلاعات بانکی</h2>
<p>در بخش کارت‌به‌کارت، اطلاعات حسابی را که برای دریافت وجه سفارش‌ها در نظر گرفته‌اید وارد و ذخیره کنید. شماره کارت و نام صاحب حساب را با دقت بررسی کنید تا مشتری هنگام واریز دچار اشتباه نشود.</p>
<h2>روند پرداخت مشتری</h2>
<ol><li>مشتری در زمان ثبت سفارش، روش کارت‌به‌کارت را انتخاب می‌کند.</li><li>اطلاعات پرداخت و مبلغ سفارش را مشاهده می‌کند.</li><li>پس از واریز وجه، تصویر رسید را در فرم مربوط بارگذاری و ثبت می‌کند.</li></ol>
<h2>بررسی رسید در پنل فروشنده</h2>
<p>پس از ثبت رسید، پرداخت برای بررسی فروشنده در انتظار تأیید قرار می‌گیرد. تصویر رسید و مبلغ سفارش را با تراکنش بانکی تطبیق دهید و سپس پرداخت را تأیید یا رد کنید. تنها پس از اطمینان از دریافت وجه، پرداخت را تأیید کنید.</p>', 'card-to-card-payment-octoshop', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'card-to-card-payment-octoshop'
);

-- 7. بررسی سفارش‌ها و تأیید پرداخت مشتریان
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'بررسی سفارش‌ها و تأیید پرداخت مشتریان', '<p>سفارش‌های ثبت‌شده در بخش سفارش‌های پنل فروشنده قابل بررسی هستند. برای هر سفارش، اطلاعات خریدار، اقلام سفارش و وضعیت پرداخت را بررسی کنید و وضعیت سفارش را مطابق کاری که واقعاً انجام داده‌اید به‌روزرسانی کنید.</p>
<h2>رسیدگی به پرداخت کارت‌به‌کارت</h2>
<p>وقتی خریدار تصویر رسید را ثبت می‌کند، سفارش برای بررسی فروشنده در انتظار تأیید قرار می‌گیرد. رسید را با گردش حساب تطبیق دهید؛ تصویر رسید به‌تنهایی اثبات قطعی واریز نیست. در صورت تطبیق مبلغ و دریافت وجه، پرداخت را تأیید کنید و در غیر این صورت آن را رد کنید.</p>
<h2>پیگیری تا ارسال</h2>
<p>بعد از تأیید پرداخت، سفارش را برای آماده‌سازی و ارسال پیگیری کنید. وضعیت سفارش را فقط زمانی تغییر دهید که آن مرحله انجام شده باشد. این کار باعث می‌شود اطلاعات نمایش‌داده‌شده به خریدار با روند واقعی سفارش هماهنگ بماند.</p>', 'review-orders-and-confirm-payments', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'review-orders-and-confirm-payments'
);

-- 8. رزرو موجودی هنگام ثبت سفارش چگونه کار می‌کند؟
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'رزرو موجودی هنگام ثبت سفارش چگونه کار می‌کند؟', '<p>وقتی مشتری سفارش خود را ثبت می‌کند، اکتوشاپ موجودی موردنیاز آن سفارش را به‌صورت موقت رزرو می‌کند. این سازوکار کمک می‌کند یک موجودی محدود هم‌زمان برای چند سفارش در نظر گرفته نشود.</p>
<h2>مدت رزرو</h2>
<p>مدت رزرو عادی پنج دقیقه است. اگر پرداخت در این بازه تکمیل نشود، رزرو منقضی می‌شود و موجودی دوباره در دسترس قرار می‌گیرد.</p>
<h2>در پرداخت کارت‌به‌کارت</h2>
<p>در این روش، خریدار پس از واریز وجه تصویر رسید را ثبت می‌کند. پس از ثبت رسید، سفارش در انتظار بررسی فروشنده قرار می‌گیرد و رزرو موجودی تا زمان تصمیم فروشنده حفظ می‌شود.</p>
<h2>نکته برای فروشنده</h2>
<p>رسیدهای پرداخت را در اولین فرصت بررسی کنید تا سفارش‌های در انتظار تعیین تکلیف شوند و موجودی فروشگاه بی‌دلیل در وضعیت رزرو باقی نماند.</p>', 'octoshop-order-stock-reservation', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'octoshop-order-stock-reservation'
);

-- 9. ثبت مقاله و انتشار محتوای آموزشی در فروشگاه
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'ثبت مقاله و انتشار محتوای آموزشی در فروشگاه', '<p>بخش مقاله‌های فروشگاه برای انتشار راهنما، معرفی محصولات و پاسخ به پرسش‌های مشتریان در نظر گرفته شده است. محتوای مفید می‌تواند به مشتری کمک کند پیش از خرید اطلاعات بیشتری به دست بیاورد و با محصولات شما آشنا شود.</p>
<h2>چطور مقاله منتشر کنیم؟</h2>
<ol><li>از پنل فروشنده وارد بخش مقاله‌ها شوید.</li><li>گزینه افزودن مقاله را انتخاب کنید.</li><li>عنوان و متن مقاله را بنویسید.</li><li>تصویر مقاله را بارگذاری کنید؛ برای ثبت مقاله تصویر لازم است.</li><li>مقاله را ذخیره کنید و نمایش آن را در ویترین بررسی کنید.</li></ol>
<h2>چه موضوعاتی مناسب‌اند؟</h2>
<ul><li>راهنمای انتخاب و استفاده از محصولات</li><li>پاسخ به پرسش‌های پرتکرار مشتریان</li><li>معرفی تفاوت مدل‌ها و ویژگی‌های کالاها</li><li>نکات نگهداری و استفاده بهتر از محصولات</li></ul>
<p>برای هر مقاله یک موضوع مشخص انتخاب کنید، متن را با تیترهای کوتاه بخش‌بندی کنید و از تصویر مرتبط استفاده کنید. سقف تعداد مقاله‌ها تابع محدودیت پلن فروشگاه است.</p>', 'publish-article-in-octoshop', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'publish-article-in-octoshop'
);

-- 10. اتصال فروشگاه به ربات بله
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'اتصال فروشگاه به ربات بله', '<p>اکتوشاپ امکان اتصال فروشگاه به ربات بله را فراهم می‌کند تا برخی رویدادهای فروشگاه از این مسیر به فروشنده اطلاع داده شوند. یکی از کاربردهای این اتصال، دریافت اطلاع‌رسانی پس از ثبت رسید پرداخت کارت‌به‌کارت توسط خریدار است.</p>
<h2>مراحل اتصال</h2>
<ol><li>وارد پنل فروشنده شوید.</li><li>بخش مربوط به اتصال بله را باز کنید.</li><li>گزینه ایجاد لینک اتصال را انتخاب کنید.</li><li>لینک ساخته‌شده را باز کنید و مراحل شروع ربات در بله را تکمیل کنید.</li></ol>
<p>لینک اتصال موقت است و ده دقیقه اعتبار دارد؛ بنابراین پس از ساخت لینک، مراحل اتصال را در همان بازه انجام دهید. این لینک را برای افراد دیگر ارسال نکنید.</p>
<h2>قطع اتصال</h2>
<p>اگر دیگر به اطلاع‌رسانی از طریق بله نیاز ندارید، می‌توانید از بخش اتصال بله در پنل فروشنده، اتصال را قطع کنید.</p>', 'connect-octoshop-bale-bot', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'connect-octoshop-bale-bot'
);

-- 11. تغییر رمز عبور پنل فروشگاه
INSERT INTO articles
(user_id, shop_id, title, body, slug, images, pinned_at, created_at, updated_at)
SELECT
1, NULL, 'تغییر رمز عبور پنل فروشگاه', '<p>رمز عبور پنل فروشگاه از اطلاعات مهم امنیتی شماست. آن را در اختیار دیگران قرار ندهید و در صورت نیاز از بخش تغییر رمز عبور، رمز جدیدی تعیین کنید.</p>
<h2>مراحل تغییر رمز</h2>
<ol><li>وارد پنل فروشنده شوید.</li><li>بخش تغییر رمز عبور را باز کنید.</li><li>رمز عبور فعلی را وارد کنید.</li><li>رمز جدید را وارد و در فیلد تأیید تکرار کنید.</li><li>تغییرات را ذخیره کنید.</li></ol>
<h2>انتخاب رمز مناسب</h2>
<p>رمز جدید باید حداقل هشت کاراکتر داشته باشد و مقدار تأیید آن دقیقاً با رمز جدید یکسان باشد. از رمزهای ساده و قابل حدس استفاده نکنید و برای پنل فروشگاه رمزی مستقل از حساب‌های دیگر خود انتخاب کنید.</p>', 'change-octoshop-panel-password', '{"images":{"original":"/upload/images/default/post.webp"},"thum":"/upload/images/default/post.webp"}', NULL, NOW(), NOW()
WHERE NOT EXISTS (
    SELECT 1 FROM articles
    WHERE shop_id IS NULL AND slug = 'change-octoshop-panel-password'
);

COMMIT;
