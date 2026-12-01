-- Run once on existing production databases after backing up the database.
-- The corresponding baseline migrations already include these fields for fresh installations.

ALTER TABLE `plans`
    ADD COLUMN `features` JSON NULL AFTER `articles_limit`;

UPDATE `plans`
SET `features` = JSON_OBJECT()
WHERE `slug` = 'free';

UPDATE `plans`
SET `features` = JSON_OBJECT(
    'pin_products', TRUE,
    'pin_articles', TRUE
)
WHERE `slug` = 'economic';

ALTER TABLE `products`
    ADD COLUMN `pinned_at` DATETIME(6) NULL AFTER `images`,
    ADD INDEX `products_shop_id_pinned_at_index` (`shop_id`, `pinned_at`);

ALTER TABLE `articles`
    ADD COLUMN `pinned_at` DATETIME NULL AFTER `images`,
    ADD INDEX `articles_shop_id_pinned_at_index` (`shop_id`, `pinned_at`);
