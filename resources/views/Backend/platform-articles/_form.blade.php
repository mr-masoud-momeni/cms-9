@php
    $article = $article ?? null;
    $currentImage = $article ? data_get($article->images, 'thum') : null;
@endphp

<form action="{{ $article ? route('admin.platform-articles.update', $article->slug) : route('admin.platform-articles.store') }}"
      method="post" enctype="multipart/form-data">
    @csrf
    @if($article)
        @method('PATCH')
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="form-group">
                <label for="title">عنوان مقاله</label>
                <input type="text" name="title" class="form-control" id="title"
                       value="{{ old('title', $article->title ?? '') }}" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="body">متن مقاله</label>
                <textarea name="body" class="form-control" id="body" rows="18"
                          placeholder="متن مقاله را وارد کنید..." required>{{ old('body', $article->body ?? '') }}</textarea>
                <small class="text-muted">متن مقاله را وارد کنید؛ فاصله‌ها و خط‌های جدید حفظ می‌شوند.</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="images">تصویر شاخص مقاله</label>

                @if($currentImage)
                    <div style="margin-bottom:12px;">
                        <img src="{{ asset(ltrim($currentImage, '/')) }}" alt="{{ $article->title }}"
                             style="display:block;width:160px;height:160px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                    </div>
                @endif

                <input type="file" name="images" id="images" class="form-control"
                       accept="image/jpeg,image/png,image/webp" {{ $article ? '' : 'required' }}>
                <div id="imagePreview" style="margin-top:12px;display:none;">
                    <img id="imagePreviewImage" src="" alt="پیش‌نمایش تصویر"
                         style="display:block;width:160px;height:160px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                </div>
                <small class="text-muted">تصویر به WebP تبدیل و تا ۸۰۰ پیکسل بهینه می‌شود. حداکثر حجم فایل ۵ مگابایت است.</small>
            </div>

            <button type="submit" class="btn btn-success btn-block">
                {{ $article ? 'ذخیره تغییرات' : 'انتشار مقاله' }}
            </button>
            <a href="{{ route('admin.platform-articles.index') }}" class="btn btn-default btn-block">بازگشت</a>
        </div>
    </div>
</form>

@section('scripts')
<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
<script>
(function () {
    // CKEditor is intentionally enabled only on the platform-admin article form.
    if (window.CKEDITOR && document.getElementById('body')) {
        CKEDITOR.replace('body', {
            language: 'fa',
            contentsLangDirection: 'rtl',
            height: 420,
            resize_enabled: true,
            allowedContent: false,
            toolbar: [
                { name: 'styles', items: ['Format'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Blockquote', '-', 'JustifyRight', 'JustifyCenter', 'JustifyLeft'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'insert', items: ['Table', 'HorizontalRule'] }
            ]
        });
    }

    var input = document.getElementById('images');
    if (!input) return;

    input.addEventListener('change', function (event) {
        var file = event.target.files[0];
        var preview = document.getElementById('imagePreview');
        var image = document.getElementById('imagePreviewImage');

        if (!file) {
            preview.style.display = 'none';
            image.removeAttribute('src');
            return;
        }

        image.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
})();
</script>
@endsection
