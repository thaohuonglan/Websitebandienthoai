@include('admin/template/header')

<div class="container mt-4">

    <a href="{{ url('/admin/danh-sach-nguoi-dung') }}"
       class="btn btn-outline-secondary btn-sm mb-3">
        ← Quay lại
    </a>

    <h4 class="text-center mb-4 text-primary">
        Cập nhật tài khoản người dùng
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/admin/xu-ly-cap-nhat-nguoi-dung"
                  method="post"
                  class="row g-3">
                @csrf

                <input type="hidden" name="id" value="{{ $user->user_id }}">

                <div class="col-md-6">
                    <label class="fw-semibold">Tên đăng nhập</label>
                    <input type="text"
                           name="username"
                           class="form-control"
                           value="{{ $user->user_username }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="fw-semibold">Họ tên</label>
                    <input type="text"
                           name="fullname"
                           class="form-control"
                           value="{{ $user->user_fullname }}"
                           required>
                </div>

                <div class="col-12">
                    <label class="fw-semibold">Địa chỉ</label>
                    <input type="text"
                           name="address"
                           class="form-control"
                           value="{{ $user->user_address }}"
                           required>
                </div>

                <div class="col-12 d-flex justify-content-between mt-3">
                    <a href="/admin/danh-sach-nguoi-dung"
                       class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button class="btn btn-primary">
                        Cập nhật
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@include('admin/template/footer')
