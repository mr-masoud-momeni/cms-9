<?php

namespace App\Http\Middleware;

use App\Models\Shop;
use Closure;

class RedirectWwwShopDomain
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost();

        if (stripos($host, 'www.') !== 0) {
            return $next($request);
        }

        $canonicalHost = substr($host, 4);

        // فقط دامنه‌هایی را ریدایرکت کن که واقعاً فروشگاه ثبت‌شده دارند.
        if (! Shop::where('domain', $canonicalHost)->exists()) {
            return $next($request);
        }

        $scheme = $request->getScheme();
        $port = $request->getPort();
        $portSuffix = (($scheme === 'http' && $port !== 80) || ($scheme === 'https' && $port !== 443))
            ? ':' . $port
            : '';

        $canonicalUrl = $scheme . '://' . $canonicalHost . $portSuffix . $request->getRequestUri();

        return redirect()->to($canonicalUrl, 301);
    }
}
