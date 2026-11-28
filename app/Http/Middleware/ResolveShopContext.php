<?php

namespace App\\Http\\Middleware;

use App\\Helpers\\ShopHelper;
use Closure;
use Illuminate\\Support\\Facades\\View;

class ResolveShopContext
{
    public function handle($request, Closure $next)
    {
        $platformDomain = preg_replace('/^www\\./i', '', config('app.platform_domain', 'octoshop.ir'));
        $requestHost = preg_replace('/^www\\./i', '', $request->getHost());

        // دامنه اصلی پلتفرم فروشگاه مشتری نیست و نباید Shop از دیتابیس resolve شود.
        if ($requestHost === $platformDomain) {
            return $next($request);
        }

        $shop = ShopHelper::getShop();

        View::share('shop', $shop);
        View::share('shippingCost', (int) ($shop->shipping_cost ?? 0));

        return $next($request);
    }
}
