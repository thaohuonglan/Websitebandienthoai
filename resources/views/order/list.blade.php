@extends('admin.template.layout')

@section('content')
{{-- 💡 Thêm lớp mt-5 vào div container để đẩy toàn bộ nội dung xuống dưới một chút --}}
<div class="container mt-5"> 
    
    {{-- 💡 Thêm lớp text-center để căn giữa dòng tiêu đề --}}
    <h4 class="mb-4 text-center">Đơn hàng của tôi</h4> 

    {{-- Bảng sẽ nằm ngay dưới tiêu đề, khoảng cách được kiểm soát bởi mb-4 của h4 --}}
    <table class="table table-bordered text-center"> 
        <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody> 
        @forelse($orders as $o)
        <tr>
            <td>#{{ $o->order_id }}</td>
            <td>{{ $o->order_date }}</td>
            <td>{{ number_format($o->total()) }} đ</td>
            <td>
                @if($o->order_status == 1)
                    <span class="badge bg-warning">Mới đặt</span>
                @else
                    <span class="badge bg-success">Đã xử lý</span>
                @endif
            </td>
            <td>
                <a href="{{ url('/don-hang/'.$o->order_id) }}"
                   class="btn btn-info btn-sm">
                    Xem chi tiết
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Bạn chưa có đơn hàng nào</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection