<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Services\Auth\ShopLoginRateLimiter;

class SecurityController extends Controller
{
    public function index(ShopLoginRateLimiter $loginLimiter)
    {
        $changes = \Illuminate\Support\Facades\DB::table('security_changes')
            ->orderByDesc('created_at')
            ->get();

        $shops = Shop::with('owner')->orderBy('name')->paginate(25);

        $shops->getCollection()->transform(function ($shop) use ($loginLimiter) {
            $shop->active_login_locks = $loginLimiter->activeLockCount($shop->id);
            return $shop;
        });

        return view('Backend.security.index', compact('changes', 'shops'));
    }

    public function clearShopLoginLimits($shopId, ShopLoginRateLimiter $loginLimiter)
    {
        $shop = Shop::findOrFail($shopId);
        $cleared = $loginLimiter->clearShop($shop);

        return redirect()->route('admin.security.index')
            ->with('security_status', $cleared
                ? 'محدودیت‌های ورود فروشگاه «' . $shop->name . '» پاک شد. سیاست محدودیت همچنان فعال است.'
                : 'برای این فروشگاه محدودیت فعالی ثبت نشده بود.');
    }
}
