<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Services\ShopLogoService;
use App\Helpers\ShopHelper;
use Illuminate\Http\Request;

class ShopSettingsController extends Controller
{
    public function edit()
    {
        $shop = auth('shop_admin')->user()->shop;

        abort_unless($shop, 404);

        return view('Customer.shop.settings', compact('shop'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'shipping_cost' => ['required', 'integer', 'min:0'],
            'default_store_tab' => ['required', 'in:products,posts'],
            'google_analytics_id' => ['nullable', 'string', 'max:20', 'regex:/^G-[A-Z0-9]{10}$/i'],
            'google_search_console_code' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $shop = auth('shop_admin')->user()->shop;

        abort_unless($shop, 404);

        $oldLogo = $shop->logo;

        if ($request->file('logo')) {
            $shop->logo = app(ShopLogoService::class)->upload($request->file('logo'));
        }

        $shop->name = $request->name;
        $shop->description = $request->description;
        $shop->shipping_cost = $request->shipping_cost;
        $shop->default_store_tab = $request->input('default_store_tab');
        $shop->google_analytics_id = $request->input('google_analytics_id');
        $shop->google_search_console_code = $request->input('google_search_console_code');
        $shop->save();

        if ($request->file('logo') && $oldLogo) {
            app(ShopLogoService::class)->delete($oldLogo);
        }

        return back()->with('shop_updated', 'مشخصات فروشگاه با موفقیت به‌روزرسانی شد.');
    }
}
