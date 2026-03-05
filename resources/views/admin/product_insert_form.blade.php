@include('admin/template/header')

<div class="container mt-4">

    <h4 class="text-center mb-4 text-primary">
        Thêm sản phẩm
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/admin/xu-ly-them-san-pham"
                  method="post"
                  enctype="multipart/form-data"
                  class="row g-3">

                @csrf

                <!-- TÊN -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tên sản phẩm
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <!-- GIÁ -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Giá
                    </label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           required>
                </div>

                <!-- ẢNH -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Ảnh sản phẩm
                    </label>
                    <input type="file"
                           name="img"
                           class="form-control"
                           required>
                </div>

                <!-- DANH MỤC -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Danh mục
                    </label>
                    <select name="category" class="form-select">
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- MÔ TẢ -->
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Chi tiết sản phẩm
                    </label>
                    <textarea name="description"
                              rows="6"
                              class="form-control"></textarea>
                </div>

                <!-- NÚT -->
                <div class="col-12 d-flex justify-content-between mt-3">
                    <a href="/admin/danh-sach-san-pham"
                       class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Thêm sản phẩm
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

