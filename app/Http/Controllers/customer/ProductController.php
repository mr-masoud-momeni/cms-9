<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\customer\CustomerController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use App\Rules\WhiteList;

class ProductController extends CustomerController
{
    public function index()
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $canPin = optional($shop->plan)->hasFeature('pin_products') ?? false;

        $query = Product::where('shop_id', $shop->id);
        if ($canPin) {
            $query->orderByRaw('pinned_at IS NULL ASC')
                ->orderBy('pinned_at')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id');
        } else {
            $query->latest();
        }

        $products = $query->paginate(10);

        if ($canPin) {
            $pinPositions = Product::where('shop_id', $shop->id)
                ->whereNotNull('pinned_at')
                ->orderBy('pinned_at')
                ->orderBy('id')
                ->pluck('id')
                ->flip();

            foreach ($products as $product) {
                if ($pinPositions->has($product->id)) {
                    $product->pin_position = $pinPositions[$product->id] + 1;
                }
            }
        }

        return view('Customer.product.index', compact('products', 'canPin'));
    }

    public function create()
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $parentCategories = Category::where('shop_id', $shop->id)
            ->where('parent_id', 0)
            ->where('type', 'product')
            ->get();

        $canPin = optional($shop->plan)->hasFeature('pin_products') ?? false;

        return view('Customer.product.create', compact('parentCategories', 'canPin'));
    }

    public function category() {}

    public function store(Request $request)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();
        $shopId = $shop->id;
        $plan = $shop->plan;
        $canPin = $plan && $plan->hasFeature('pin_products');

        if (!$plan) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['plan' => 'برای این فروشگاه پلن معتبری تنظیم نشده است؛ لطفاً با پشتیبانی تماس بگیرید.']);
        }

        if (Product::where('shop_id', $shopId)->count() >= $plan->products_limit) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['content_limit' => 'سقف تعداد محصولات پلن این فروشگاه تکمیل شده است؛ امکان افزودن محصول جدید وجود ندارد.']);
        }

        $validated = $request->validate([
            'price-type' => [new WhiteList(['non-membership' => 'non-membership', 'membership' => 'membership', 'special-membership' => 'special-membership', 'cash' => 'cash'])],
            'type' => [new WhiteList(['physical' => 'physical', 'virtual' => 'virtual'])],
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'images' => 'required|image|mimes:jpeg,jpg,bmp,png,webp',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $userId = auth('shop_admin')->id();
        $imageUrl = $this->UploadImages($request->file('images'));

        $productData = array_merge($validated, [
            'user_id' => $userId,
            'shop_id' => $shopId,
            'price-type' => 'cash',
            'images' => $imageUrl,
            'pinned_at' => $canPin && $request->input('pin_to_top') === '1' ? now() : null,
        ]);

        $product = Product::create($productData);

        if ($request->has('category')) {
            $product->categories()->attach($request->input('category'));
        }

        session()->flash('createproduct', 'محصول شما با موفقیت ثبت شد.');
        return redirect('/shop/product');
    }

    public function show(Product $product) {}

    public function edit($product)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $product = Product::where('shop_id', $shop->id)
            ->where('slug', $product)
            ->firstOrFail();

        $parentCategories = Category::where('shop_id', $shop->id)
            ->where('parent_id', 0)
            ->where('type', 'product')
            ->get();

        $canPin = optional($shop->plan)->hasFeature('pin_products') ?? false;

        return view('Customer.product.edit', compact('product', 'parentCategories', 'canPin'));
    }

    public function update(Request $request, $product)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $product = Product::where('shop_id', $shop->id)
            ->where('slug', $product)
            ->firstOrFail();

        $validated = $request->validate([
            'price-type' => [new WhiteList(['non-membership' => 'non-membership', 'membership' => 'membership', 'special-membership' => 'special-membership', 'cash' => 'cash'])],
            'type' => [new WhiteList(['physical' => 'physical', 'virtual' => 'virtual'])],
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'images' => 'nullable|image|mimes:jpeg,jpg,bmp,png,webp',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $userId = auth('shop_admin')->id();
        $shopId = $shop->id;
        $canPin = optional($shop->plan)->hasFeature('pin_products') ?? false;
        $validated['price-type'] = 'cash';

        $pinTimestamp = $canPin && $request->input('pin_to_top') === '1'
            ? ($product->pinned_at ?: now())
            : null;

        if ($request->file('images')) {
            $oldImages = $product->images;
            $imageUrl = $this->UploadImages($request->file('images'));

            $productData = array_merge($validated, [
                'user_id' => $userId,
                'shop_id' => $shopId,
                'images' => $imageUrl,
                'pinned_at' => $pinTimestamp,
            ]);

            $product->update($productData);

            $this->DeleteUploadedImages($oldImages);
        } else {
            $productData = array_merge($validated, [
                'user_id' => $userId,
                'shop_id' => $shopId,
                'pinned_at' => $pinTimestamp,
            ]);

            $product->update($productData);
        }

        // Category UI is disabled for launch; only change relations when the field is submitted.
        if ($request->has('category')) {
            $product->categories()->sync($request->input('category', []));
        }

        session()->flash('createproduct', 'محصول شما با موفقیت ویرایش شد.');
        return redirect()->route('shop.product.index');
    }

    public function togglePin($product)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();
        $canPin = optional($shop->plan)->hasFeature('pin_products') ?? false;
        abort_unless($canPin, 403);

        $product = Product::where('shop_id', $shop->id)
            ->where('slug', $product)
            ->firstOrFail();

        $product->pinned_at = $product->pinned_at ? null : now();
        $product->save();

        return redirect()->route('shop.product.index')
            ->with('createproduct', $product->pinned_at
                ? 'محصول به ابتدای فهرست پین شد.'
                : 'پین محصول برداشته شد.');
    }

    public function destroy(Request $request, $product)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $product = Product::where('shop_id', $shop->id)
            ->findOrFail($product);

        $product->delete();

        return response()->json(['success' => $product]);
    }
}