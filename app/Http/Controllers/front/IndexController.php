<?php

namespace App\Http\Controllers\front;

use App\Models\Article;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Helpers\ShopHelper;

class IndexController extends Controller
{
    public function shop()
    {
        $shop = ShopHelper::getShop();
        $shopId = $shop->id;
        $canPinProducts = optional($shop->plan)->hasFeature('pin_products') ?? false;
        $canPinArticles = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        $productQuery = Product::where('shop_id', $shopId);
        if ($canPinProducts) {
            $productQuery->orderByRaw('pinned_at IS NULL ASC')
                ->orderBy('pinned_at')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id');
        } else {
            $productQuery->latest();
        }
        $products = $productQuery->paginate(9);

        $articleQuery = Article::where('shop_id', $shopId);
        if ($canPinArticles) {
            $articleQuery->orderByRaw('pinned_at IS NULL ASC')
                ->orderBy('pinned_at')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id');
        } else {
            $articleQuery->latest();
        }
        $articles = $articleQuery->take(12)->get();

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
