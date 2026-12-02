-- Production SQL equivalent of:
-- 2026_12_02_000001_create_security_change_logs_and_shop_login_limit_keys
--
-- Back up the database before running this file.
-- This script is safe to re-run for this schema: tables and the seed record are
-- created only when absent. It also registers the Laravel migration so a later
-- "php artisan migrate" will not try to create these tables a second time.
--
-- Run this file OR run "php artisan migrate" for the migration. Do not do both
-- unless you have checked the migrations table first.

CREATE TABLE IF NOT EXISTS `security_changes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category` VARCHAR(80) NOT NULL,
    `title` VARCHAR(180) NOT NULL,
    `summary` TEXT NOT NULL,
    `implementation_details` LONGTEXT NOT NULL,
    `admin_recovery` LONGTEXT NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shop_login_rate_limit_keys` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shop_id` BIGINT UNSIGNED NOT NULL,
    `limiter_key` VARCHAR(191) NOT NULL,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `shop_login_rate_limit_keys_limiter_key_unique` (`limiter_key`),
    KEY `shop_login_rate_limit_keys_expires_at_index` (`expires_at`),
    KEY `shop_login_rate_limit_keys_shop_id_expires_at_index` (`shop_id`, `expires_at`),
    CONSTRAINT `shop_login_rate_limit_keys_shop_id_foreign`
        FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `security_changes`
    (`category`, `title`, `summary`, `implementation_details`, `admin_recovery`, `created_at`, `updated_at`)
SELECT
    'ورود و احراز هویت',
    'محدودسازی تلاش ناموفق ورود مدیر فروشگاه',
    'برای جلوگیری از حدس‌زدن رمز عبور، تلاش‌های ناموفق ورود مدیر هر فروشگاه به‌صورت مستقل محدود می‌شود.',
    'مبنای محدودیت، RateLimiter داخلی لاراول است. برای هر فروشگاه، ترکیب IP و ایمیل حداکثر ۵ تلاش در هر ۶۰ ثانیه دارد و IP همان فروشگاه نیز سقف پشتیبان ۲۰ تلاش در هر ۶۰ ثانیه دارد. پس از رسیدن به سقف، درخواست‌های بعدی تا پایان زمان باقی‌مانده رد می‌شوند. ورود موفق، شمارنده ترکیب همان IP و ایمیل را پاک می‌کند؛ شمارنده تجمیعی IP تا پایان بازه باقی می‌ماند تا محدودیت با ورود به یک حساب دیگر دور زده نشود. این سیاست فقط روی ورود مدیر فروشگاه اعمال می‌شود و ورود ادمین اصلی و خریداران را تغییر نمی‌دهد.',
    'از پنل مدیریت وارد بخش «امنیت و تغییرات فنی» شوید. در فهرست فروشگاه‌ها، مقابل فروشگاه موردنظر گزینه «پاک‌کردن محدودیت ورود» را بزنید. این کار شمارنده‌ها و قفل‌های ثبت‌شده همان فروشگاه را پاک می‌کند و سیاست محدودیت برای آن فروشگاه همچنان فعال می‌ماند.',
    NOW(),
    NOW()
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1
    FROM `security_changes`
    WHERE `category` = 'ورود و احراز هویت'
      AND `title` = 'محدودسازی تلاش ناموفق ورود مدیر فروشگاه'
);

-- Register the migration only if it is not already recorded.
-- The batch is chosen after the current highest batch on this database.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT
    '2026_12_02_000001_create_security_change_logs_and_shop_login_limit_keys',
    current_batch.next_batch
FROM (
    SELECT COALESCE(MAX(`batch`), 0) + 1 AS next_batch
    FROM `migrations`
) AS current_batch
WHERE NOT EXISTS (
    SELECT 1
    FROM `migrations`
    WHERE `migration` = '2026_12_02_000001_create_security_change_logs_and_shop_login_limit_keys'
);
