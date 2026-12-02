<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\ShopLoginRateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

abstract class BaseLoginController extends Controller
{
    protected string $guard;
    protected string $redirectTo;
    protected string $view;

    public function showLoginForm($path = null)
    {
        if ($path) {
            $user = User::where('path', $path)->first();

            if (!$user) {
                abort(404);
            }

            $shop = $user->shop;
            if (!$shop) {
                abort(404);
            }

            if (request()->getHost() !== $shop->domain) {
                abort(404);
            }

            return view($this->view);
        }

        return view($this->view);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');
        $currentDomain = $request->getHost();

        // فقط ورود مدیر فروشگاه محدود می‌شود؛ ورود ادمین اصلی مستقل است.
        $shopForThrottle = null;
        $loginLimiter = null;

        if ($this->guard === 'shop_admin') {
            $owner = User::where('path', $request->route('path'))->first();
            $shopForThrottle = $owner ? $owner->shop : null;

            if (!$shopForThrottle) {
                return back()->withErrors(['email' => 'ورود نامعتبر است.']);
            }

            $loginLimiter = app(ShopLoginRateLimiter::class);

            if ($loginLimiter->blocked($shopForThrottle, $credentials['email'], $request->ip())) {
                $seconds = $loginLimiter->secondsUntilAvailable(
                    $shopForThrottle,
                    $credentials['email'],
                    $request->ip()
                );

                return back()->withErrors([
                    'email' => 'تعداد تلاش‌های ورود بیش از حد مجاز است. لطفاً ' . $seconds . ' ثانیه دیگر تلاش کنید.',
                ]);
            }
        }

        $recordFailedShopLogin = function () use ($loginLimiter, $shopForThrottle, $credentials, $request) {
            if ($loginLimiter && $shopForThrottle) {
                $loginLimiter->recordFailure($shopForThrottle, $credentials['email'], $request->ip());
            }
        };

        // پیدا کردن کاربر (بدون پیام افشاگر)
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            $recordFailedShopLogin();
            return back()->withErrors(['email' => 'ورود نامعتبر است.']);
        }

        // اگر نقش ادمین اصلی دارد
        if ($user->hasRole('admin')) {
            if (Auth::guard($this->guard)->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended($this->redirectTo);
            }

            $recordFailedShopLogin();
            return back()->withErrors(['email' => 'ورود نامعتبر است.']);
        }

        // بررسی فروشگاه
        $shop = $user->shop()->first();
        if (!$shop) {
            $recordFailedShopLogin();
            return back()->withErrors(['email' => 'ورود نامعتبر است.']);
        }

        // بررسی دامنه
        if ($shop->domain !== $currentDomain) {
            $recordFailedShopLogin();
            return back()->withErrors(['email' => 'ورود نامعتبر است.']);
        }

        // تلاش برای ورود
        if (Auth::guard($this->guard)->attempt($credentials)) {
            $user = Auth::guard($this->guard)->user();

            if ($loginLimiter && $shopForThrottle) {
                $loginLimiter->clearIdentity($shopForThrottle, $credentials['email'], $request->ip());
            }

            session([
                'shop_context' => [
                    'id' => $shop->id,
                    'domain' => $shop->domain,
                    'user_id' => $user->id,
                    'created_at' => now()->toDateTimeString(),
                ],
            ]);

            return redirect()->intended($this->redirectTo);
        }

        $recordFailedShopLogin();
        return back()->withErrors(['email' => 'ورود نامعتبر است.']);
    }

    public function logout(Request $request)
    {
        Auth::guard($this->guard)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
