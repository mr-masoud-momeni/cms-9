<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a192f">
    <title>@yield('title', 'آموزش‌های اکتوشاپ')</title>
    <meta name="description" content="@yield('description', 'آموزش‌های کاربردی اکتوشاپ درباره فروش اینترنتی، مدیریت فروشگاه و رشد کسب‌وکار آنلاین.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <style>
        @font-face{font-family:IRANYekan;src:url('/fonts/iranyekannum/woff/iranyekanwebregularfanum.woff') format('woff');font-weight:400;font-display:swap}
        @font-face{font-family:IRANYekan;src:url('/fonts/iranyekannum/woff/iranyekanwebboldfanum.woff') format('woff');font-weight:700;font-display:swap}
        :root{--navy:#0a192f;--surface:#0e263a;--cyan:#41faf1;--text:#eaf4f7;--muted:#a6bac8;--line:#20384b}
        *{box-sizing:border-box}
        body{margin:0;background:var(--navy);color:var(--text);font-family:IRANYekan,Tahoma,sans-serif;line-height:2}
        a{color:inherit;text-decoration:none}
        .container{width:min(1080px,calc(100% - 36px));margin:auto}
        .topbar{background:#0a192f;border-bottom:1px solid #ffffff12}
        .nav{min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .brand{display:flex;align-items:center;gap:10px;font-size:19px;font-weight:700}
        .brand-mark{width:38px;height:38px;border-radius:12px;background:var(--cyan);color:var(--navy);display:grid;place-items:center;font-size:22px}
        .brand small{display:block;font-size:10px;color:#9db4c8;font-weight:400;line-height:1.3}
        .navlinks{display:flex;align-items:center;gap:25px;color:#c4d2df;font-size:12px}
        .navlinks a:hover{color:var(--cyan)}
        .nav-cta,.btn{display:inline-flex;align-items:center;justify-content:center;border-radius:9px;padding:10px 17px;font-size:12px;font-weight:700}
        .nav-cta,.btn-primary{background:var(--cyan);color:var(--navy)}
        .blog-hero{padding:72px 0 65px;background:radial-gradient(ellipse at 80% 15%,#12394a 0,transparent 45%),linear-gradient(125deg,#0a192f,#0e263a);border-bottom:1px solid var(--line)}
        .eyebrow{color:var(--cyan);font-size:12px;font-weight:700}
        h1{font-size:clamp(29px,4vw,42px);line-height:1.6;margin:10px 0 12px}
        .hero-copy{max-width:680px;color:var(--muted);font-size:14px;margin:0}
        .blog-list{padding:55px 0 75px}
        .section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:25px}
        .section-head h2{font-size:21px;margin:0}
        .section-head p{font-size:12px;color:var(--muted);margin:4px 0 0}
        .article-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
        .article-card{background:var(--surface);border:1px solid var(--line);border-radius:14px;overflow:hidden;transition:.2s;display:flex;flex-direction:column}
        .article-card:hover{border-color:#41faf180;transform:translateY(-3px)}
        .article-image{width:100%;aspect-ratio:16/10;object-fit:cover;display:block;background:#12394a}
        .article-placeholder{aspect-ratio:16/10;background:linear-gradient(135deg,#12394a,#0a192f);display:grid;place-items:center;color:var(--cyan);font-size:35px}
        .article-body{padding:18px;display:flex;flex-direction:column;flex:1}
        .article-date{font-size:10px;color:#8fa8b8}
        .article-card h2{font-size:15px;line-height:1.9;margin:7px 0}
        .article-excerpt{font-size:11px;color:var(--muted);line-height:2.1;margin:0 0 15px}
        .read-more{margin-top:auto;color:var(--cyan);font-size:11px;font-weight:700}
        .empty-state{padding:35px 20px;border:1px dashed #294357;border-radius:14px;text-align:center;color:var(--muted)}
        .pagination-wrap{margin-top:35px;text-align:center}
        .pagination{display:flex;justify-content:center;gap:7px;list-style:none;padding:0}
        .pagination li a,.pagination li span{display:block;padding:5px 12px;border:1px solid var(--line);border-radius:7px;color:var(--muted);font-size:12px}
        .pagination li.active span{background:var(--cyan);border-color:var(--cyan);color:var(--navy)}
        .pagination-wrap svg{width:16px!important;height:16px!important;max-width:16px;max-height:16px;display:inline-block;vertical-align:middle}
        .pagination-wrap nav a,.pagination-wrap nav span{font-size:12px;line-height:1.5}
        .pagination-wrap nav a svg,.pagination-wrap nav span svg{flex:none}
        .article-page{padding:55px 0 80px}
        .article-layout{max-width:820px;margin:auto}
        .back-link{color:var(--cyan);font-size:12px}
        .article-page h1{font-size:clamp(26px,4vw,38px);margin:15px 0 8px}
        .article-meta{font-size:11px;color:#8fa8b8;margin-bottom:22px}
        .article-cover{width:100%;max-height:440px;object-fit:cover;border-radius:15px;border:1px solid var(--line);margin-bottom:28px}
        .article-content{font-size:14px;line-height:2.5;color:#d5e3e9;overflow-wrap:anywhere}
        .article-content p{margin:0 0 16px}
        .article-content h2,.article-content h3,.article-content h4{color:#f2fbff;line-height:1.9;margin:30px 0 12px}
        .article-content ul,.article-content ol{padding-right:28px;margin:0 0 18px}
        .article-content blockquote{margin:22px 0;padding:12px 18px;border-right:3px solid var(--cyan);background:#ffffff08;border-radius:8px}
        .article-content a{color:var(--cyan);text-decoration:underline}
        .article-content img{max-width:100%;height:auto;border-radius:10px}
        .article-content table{width:100%;border-collapse:collapse;margin:20px 0}
        .article-content th,.article-content td{border:1px solid var(--line);padding:8px 10px;text-align:right}
        .article-cta{margin-top:45px;padding:25px;border:1px solid var(--line);border-radius:14px;background:var(--surface);display:flex;align-items:center;justify-content:space-between;gap:20px}
        .article-cta strong{display:block;font-size:15px}
        .article-cta span{font-size:11px;color:var(--muted)}
        footer{background:#071426;border-top:1px solid var(--line);padding:28px 0;color:#91a6b9;font-size:11px}
        .footer-inner{display:flex;justify-content:space-between;gap:20px}
        @media(max-width:760px){.article-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.navlinks{gap:14px}}
        @media(max-width:560px){.nav{min-height:68px}.navlinks{display:none}.blog-hero{padding:48px 0}.article-grid{grid-template-columns:1fr}.article-body{padding:16px}.section-head{align-items:flex-start;flex-direction:column}.article-cta,.footer-inner{align-items:flex-start;flex-direction:column}.article-page{padding:35px 0 55px}}
    </style>
    @yield('head')
</head>
<body>
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="/">
            <span class="brand-mark">⌁</span>
            <span>اکتوشاپ<small>فروشگاهت، ساده‌تر از همیشه</small></span>
        </a>
        <nav class="navlinks">
            <a href="/">صفحه اصلی</a>
            <a href="{{ route('platform.blog.index') }}">آموزش‌ها</a>
        </nav>
        <a class="nav-cta" href="/#request">راه‌اندازی فروشگاه</a>
    </div>
</header>

@yield('content')

<footer>
    <div class="container footer-inner">
        <span>اکتوشاپ؛ راه ساده‌تر برای شروع فروش اینترنتی</span>
        <span>© تمامی حقوق برای اکتوشاپ محفوظ است.</span>
    </div>
</footer>
</body>
</html>
