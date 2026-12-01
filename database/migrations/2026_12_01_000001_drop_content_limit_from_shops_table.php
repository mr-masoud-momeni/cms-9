<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class DropContentLimitFromShopsTable extends Migration
{
    public function up()
    {
        Schema::table('shops', function ($table) {
            $table->dropColumn('content_limit');
        });
    }

    public function down()
    {
        Schema::table('shops', function ($table) {
            $table->unsignedInteger('content_limit')->nullable();
        });
    }
}
