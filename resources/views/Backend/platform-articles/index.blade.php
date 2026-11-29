@extends('Backend.layouts.Master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            @if(session('createarticle'))
                <div class="alert alert-success">{{ session('createarticle') }}</div>
            @endif
            @if(session('articleupdate'))
                <div class="alert alert-success">{{ session('articleupdate') }}</div>
            @endif
            @if(session('deletearticle'))
                <div class="alert alert-success">{{ session('deletearticle') }}</div>
            @endif

            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    <span>آموزش‌های سایت اصلی اکتوشاپ</span>
                    <a href="{{ route('admin.platform-articles.create') }}" class="btn btn-primary btn-sm pull-left">نوشتن آموزش جدید</a>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>عنوان</th>
                                <th>تاریخ انتشار</th>
                                <th width="70">ویرایش</th>
                                <th width="70">حذف</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($articles as $article)
                                <tr>
                                    <td>{{ $article->title }}</td>
                                    <td>{{ optional($article->created_at)->format('Y/m/d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.platform-articles.edit', $article->slug) }}" title="ویرایش">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.platform-articles.destroy', $article->slug) }}"
                                              method="post" onsubmit="return confirm('این مقاله حذف شود؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger" title="حذف" style="padding:0;">
                                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">هنوز آموزشی منتشر نشده است.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center">{{ $articles->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
