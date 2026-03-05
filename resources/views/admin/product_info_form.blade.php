@include('admin/template/header')

<div class="container mt-4">

    <h4 class="text-center mb-4 text-primary">
        Cập nhật sản phẩm
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/admin/xu-ly-cap-nhat-san-pham"
                  method="post"
                  enctype="multipart/form-data"
                  class="row g-3">

                @csrf

                @foreach ($products as $product)

                <!-- CỘT TRÁI -->
                <div class="col-md-6">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tên sản phẩm
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ $product->product_name }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Giá
                        </label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               value="{{ $product->product_price }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Ảnh sản phẩm
                        </label>
                        <input type="file"
                               name="img"
                               class="form-control">

                        <input type="hidden"
                               name="img_old"
                               value="{{ $product->product_img }}">
                    </div>

                </div>

                <!-- CỘT PHẢI -->
                <div class="col-md-6">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Danh mục
                        </label>
                        <select name="category" class="form-select">
                            @foreach ($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    @if($category->category_id == $product->product_category) selected @endif>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Mô tả
                        </label>
                        <textarea name="description"
                                  rows="6"
                                  class="form-control">{{ $product->product_description }}</textarea>
                    </div>

                    <input type="hidden"
                           name="id"
                           value="{{ $product->product_id }}">

                </div>

                <!-- NÚT -->
                <div class="col-12 d-flex justify-content-between mt-3">
                    <a href="/admin/danh-sach-san-pham"
                       class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Cập nhật
                    </button>
                </div>

                @endforeach

            </form>

        </div>
    </div>

</div>

