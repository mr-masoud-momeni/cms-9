@extends('Backend.layouts.Master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <h3>امنیت و تغییرات فنی</h3>
            <p class="text-muted">ثبت محافظت‌های فعال، جزئیات عملکرد و روش مدیریت یا بازیابی آن‌ها.</p>

            @if(session('security_status'))
                <div class="alert alert-info">{{ session('security_status') }}</div>
            @endif

            <div class="panel panel-default">
                <div class="panel-heading"><strong>سیاست‌های ثبت‌شده</strong></div>
                <div class="panel-body">
                    @forelse($changes as $change)
                        <div class="well well-sm">
                            <div class="clearfix">
                                <strong>{{ $change->title }}</strong>
                                <span class="label label-default pull-left">{{ $change->category }}</span>
                            </div>
                            <p>{{ $change->summary }}</p>
                            <h5>نحوه عملکرد</h5>
                            <p style="white-space: pre-line;">{{ $change->implementation_details }}</p>
                            <h5>روش مدیریت و رفع مشکل</h5>
                            <p style="white-space: pre-line;">{{ $change->admin_recovery }}</p>
                            <small class="text-muted">ثبت‌شده در {{ \Carbon\Carbon::parse($change->created_at)->format('Y/m/d H:i') }}</small>
                        </div>
                    @empty
                        <p class="text-muted">هنوز موردی ثبت نشده است.</p>
                    @endforelse
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading"><strong>مدیریت محدودیت ورود فروشگاه‌ها</strong></div>
                <div class="panel-body">
                    <p class="text-muted">
                        پاک‌کردن محدودیت فقط شمارنده‌ها و قفل‌های همان فروشگاه را حذف می‌کند؛
                        محدودیت ورود برای آن فروشگاه غیرفعال نمی‌شود.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>فروشگاه</th>
                                <th>دامنه</th>
                                <th>صاحب فروشگاه</th>
                                <th>محدودیت فعال</th>
                                <th>عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($shops as $shop)
                                <tr>
                                    <td>{{ $shop->name }}</td>
                                    <td>{{ $shop->domain }}</td>
                                    <td>{{ optional($shop->owner)->name }}<br><small>{{ optional($shop->owner)->email }}</small></td>
                                    <td>
                                        @if($shop->active_login_locks > 0)
                                            <span class="label label-danger">{{ $shop->active_login_locks }} مورد</span>
                                        @else
                                            <span class="text-muted">موردی ثبت نشده</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.security.shop-login.clear', $shop->id) }}"
                                              onsubmit="return confirm('تمام محدودیت‌های ورود این فروشگاه پاک شود؟');">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-xs">
                                                پاک‌کردن محدودیت ورود
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">فروشگاهی ثبت نشده است.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">{{ $shops->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
