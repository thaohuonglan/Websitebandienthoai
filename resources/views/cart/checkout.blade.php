@extends('admin.template.layout')

@section('content')
<div class="container mt-5">
    <h4 class="mb-4 text-center">Thanh toán đơn hàng</h4>

    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $item)
                @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ number_format($item['price']) }} đ</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($subtotal) }} đ</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Tổng cộng</th>
                <th>{{ number_format($total) }} đ</th>
            </tr>
        </tfoot>
    </table>

    <form action="{{ url('/gio-hang/dat-hang') }}" method="POST">
        @csrf
        <div class="text-end">
            <button class="btn btn-success">
                Xác nhận đặt hàng
            </button>
        </div>
    </form>
</div>
@endsection
