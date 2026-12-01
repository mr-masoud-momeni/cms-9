<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->text('body');
            $table->string('slug');
            $table->string('link',50)->nullable();
            $table->text('product-body')->nullable();
            $table->text('images');
            $table->dateTime('pinned_at', 6)->nullable();
            $table->text('price-type');
            $table->string('price',50)->nullable();
            $table->string('unit', 50)->default('عدد');
            $table->unsignedInteger('stock')->default(0);
            $table->integer('comentCount')->default(0);
            $table->integer('veiwCount')->default(0);
            $table->timestamps();

            $table->index('shop_id');
            $table->index(['shop_id', 'pinned_at']);

            //Define foreign keys
            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
