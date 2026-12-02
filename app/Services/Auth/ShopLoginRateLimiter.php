<?php

namespace App\Services\Auth;

use App\Models\Shop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class ShopLoginRateLimiter
{
    const IDENTITY_MAX_ATTEMPTS = 5;
    const IP_MAX_ATTEMPTS = 20;
    const DECAY_SECONDS = 60;

    protected function keys(Shop $shop, string $email, string $ip): array
    {
        $normalizedEmail = mb_strtolower(trim($email));

        return [
            'shop-login:identity:' . $shop->id . ':' . sha1($normalizedEmail . '|' . $ip),
            'shop-login:ip:' . $shop->id . ':' . sha1($ip),
        ];
    }

    public function blocked(Shop $shop, string $email, string $ip): bool
    {
        [$identityKey, $ipKey] = $this->keys($shop, $email, $ip);

        return RateLimiter::tooManyAttempts($identityKey, self::IDENTITY_MAX_ATTEMPTS)
            || RateLimiter::tooManyAttempts($ipKey, self::IP_MAX_ATTEMPTS);
    }

    public function secondsUntilAvailable(Shop $shop, string $email, string $ip): int
    {
        [$identityKey, $ipKey] = $this->keys($shop, $email, $ip);

        return max(
            RateLimiter::availableIn($identityKey),
            RateLimiter::availableIn($ipKey)
        );
    }

    public function recordFailure(Shop $shop, string $email, string $ip): void
    {
        [$identityKey, $ipKey] = $this->keys($shop, $email, $ip);

        RateLimiter::hit($identityKey, self::DECAY_SECONDS);
        RateLimiter::hit($ipKey, self::DECAY_SECONDS);

        $now = now();

        DB::table('shop_login_rate_limit_keys')->where('expires_at', '<', $now)->delete();

        foreach ([$identityKey, $ipKey] as $key) {
            DB::table('shop_login_rate_limit_keys')->updateOrInsert(
                ['limiter_key' => $key],
                [
                    'shop_id' => $shop->id,
                    'expires_at' => $now->copy()->addSeconds(self::DECAY_SECONDS),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    public function clearIdentity(Shop $shop, string $email, string $ip): void
    {
        [$identityKey] = $this->keys($shop, $email, $ip);

        // ورود موفق فقط شمارنده همان حساب را پاک می‌کند؛ شمارنده تجمیعی IP
        // برای جلوگیری از حمله حدس رمز روی چند حساب، تا پایان بازه باقی می‌ماند.
        RateLimiter::clear($identityKey);
        DB::table('shop_login_rate_limit_keys')
            ->where('limiter_key', $identityKey)
            ->delete();
    }

    public function activeLockCount(int $shopId): int
    {
        $records = DB::table('shop_login_rate_limit_keys')
            ->where('shop_id', $shopId)
            ->where('expires_at', '>', now())
            ->pluck('limiter_key');

        return $records->filter(function ($key) {
            return RateLimiter::tooManyAttempts(
                $key,
                strpos($key, 'shop-login:ip:') === 0
                    ? self::IP_MAX_ATTEMPTS
                    : self::IDENTITY_MAX_ATTEMPTS
            );
        })->count();
    }

    public function clearShop(Shop $shop): int
    {
        $keys = DB::table('shop_login_rate_limit_keys')
            ->where('shop_id', $shop->id)
            ->pluck('limiter_key');

        foreach ($keys as $key) {
            RateLimiter::clear($key);
        }

        DB::table('shop_login_rate_limit_keys')
            ->where('shop_id', $shop->id)
            ->delete();

        return $keys->count();
    }
}
