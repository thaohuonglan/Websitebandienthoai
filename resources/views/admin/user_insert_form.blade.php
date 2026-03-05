@include('admin/template/header')

<div class="container mt-4">

    <a href="{{ url('/admin/danh-sach-nguoi-dung') }}"
       class="btn btn-outline-secondary btn-sm mb-3">
        ← Quay lại
    </a>

    <div class="card shadow-sm mx-auto" style="max-width:500px">
        <div class="card-body">
            <h5 class="text-center text-primary mb-4">
                Đăng ký tài khoản người dùng
            </h5>

            <form action="/admin/xu-ly-them-nguoi-dung" method="post">
                @csrf

                <label>Tài khoản</label>
                <input type="text" name="username" class="form-control mb-3" required>

                <label>Mật khẩu</label>
                <input type="password" name="password" class="form-control mb-3" required>

                <label>Họ tên</label>
                <input type="text" name="fullname" class="form-control mb-3" required>

                <label>Địa chỉ</label>
                <input type="text" name="address" class="form-control mb-4" required>

                <button class="btn btn-primary w-100">
                    Đăng ký
                </button>
            </form>
        </div>
    </div>
</div>

@include('admin/template/footer')
