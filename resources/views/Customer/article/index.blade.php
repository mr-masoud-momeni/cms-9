@extends('Customer.layouts.Master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            @if($message = session('createarticle'))
                <div class="alert alert-success">{{ $message }}</div>
            @endif

            @if($message = session('articleupdate'))
                <div class="alert alert-success">{{ $message }}</div>
            @endif

            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    <span>لیست مقالات</span>
                    <a href="{{ route('shop.article.create') }}" class="btn btn-primary btn-sm pull-left">ایجاد مقاله</a>
                </div>
                <div class="panel-body">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>عنوان مقاله</th>
                            @if($canPin)
                                <th>ترتیب پین</th>
                            @endif
                            <th>تاریخ ارسال</th>
                            @if($canPin)
                                <th>وضعیت پین</th>
                            @endif
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($articles as $article)
                            <tr class="item{{ $article->id }}">
                                <td>{{ $article->title }}</td>
                                @if($canPin)
                                    <td>
                                        @if($article->pinned_at)
                                            <span class="label label-info">پین {{ $article->pin_position ?? '—' }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endif
                                <td>{{ $article->created_at }}</td>
                                @if($canPin)
                                    <td>
                                        <form method="post" action="{{ route('shop.article.pin', $article->slug) }}" style="display:inline;">
                                            {!! csrf_field() !!}
                                            <button type="submit" class="btn btn-xs btn-default">
                                                {{ $article->pinned_at ? 'برداشتن پین' : 'پین کردن' }}
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                <td>
                                    <a href="{{ route('shop.article.edit', $article->slug) }}">
                                        <i class="fa fa-2x fa-pencil-square-o" aria-hidden="true"></i>
                                    </a>
                                </td>
                                <td>
                                    <a class="deleteAjax"
                                       data-toggle="modal"
                                       data-target="#DeleteModal"
                                       data-id="{{ $article->id }}"
                                       data-url="{{ route('shop.article.destroy', $article->slug) }}">
                                        <i class="fa fa-2x fa-trash-o" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="panel-footer">
                    <div class="text-muted">
                        نمایش {{ $articles->firstItem() ?? 0 }} تا {{ $articles->lastItem() ?? 0 }} از {{ $articles->total() }} مقاله
                    </div>
                    @if($articles->hasPages())
                        <div class="text-center">
                            {{ $articles->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="modal fade" id="DeleteModal" role="dialog">
                <div class="modal-dialog margin-top-60">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">حذف مقاله</h4>
                        </div>
                        <form method="post" action="" class="articleFormDelete">
                            <div class="modal-body">
                                {!! csrf_field() !!}
                                {{ method_field('delete') }}
                                <p>آیا از حذف این مقاله اطمینان دارید؟</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">خیر</button>
                                <button type="submit" class="btn btn-success">بله</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).on('click', '.deleteAjax', function () {
            $('.articleFormDelete').attr('action', $(this).data('url'));
        });

        $(document).on('submit', '.articleFormDelete', function (event) {
            event.preventDefault();

            const form = $(this);

            $.ajax({
                type: 'POST',
                url: form.attr('action'),
                data: form.serialize(),
                success: function (data) {
                    if (data.success) {
                        $('#DeleteModal').modal('hide');
                        $('.item' + data.success.id).remove();
                    }
                }
            });
        });
    </script>
@endsection
