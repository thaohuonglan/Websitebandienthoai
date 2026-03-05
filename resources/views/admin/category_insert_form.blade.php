@include('admin/template/header')

<div class="container mt-4" style="max-width: 600px">

    <h4 class="text-center mb-4 text-primary">
        Thêm danh mục
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/admin/xu-ly-them-danh-muc" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tên danh mục
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nhập tên danh mục..."
                           required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/admin/danh-sach-danh-muc"
                       class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Thêm danh mục
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

