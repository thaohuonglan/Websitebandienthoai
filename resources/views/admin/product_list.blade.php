@include('admin/template/header')

<div class="container mt-4">

    <!-- TIÊU ĐỀ -->
    <h4 class="text-center text-primary mb-4 fw-bold">
        Danh sách sản phẩm
    </h4>

    <!-- NÚT THÊM -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ url('admin/them-san-pham') }}"
           class="btn btn-primary btn-sm">
            Thêm sản phẩm
        </a>
    </div>

    <!-- BẢNG -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Ảnh</th>
                    <th>Danh mục</th>
                    <th width="80">Sửa</th>
                    <th width="80">Xóa</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product->product_name }}</td>
                    <td class="text-danger fw-semibold">
                        {{ number_format($product->product_price, 0) }} đ
                    </td>
                    <td>
                        <img src="{{ asset($product->product_img) }}"
                             width="80"
                             class="img-thumbnail">
                    </td>
                    <td>{{ $product->category_name }}</td>
                    <td>
                        <a href="{{ url('admin/thong-tin-san-pham/'.$product->product_id) }}">
                            <img src="{{ asset('admin/img/edit.png') }}" width="28">
                        </a>
                    </td>
                    <td>
                        <a href="{{ url('admin/xoa-san-pham/'.$product->product_id) }}"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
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
