@extends('platform.blog.layout')

@section('title', 'آموزش‌های اکتوشاپ | راهنمای فروش اینترنتی')
@section('description', 'آموزش‌های کاربردی درباره راه‌اندازی فروشگاه اینترنتی، مدیریت محتوا، تجربه کاربری و رشد کسب‌وکار آنلاین.')

@section('content')
    <section class="blog-hero">
        <div class="container">
            <span class="eyebrow">دانش برای بهتر فروختن</span>
            <h1>آموزش‌هایی برای مسیر فروش آنلاین</h1>
            <p class="hero-copy">از راه‌اندازی فروشگاه اینترنتی تا تولید محتوا و جذب مشتری؛ اینجا درباره چیزهایی می‌خوانی که به رشد یک کسب‌وکار آنلاین کمک می‌کنند.</p>
        </div>
    </section>

    <section class="blog-list">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2>همه آموزش‌ها</h2>
                    <p>مطالب و راهنماهای منتشرشده در اکتوشاپ</p>
                </div>
            </div>

            @if($articles->isNotEmpty())
                <div class="article-grid">
                    @foreach($articles as $article)
                        @php($image = data_get($article->images, 'thum'))
                        <article class="article-card">
                            <a href="{{ route('article.show', $article->slug) }}" aria-label="{{ $article->title }}">
                                @if($image)
                                    <img class="article-image" src="{{ asset(ltrim($image, '/')) }}" alt="{{ $article->title }}" loading="lazy">
                                @else
                                    <div class="article-placeholder">⌁</div>
                                @endif
                            </a>
                            <div class="article-body">
                                <span class="article-date">{{ optional($article->created_at)->format('Y/m/d') }}</span>
                                <h2><a href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h2>
                                <p class="article-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($article->body), 145) }}</p>
                                <a class="read-more" href="{{ route('article.show', $article->slug) }}">ادامه آموزش ←</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination-wrap">{{ $articles->links() }}</div>
            @else
                <div class="empty-state">هنوز آموزشی منتشر نشده است. به‌زودی مطالب جدیدی اینجا قرار می‌گیرد.</div>
            @endif
        </div>
    </section>
@endsection
