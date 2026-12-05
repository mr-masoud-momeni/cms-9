<?php

namespace App\Http\Controllers\front;

use App\Models\Article;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Shop;
use App\Helpers\ShopHelper;

class IndexController extends Controller
{
    public function shop()
    {
        // Load the current shop and plan directly so stale cached shop data
        // cannot disable pinned sorting on the public storefront.
        $shop = Shop::where('domain', request()->getHost())
            ->with('plan')
            ->firstOrFail();
        $shopId = $shop->id;
        $canPinProducts = optional($shop->plan)->hasFeature('pin_products') ?? false;
        $canPinArticles = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        $productQuery = Product::where('shop_id', $shopId);
        if ($canPinProducts) {
            $productQuery->orderByRaw('CASE WHEN pinned_at IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByRaw('CASE WHEN pinned_at IS NOT NULL THEN pinned_at END ASC')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id', 'ASC');
        } else {
            $productQuery->latest();
        }
        $products = $productQuery->paginate(12, ['*'], 'products_page');

        $articleQuery = Article::where('shop_id', $shopId);
        if ($canPinArticles) {
            $articleQuery->orderByRaw('CASE WHEN pinned_at IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByRaw('CASE WHEN pinned_at IS NOT NULL THEN pinned_at END ASC')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id', 'ASC');
        } else {
            $articleQuery->latest();
        }
        $articles = $articleQuery->paginate(12, ['*'], 'articles_page');

        $productCount = Product::where('shop_id', $shopId)->count();
        $postCount = Article::where('shop_id', $shopId)->count();

        return view('Frontend.Store.index', compact(
            'products',
            'articles',
            'productCount',
            'postCount'
        ));
    }

    public function product(Product $product)
    {
        $shop = ShopHelper::getShop();

        abort_unless($product->shop_id === $shop->id, 404);

        return view('Frontend.Store.show', compact('product'));
    }
}
