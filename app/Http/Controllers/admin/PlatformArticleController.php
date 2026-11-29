<?php

namespace App\Http\Controllers\admin;

use App\Models\Article;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;

class PlatformArticleController extends AdminController
{
    private function ensurePlatformDomain(): void
    {
        $platformDomain = preg_replace('/^www\./i', '', config('app.platform_domain', 'octoshop.ir'));
        $requestHost = preg_replace('/^www\./i', '', request()->getHost());

        abort_unless($requestHost === $platformDomain, 404);
    }

    private function platformArticles()
    {
        return Article::whereNull('shop_id');
    }

    public function index()
    {
        $this->ensurePlatformDomain();

        $articles = $this->platformArticles()
            ->latest()
            ->paginate(15);

        return view('Backend.platform-articles.index', compact('articles'));
    }

    public function create()
    {
        $this->ensurePlatformDomain();

        return view('Backend.platform-articles.create');
    }

    public function store(Request $request)
    {
        $this->ensurePlatformDomain();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'images' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $imagePath = app(ImageUploadService::class)->storeWebp(
            $request->file('images'),
            'upload/images/' . now()->year,
            'article'
        );

        $this->platformArticles()->create([
            'user_id' => auth()->id(),
            'shop_id' => null,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'images' => [
                'images' => ['original' => '/' . ltrim($imagePath, '/')],
                'thum' => '/' . ltrim($imagePath, '/'),
            ],
        ]);

        return redirect()
            ->route('admin.platform-articles.index')
            ->with('createarticle', 'مقاله سایت اصلی با موفقیت ثبت شد.');
    }

    public function edit(string $slug)
    {
        $this->ensurePlatformDomain();

        $article = $this->platformArticles()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('Backend.platform-articles.edit', compact('article'));
    }

    public function update(Request $request, string $slug)
    {
        $this->ensurePlatformDomain();

        $article = $this->platformArticles()
            ->where('slug', $slug)
            ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'images' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ];

        if ($request->hasFile('images')) {
            $oldImages = $article->images;
            $imagePath = app(ImageUploadService::class)->storeWebp(
                $request->file('images'),
                'upload/images/' . now()->year,
                'article'
            );

            $data['images'] = [
                'images' => ['original' => '/' . ltrim($imagePath, '/')],
                'thum' => '/' . ltrim($imagePath, '/'),
            ];

            $article->update($data);
            $this->deleteArticleImages($oldImages);
        } else {
            $article->update($data);
        }

        return redirect()
            ->route('admin.platform-articles.index')
            ->with('articleupdate', 'مقاله سایت اصلی با موفقیت ویرایش شد.');
    }

    public function destroy(string $slug)
    {
        $this->ensurePlatformDomain();

        $article = $this->platformArticles()
            ->where('slug', $slug)
            ->firstOrFail();

        $images = $article->images;
        $articleId = $article->id;
        $article->delete();

        $this->deleteArticleImages($images);

        return redirect()
            ->route('admin.platform-articles.index')
            ->with('deletearticle', 'مقاله با موفقیت حذف شد.');
    }

    private function deleteArticleImages($images): void
    {
        if (!is_array($images)) {
            return;
        }

        $paths = array_unique(array_filter([
            data_get($images, 'images.original'),
            $images['thum'] ?? null,
            $images['original'] ?? null,
        ]));

        $imageService = app(ImageUploadService::class);

        foreach ($paths as $path) {
            if (!is_string($path) || strpos($path, 'upload/images/') === false || strpos($path, '..') !== false) {
                continue;
            }

            $imageService->delete($path);
        }
    }
}
