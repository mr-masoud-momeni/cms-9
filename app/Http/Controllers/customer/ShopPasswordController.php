<?php

namespace App\\Http\\Controllers\\customer;

use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\Auth;
use Illuminate\\Support\\Facades\\Hash;

class ShopPasswordController extends Controller
{
    public function edit()
    {
        return view('Customer.shop.password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'وارد کردن رمز عبور فعلی الزامی است.',
            'password.required' => 'وارد کردن رمز عبور جدید الزامی است.',
            'password.min' => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور جدید مطابقت ندارد.',
        ]);

        $user = Auth::guard('shop_admin')->user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()
                ->withErrors(['current_password' => 'رمز عبور فعلی صحیح نیست.'])
                ->withInput($request->only('current_password'));
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()
            ->route('shop.password.edit')
            ->with('status', 'رمز عبور با موفقیت تغییر کرد.');
    }
}
