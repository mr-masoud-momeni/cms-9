@extends('Customer.layouts.Master')

@section('content')
<div class="container-fluid" style="max-width: 720px; margin: 0 auto;">
    <h2 style="margin-bottom: 10px;">تغییر رمز عبور</h2>
    <p class="text-muted" style="margin-bottom: 25px;">برای امنیت حساب فروشگاه، ابتدا رمز فعلی و سپس رمز جدید را وارد کنید.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-right: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('shop.password.update') }}">
        @csrf

        <div class="form-group">
            <label for="current_password">رمز عبور فعلی</label>
            <input
                type="password"
                name="current_password"
                id="current_password"
                class="form-control"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">رمز عبور جدید</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                autocomplete="new-password"
                minlength="8"
                required
            >
            <small class="help-block">رمز عبور باید حداقل ۸ کاراکتر باشد.</small>
        </div>

        <div class="form-group">
            <label for="password_confirmation">تکرار رمز عبور جدید</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">ذخیره رمز جدید</button>
    </form>
</div>
@endsection
