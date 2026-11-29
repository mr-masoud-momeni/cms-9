@extends('Backend.layouts.Master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            @include('Backend.layouts.errors')

            <div class="panel panel-default">
                <div class="panel-heading"><h3>نوشتن آموزش جدید برای سایت اکتوشاپ</h3></div>
                <div class="panel-body">
                    @include('Backend.platform-articles._form', ['article' => null])
                </div>
            </div>
        </div>
    </div>
@endsection
