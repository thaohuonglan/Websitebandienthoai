@include('admin/template/header')

<div class="container mt-4">

    <h4 class="text-center text-primary mb-4 fw-bold">
        Quản lý đơn hàng
    </h4>


    <table class="table table-bordered text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $o)
            <tr>
                <td>#{{ $o->order_id }}</td>
                <td>{{ $o->order_customer }}</td>
                <td>{{ $o->order_date }}</td>
                <td>
                    @if($o->order_status == 1)
                        <span class="badge bg-warning">Mới đặt</span>
                    @else
                        <span class="badge bg-success">Đã xử lý</span>
                    @endif
                </td>
                <td>
                    <a href="{{ url('/admin/don-hang/'.$o->order_id) }}"
                       class="btn btn-info btn-sm">
                        Xem
                    </a>

                    <a href="{{ url('/admin/don-hang/xoa/'.$o->order_id) }}"
                       onclick="return confirm('Xóa đơn hàng này?')"
                       class="btn btn-danger btn-sm">
                        Xóa
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@include('admin/template/footer')
