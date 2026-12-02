<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSecurityChangeLogsAndShopLoginLimitKeys extends Migration
{
    public function up()
    {
        Schema::create('security_changes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('category', 80);
            $table->string('title', 180);
            $table->text('summary');
            $table->longText('implementation_details');
            $table->longText('admin_recovery');
            $table->timestamps();
        });

        Schema::create('shop_login_rate_limit_keys', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('shop_id');
            $table->string('limiter_key', 191)->unique();
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
            $table->index(['shop_id', 'expires_at']);
        });

        DB::table('security_changes')->insert([
            'category' => 'ورود و احراز هویت',
            'title' => 'محدودسازی تلاش ناموفق ورود مدیر فروشگاه',
            'summary' => 'برای جلوگیری از حدس‌زدن رمز عبور، تلاش‌های ناموفق ورود مدیر هر فروشگاه به‌صورت مستقل محدود می‌شود.',
            'implementation_details' => 'مبنای محدودیت، RateLimiter داخلی لاراول است. برای هر فروشگاه، ترکیب IP و ایمیل حداکثر ۵ تلاش در هر ۶۰ ثانیه دارد و IP همان فروشگاه نیز سقف پشتیبان ۲۰ تلاش در هر ۶۰ ثانیه دارد. پس از رسیدن به سقف، درخواست‌های بعدی تا پایان زمان باقی‌مانده رد می‌شوند. ورود موفق، شمارنده ترکیب همان IP و ایمیل را پاک می‌کند؛ شمارنده تجمیعی IP تا پایان بازه باقی می‌ماند تا محدودیت با ورود به یک حساب دیگر دور زده نشود. این سیاست فقط روی ورود مدیر فروشگاه اعمال می‌شود و ورود ادمین اصلی و خریداران را تغییر نمی‌دهد.',
            'admin_recovery' => 'از پنل مدیریت وارد بخش «امنیت و تغییرات فنی» شوید. در فهرست فروشگاه‌ها، مقابل فروشگاه موردنظر گزینه «پاک‌کردن محدودیت ورود» را بزنید. این کار شمارنده‌ها و قفل‌های ثبت‌شده همان فروشگاه را پاک می‌کند و سیاست محدودیت برای آن فروشگاه همچنان فعال می‌ماند.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('shop_login_rate_limit_keys');
        Schema::dropIfExists('security_changes');
    }
}
