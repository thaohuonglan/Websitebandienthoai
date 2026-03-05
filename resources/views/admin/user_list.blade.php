@include('admin/template/header')

<div class="container mt-4">

    <!-- TIÊU ĐỀ -->
    <h4 class="text-center text-primary mb-4 fw-bold">
        Danh sách người dùng
    </h4>

    <!-- NÚT THÊM -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ url('admin/them-nguoi-dung') }}"
           class="btn btn-primary btn-sm">
            Thêm người dùng
        </a>
    </div>

    <!-- BẢNG -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Tài khoản</th>
                    <th>Họ tên</th>
                    <th>Địa chỉ</th>
                    <th width="80">Sửa</th>
                    <th width="80">Xóa</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->user_username }}</td>
                    <td>{{ $user->user_fullname }}</td>
                    <td>{{ $user->user_address }}</td>
                    <td>
                        <a href="{{ url('admin/thong-tin-nguoi-dung/'.$user->user_id) }}">
                            <img src="{{ asset('admin/img/edit.png') }}" width="28">
                        </a>
                    </td>
                    <td>
                        <a href="{{ url('admin/xoa-nguoi-dung/'.$user->user_id) }}"
                           onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                            <img src="{{ asset('admin/img/delete.png') }}" width="28">
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@include('admin/template/footer')
