<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateShopsTable extends Migration
{
    public function up()
    {
        // Plans are created before shops because shops.plan_id references plans.id.
        Schema::create('plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slug')->unique();
            $table->string('name');
            $table->unsignedInteger('products_limit');
            $table->unsignedInteger('articles_limit');
            $table->json('features')->nullable();
            $table->timestamps();
        });

        DB::table('plans')->insert([
            [
                'slug' => 'free',
                'name' => 'رایگان',
                'products_limit' => 7,
                'articles_limit' => 7,
                'features' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'economic',
                'name' => 'اقتصادی',
                'products_limit' => 50,
                'articles_limit' => 50,
                'features' => json_encode([
                    'pin_products' => true,
                    'pin_articles' => true,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Schema::create('shops', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('domain')->unique()->nullable(false);
            $table->boolean('buyer_login_required')->default(false);
            $table->string('slug')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('plan_id')
                ->references('id')
                ->on('plans')
                ->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('shops');
        Schema::dropIfExists('plans');
    }
}
