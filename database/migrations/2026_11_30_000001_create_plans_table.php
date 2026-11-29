<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePlansTable extends Migration
{
    public function up()
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->unique();
            $table->string('name');
            $table->unsignedInteger('products_limit');
            $table->unsignedInteger('articles_limit');
            $table->timestamps();
        });

        DB::table('plans')->insert([
            [
                'slug' => 'free',
                'name' => 'رایگان',
                'products_limit' => 7,
                'articles_limit' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'economic',
                'name' => 'اقتصادی',
                'products_limit' => 50,
                'articles_limit' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('plans');
    }
}
