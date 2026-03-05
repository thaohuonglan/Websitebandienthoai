@extends('admin.template.layout')

@section('content')
<div class="container mt-4">

    {{-- 🔙 Nút quay lại góc trái --}}
    <div class="mb-3">
        <a href="{{ url('/don-hang') }}" class="btn btn-outline-secondary btn-sm">
            ← Quay lại danh sách
        </a>
    </div>

    {{-- 🧾 Tiêu đề căn giữa --}}
    <h4 class="text-center mb-4">
        Chi tiết đơn hàng #{{ $order->order_id }}
    </h4>

    {{-- ℹ️ Thông tin đơn hàng --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <p><b>Ngày đặt:</b> {{ $order->order_date }}</p>
        </div>
        <div class="col-md-6 text-end">
            <p>
                <b>Trạng thái:</b>
                @if($order->order_status == 1)
                    <span class="badge bg-warning">Mới đặt</span>
                @else
                    <span class="badge bg-success">Đã xử lý</span>
                @endif
            </p>
        </div>
    </div>

    {{-- 📦 Bảng chi tiết sản phẩm --}}
    <table class="table table-bordered text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Mã SP</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderDetails as $item)
            <tr>
                <td>{{ $item->order_product_id }}</td>
                <td>{{ number_format($item->order_product_price) }} đ</td>
                <td>{{ $item->order_product_quantity }}</td>
                <td class="text-danger">
                    {{ number_format($item->order_product_price * $item->order_product_quantity) }} đ
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 💰 Tổng tiền --}}
    <div class="text-end mt-3">
        <h5>
            Tổng tiền:
            <span class="text-danger fw-bold">
                {{ number_format($order->total()) }} đ
            </span>
        </h5>
    </div>

</div>
@endsection
