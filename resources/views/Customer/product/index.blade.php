@extends('Customer.layouts.Master')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            @if($createproduct=session('createproduct'))
                <div class="alert alert-success">
                    {{$createproduct}}
                </div>
            @endif
            @if($articleupdate=session('articleupdate'))
                 <div class="alert alert-success">
                     {{$articleupdate}}
                 </div>
            @endif
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    <span>لیست محصولات</span>
                    <a href="{{ route('shop.product.create') }}" class="btn btn-primary btn-sm pull-left">ایجاد محصول</a>
                </div>
                <div class="panel-body">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>عنوان محصول</th>
                            @if($canPin)
                                <th>ترتیب پین</th>
                            @endif
                            <th>موجودی</th>
                            <th>تاریخ ارسال</th>
                            @if($canPin)
                                <th>وضعیت پین</th>
                            @endif
                            <th width="50px"></th>
                            <th width="50px"></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $product)
                            <tr class="item{{$product->id}}">
                                <td>{{$product->title}}</td>
                                @if($canPin)
                                    <td>
                                        @if($product->pinned_at)
                                            <span class="label label-info">پین {{ $product->pin_position ?? '—' }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endif
                                <td>
                                    {{$product->stock_label}}
                                    @if($product->stock <= 0)
                                        <span class="text-danger"> (ناموجود)</span>
                                    @endif
                                </td>
                                <td>{{$product->created_at}}</td>
                                @if($canPin)
                                    <td>
                                        <form method="post" action="{{ route('shop.product.pin', $product->slug) }}" style="display:inline;">
                                            {!! csrf_field() !!}
                                            <button type="submit" class="btn btn-xs btn-default">
                                                {{ $product->pinned_at ? 'برداشتن پین' : 'پین کردن' }}
                                            </button>
                                        </form>
                                    </td>
                                @endif
                                <td>
                                    <a href="{{route('shop.product.edit',$product->slug)}}"><i class="fa fa-2x fa-pencil-square-o" aria-hidden="true"></i></a>
                                </td>
                                <td>
                                    <a class="deleteAjax" data-toggle="modal" data-target="#DeleteModal" data-id="{{$product->id}}"><i class="fa fa-2x fa-trash-o" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="panel-footer">
                    <div class="text-muted">
                        نمایش {{ $products->firstItem() ?? 0 }} تا {{ $products->lastItem() ?? 0 }} از {{ $products->total() }} محصول
                    </div>
                    @if($products->hasPages())
                        <div class="text-center">
                            {{ $products->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </div>

                <div class="modal fade" id="DeleteModal" role="dialog">
                    <div class="modal-dialog margin-top-60">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">حذف گروه</h4>
                            </div>
                            <form method="post" action="" class="FormDelete" id="FormDeleteId">
                                <div class="modal-body">
                                    {!! csrf_field() !!}
                                    {{method_field('delete')}}
                                    <input type="hidden" id="ajaxDeleteID" name="id" value="">
                                    <p>آیا از حذف این محصول اطمینان دارید؟</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">خیر</button>
                                    <button type="submit" class="btn btn-success">بله</button>
                                    <span class="pull-right" id="deleteMsg" style="color:#5cb85c;"></span>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).on("click", ".deleteAjax", function () {
            var DeleteID = $(this).data('id');
            $("#DeleteModal .modal-body #ajaxDeleteID").val(DeleteID);
            var action = '{{ route('shop.product.destroy', ['product' => '__PRODUCT__']) }}';
            action = action.replace('__PRODUCT__', DeleteID);
            $(".FormDelete").attr("action", action);
        });

        $(document).ready(function () {
            $('.FormDelete').submit(function (event) {
                event.preventDefault();
                var $this = $(this);
                var url = $this.attr('action');
                $.ajax({
                    type: 'POST',
                    url: url,
                    datatype: 'JSON',
                    data: $this.serialize(),
                    success: function(data) {
                        if(data.success){
                            $('#DeleteModal').modal('toggle');
                            $('.item'+data.success.id).delay(5000).remove();
                        }
                    }
                });
            });
        });

        $('#category').selectpicker();
    </script>
@endsection
