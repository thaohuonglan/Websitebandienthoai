@include('admin/template/header')

<div class="container mt-4">

    <!-- TIÊU ĐỀ -->
    <h4 class="text-center text-primary mb-4 fw-bold">
        Danh sách danh mục
    </h4>

    <!-- NÚT THÊM -->
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ url('admin/them-danh-muc') }}"
           class="btn btn-primary btn-sm">
            Thêm danh mục
        </a>
    </div>

    <!-- BẢNG -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th width="100">ID</th>
                    <th>Tên danh mục</th>
                    <th width="80">Sửa</th>
                    <th width="80">Xóa</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->category_id }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>
                        <a href="{{ url('admin/thong-tin-danh-muc/'.$category->category_id) }}">
                            <img src="{{ asset('admin/img/edit.png') }}" width="28" alt="Sửa">
                        </a>
                    </td>
                    <td>
                        <a href="{{ url('admin/xoa-danh-muc/'.$category->category_id) }}"
                           onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?')">
                            <img src="{{ asset('admin/img/delete.png') }}" width="28" alt="Xóa">
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@include('admin/template/footer')
