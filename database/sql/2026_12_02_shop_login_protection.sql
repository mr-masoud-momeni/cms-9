-- Run once on existing production databases after backing up the database.
-- The corresponding Laravel migration creates the same tables for fresh installations.

CREATE TABLE `security_changes` (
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

CREATE TABLE `shop_login_rate_limit_keys` (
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
VALUES
    (
        'ورود و احراز هویت',
        'محدودسازی تلاش ناموفق ورود مدیر فروشگاه',
        'برای جلوگیری از حدس‌زدن رمز عبور، تلاش‌های ناموفق ورود مدیر هر فروشگاه به‌صورت مستقل محدود می‌شود.',
        'مبنای محدودیت، RateLimiter داخلی لاراول است. برای هر فروشگاه، ترکیب IP و ایمیل حداکثر ۵ تلاش در هر ۶۰ ثانیه دارد و IP همان فروشگاه نیز سقف پشتیبان ۲۰ تلاش در هر ۶۰ ثانیه دارد. پس از رسیدن به سقف، درخواست‌های بعدی تا پایان زمان باقی‌مانده رد می‌شوند. ورود موفق، شمارنده ترکیب همان IP و ایمیل را پاک می‌کند؛ شمارنده تجمیعی IP تا پایان بازه باقی می‌ماند تا محدودیت با ورود به یک حساب دیگر دور زده نشود. این سیاست فقط روی ورود مدیر فروشگاه اعمال می‌شود و ورود ادمین اصلی و خریداران را تغییر نمی‌دهد.',
        'از پنل مدیریت وارد بخش «امنیت و تغییرات فنی» شوید. در فهرست فروشگاه‌ها، مقابل فروشگاه موردنظر گزینه «پاک‌کردن محدودیت ورود» را بزنید. این کار شمارنده‌ها و قفل‌های ثبت‌شده همان فروشگاه را پاک می‌کند و سیاست محدودیت برای آن فروشگاه همچنان فعال می‌ماند.',
        NOW(),
        NOW()
    );
