<?php

namespace App\Http\Controllers\customer;

use App\Models\Article;
use App\Models\Shop;
use Illuminate\Http\Request;

class ArticleController extends CustomerController
{
    public function index()
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $canPin = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        $query = Article::where('shop_id', $shop->id);
        if ($canPin) {
            $query->orderByRaw('pinned_at IS NULL ASC')
                ->orderBy('pinned_at')
                ->orderByRaw('CASE WHEN pinned_at IS NULL THEN created_at END DESC')
                ->orderBy('id');
        } else {
            $query->latest();
        }

        $articles = $query->paginate(10);

        if ($canPin) {
            $pinPositions = Article::where('shop_id', $shop->id)
                ->whereNotNull('pinned_at')
                ->orderBy('pinned_at')
                ->orderBy('id')
                ->pluck('id')
                ->flip();

            foreach ($articles as $article) {
                if ($pinPositions->has($article->id)) {
                    $article->pin_position = $pinPositions[$article->id] + 1;
                }
            }
        }

        return view('Customer.article.index', compact('articles', 'canPin'));
    }

    public function create()
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();
        $canPin = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        return view('Customer.article.create', compact('canPin'));
    }

    public function store(Request $request)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();
        $plan = $shop->plan;
        $canPin = $plan && $plan->hasFeature('pin_articles');

        if (!$plan) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['plan' => 'برای این فروشگاه پلن معتبری تنظیم نشده است؛ لطفاً با پشتیبانی تماس بگیرید.']);
        }

        if (Article::where('shop_id', $shop->id)->count() >= $plan->articles_limit) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['content_limit' => 'سقف تعداد مقاله‌های پلن این فروشگاه تکمیل شده است؛ امکان افزودن مقاله جدید وجود ندارد.']);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'images' => 'required|image|mimes:jpeg,jpg,bmp,png,webp|max:5120',
        ]);

        $imageUrl = $this->UploadImages($request->file('images'));

        Article::create([
            'user_id' => auth('shop_admin')->id(),
            'shop_id' => $shop->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'images' => $imageUrl,
            'pinned_at' => $canPin && $request->input('pin_to_top') === '1' ? now() : null,
        ]);

        return redirect()->route('shop.article.index')
            ->with('createarticle', 'مقاله شما با موفقیت ثبت شد.');
    }

    public function edit($article)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $article = Article::where('shop_id', $shop->id)
            ->where('slug', $article)
            ->firstOrFail();

        $canPin = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        return view('Customer.article.edit', compact('article', 'canPin'));
    }

    public function update(Request $request, $article)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $article = Article::where('shop_id', $shop->id)
            ->where('slug', $article)
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'images' => 'nullable|image|mimes:jpeg,jpg,bmp,png,webp|max:5120',
        ]);

        $canPin = optional($shop->plan)->hasFeature('pin_articles') ?? false;

        $data = [
            'user_id' => auth('shop_admin')->id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
            'pinned_at' => $canPin
                ? ($request->input('pin_to_top') === '1' ? ($article->pinned_at ?: now()) : null)
                : null,
        ];

        if ($request->file('images')) {
            $oldImages = $article->images;
            $data['images'] = $this->UploadImages($request->file('images'));
            $article->update($data);
            $this->DeleteUploadedImages($oldImages);
        } else {
            $article->update($data);
        }

        return redirect()->route('shop.article.index')
            ->with('articleupdate', 'مقاله شما با موفقیت ویرایش شد.');
    }

    public function togglePin($article)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();
        $canPin = optional($shop->plan)->hasFeature('pin_articles') ?? false;
        abort_unless($canPin, 403);

        $article = Article::where('shop_id', $shop->id)
            ->where('slug', $article)
            ->firstOrFail();

        $article->pinned_at = $article->pinned_at ? null : now();
        $article->save();

        return redirect()->route('shop.article.index')
            ->with('articleupdate', $article->pinned_at
                ? 'مقاله به ابتدای فهرست پین شد.'
                : 'پین مقاله برداشته شد.');
    }

    public function destroy($article)
    {
        $shop = Shop::where('domain', request()->getHost())->firstOrFail();

        $article = Article::where('shop_id', $shop->id)
            ->where('slug', $article)
            ->firstOrFail();

        $images = $article->images;
        $article->delete();
        $this->DeleteUploadedImages($images);

        return response()->json(['success' => $article]);
    }

    public function uploadImageInText(Request $request)
    {
        abort(404);
    }
}