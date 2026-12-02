<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a192f">
    <title>ورود فروشنده | اکتوشاپ</title>
    <link rel="stylesheet" href="{{ asset('css/octoshop-platform.css') }}">
</head>
<body class="platform-auth-page">
    <main class="platform-auth-shell">
        <section class="platform-auth-main" aria-labelledby="login-title">
            <a class="platform-auth-brand" href="https://octoshop.ir" aria-label="صفحه اصلی اکتوشاپ">
                <span class="platform-auth-brand-mark" aria-hidden="true">⌘</span>
                <span>اکتوشاپ</span>
            </a>

            <h1 class="platform-auth-heading" id="login-title">ورود به پنل فروشگاه</h1>
            <p class="platform-auth-description">برای مدیریت محصولات، سفارش‌ها و محتوای فروشگاهت وارد شو.</p>

            @if (session('status'))
                <div class="platform-auth-message" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="platform-auth-errors" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url()->current() }}">
                @csrf
                <div class="platform-auth-field">
                    <label for="email">ایمیل</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="ایمیل حساب کاربری" autocomplete="username" required autofocus>
                </div>

                <div class="platform-auth-field">
                    <label for="password">رمز عبور</label>
                    <input id="password" type="password" name="password"
                           placeholder="رمز عبور" autocomplete="current-password" required>
                </div>

                <div class="platform-auth-options">
                    <label class="platform-auth-remember" for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>مرا به خاطر بسپار</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="platform-auth-link" href="{{ route('password.request') }}">رمز عبور را فراموش کرده‌اید؟</a>
                    @endif
                </div>

                <button class="platform-auth-submit" type="submit">ورود به پنل فروشگاه</button>
            </form>
        </section>

        <aside class="platform-auth-aside">
            <div class="platform-auth-aside-content">
                <span class="platform-auth-kicker">مدیریت فروشگاه، ساده‌تر از همیشه</span>
                <h2>فروشگاهت را مدیریت کن؛ روی رشد کسب‌وکارت تمرکز کن.</h2>
                <p>محصولات، سفارش‌ها و محتوای فروشگاهت را از یک پنل یکپارچه مدیریت کن.</p>
            </div>
            <div class="platform-auth-promo">
                فروشگاه شما، قدرت‌گرفته از
                <a href="https://octoshop.ir" target="_blank" rel="noopener noreferrer">OctoShop</a>
            </div>
        </aside>
    </main>
</body>
</html>
