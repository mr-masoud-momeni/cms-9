@extends('platform.blog.layout')

@section('title', $article->title . ' | آموزش‌های اکتوشاپ')
@section('description', \Illuminate\Support\Str::limit(strip_tags($article->body), 160))

@section('content')
    <main class="article-page">
        <div class="container article-layout">
            <a class="back-link" href="{{ route('platform.blog.index') }}">← بازگشت به همه آموزش‌ها</a>

            <article>
                <h1>{{ $article->title }}</h1>
                <div class="article-meta">منتشرشده در {{ optional($article->created_at)->format('Y/m/d') }}</div>

                @php($image = data_get($article->images, 'thum'))
                @if($image)
                    <img class="article-cover" src="{{ asset(ltrim($image, '/')) }}" alt="{{ $article->title }}">
                @endif

                <div class="article-content">{!! nl2br(e($article->body)) !!}</div>
            </article>

            <div class="article-cta">
                <div>
                    <strong>برای شروع فروش آنلاین آماده‌ای؟</strong>
                    <span>با اکتوشاپ، فروشگاه اینترنتی خودت را ساده‌تر راه‌اندازی کن.</span>
                </div>
                <a class="btn btn-primary" href="/#request">آشنایی با اکتوشاپ</a>
            </div>
        </div>
    </main>
@endsection
