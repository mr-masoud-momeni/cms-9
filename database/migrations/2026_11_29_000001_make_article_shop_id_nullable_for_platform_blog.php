<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeArticleShopIdNullableForPlatformBlog extends Migration
{
    /**
     * Allow platform articles to live in the shared articles table.
     *
     * Store articles keep their existing shop_id values unchanged.
     */
    public function up()
    {
        DB::statement('ALTER TABLE articles MODIFY shop_id BIGINT UNSIGNED NULL');
    }

    /**
     * Do not make the column NOT NULL while platform articles still exist.
     */
    public function down()
    {
        if (DB::table('articles')->whereNull('shop_id')->exists()) {
            throw new RuntimeException(
                'Cannot roll back platform blog migration while platform articles exist. Move or delete those articles first.'
            );
        }

        DB::statement('ALTER TABLE articles MODIFY shop_id BIGINT UNSIGNED NOT NULL');
    }
}
