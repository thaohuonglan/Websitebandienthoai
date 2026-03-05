@include('admin/template/header')

<div class="container mt-4" style="max-width: 600px">

    <h4 class="text-center mb-4 text-primary">
        Cập nhật danh mục
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/admin/xu-ly-cap-nhat-danh-muc" method="post">
                @csrf

                @foreach ($categories as $category)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tên danh mục
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ $category->category_name }}"
                               required>

                        <input type="hidden"
                               name="id"
                               value="{{ $category->category_id }}">
                    </div>
                @endforeach

                <div class="d-flex justify-content-between">
                    <a href="/admin/danh-sach-danh-muc"
                       class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Cập nhật
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

