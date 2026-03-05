@include('admin/template/header')

<div class="container mt-4">

    <!-- Nút quay lại góc trên trái -->
    <a href="{{ url('/admin/don-hang') }}"
       class="btn btn-outline-secondary btn-sm mb-3">
        ← Quay lại
    </a>

    <!-- Tiêu đề căn giữa -->
    <h4 class="text-center mb-4">
        Chi tiết đơn hàng #{{ $order->order_id }}
    </h4>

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
                <td class="text-danger fw-bold">
                    {{ number_format($item->order_product_price * $item->order_product_quantity) }} đ
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@include('admin/template/footer')
