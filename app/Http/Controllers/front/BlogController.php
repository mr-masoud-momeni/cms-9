<?php

namespace App\Http\Controllers\front;

use App\Helpers\ShopHelper;
use App\Http\Controllers\Controller;
use App\Models\Article;

class BlogController extends Controller
{
    private function isPlatformDomain(): bool
    {
        $platformDomain = preg_replace('/^www\./i', '', config('app.platform_domain', 'octoshop.ir'));
        $requestHost = preg_replace('/^www\./i', '', request()->getHost());

        return $requestHost === $platformDomain;
    }

    public function index()
    {
        abort_unless($this->isPlatformDomain(), 404);

        $articles = Article::whereNull('shop_id')
            ->latest()
            ->paginate(9);

        return view('platform.blog.index', compact('articles'));
    }

    public function show(Article $article)
    {
        if ($this->isPlatformDomain()) {
            abort_unless($article->shop_id === null, 404);

            return view('platform.blog.show', compact('article'));
        }

        $shop = ShopHelper::getShop();

        abort_unless((int) $article->shop_id === (int) $shop->id, 404);

        return view('Frontend.Store.Pages.article', compact('article', 'shop'));
    }
}
