@include('template/headertrangchu')

<body style="background-color:#eef2f5;">

<style>
/* --- GRID CONTAINER --- */
.container-products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
    margin: 20px auto 0;
    padding: 10px;
    max-width: 1200px;
    align-items: start;
}

.container-products.single {
    grid-template-columns: 1fr;
    max-width: 400px; /* reduced width when single product */
    padding: 20px; /* add breathing room */
    justify-items: center;
}

/* --- CARD SẢN PHẨM --- */
.product-card {
    background-color: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    text-align: center;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    min-height: 420px;
    width: 100%;
    border: 1px solid #f0f0f0;
    position: relative;
    box-sizing: border-box;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.product-card img {
    width: 100%;
    max-height: 220px;
    object-fit: contain;
    padding: 15px;
    transition: transform 0.5s;
}

.product-card:hover img {
    transform: scale(1.05);
}

/* Phần nội dung text trong card */
.card-body-custom {
    padding: 0 15px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-card h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 10px 0 5px 0;
    color: #333;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}

.product-card p.price {
    color: #d70018;
    font-weight: bold;
    font-size: 1.1rem;
    margin-bottom: 5px;
}

/* Link xem chi tiết */
.detail-link {
    margin-bottom: 10px;
}
.detail-link a {
    color: #6c757d;
    text-decoration: none;
    font-size: 0.9rem;
    transition: 0.3s;
}
.detail-link a:hover { 
    color: #3490dc; 
    text-decoration: underline; 
}

/* --- NÚT HÀNH ĐỘNG --- */
.product-actions {
    display: flex;
    gap: 10px;
    padding: 15px;
    border-top: 1px solid #f0f0f0;
    margin-top: auto;
}

@media (max-width: 576px) {
    .container-products { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    .product-card { min-height: 380px; }
    .product-card img { max-height: 180px; }
}

/* CSS CHUNG CHO CẢ 2 NÚT */
.product-actions a { 
    flex: 1; /* Chia đều không gian */
    padding: 10px 0; /* Tăng độ cao nút một chút cho đẹp */
    border: none;
    border-radius: 8px; /* Bo tròn mềm mại hơn */
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Đổ bóng nhẹ mặc định */
}

/* 1. NÚT THÊM GIỎ (Màu Xanh Đậm - Đã sửa đẹp hơn) */
.btn-add-to-cart {
    background-color: #9ccaefff; /* Màu xanh chủ đạo */
    color: white;
    border: 1px solid #3490dc;
}
.btn-add-to-cart:hover {
    background-color: #2779bd; /* Đậm hơn khi hover */
    color: white;
    transform: translateY(-3px); /* Nhấc lên khi hover */
    box-shadow: 0 4px 12px rgba(52, 144, 220, 0.4); /* Bóng xanh */
}

/* 2. NÚT MUA NGAY (Màu Đỏ) */
.btn-buy-now {
    background-color: #d70018;
    color: white;
    border: 1px solid #d70018;
}
.btn-buy-now:hover {
    background-color: #b30014;
    color: white;
    transform: translateY(-3px); /* Nhấc lên khi hover */
    box-shadow: 0 4px 12px rgba(215, 0, 24, 0.4); /* Bóng đỏ */
}

</style>

<div class="container py-5">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="color: #333; border-bottom: 3px solid #3490dc; display: inline-block; padding-bottom: 5px;">
            Danh sách sản phẩm
        </h2>
    </div>

    {{-- FILTER SECTION --}}
    <div class="row mb-4">
        <div class="col-12">
            @php $searchActive = request('search') ? true : false; @endphp

            @if($searchActive)
                <div class="mb-2">
                    <button id="toggleFilterBtn" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-funnel"></i> Hiện bộ lọc
                    </button>
                </div>
            @endif

            <div id="filterBox" style="display: {{ $searchActive ? 'none' : 'block' }};">
                <form method="GET" action="{{ url('/san-pham') }}" class="row g-3 align-items-end">
                    {{-- Search Input (hidden để giữ giá trị nếu có) --}}
                    @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    {{-- Filter Category --}}
                    <div class="col-md-4">
                        <label for="category" class="form-label fw-bold">Hãng sản phẩm</label>
                        <select class="form-select" name="category" id="category">
                            <option value="">-- Tất cả --</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}" {{ request('category') == $cat->category_id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Price Min --}}
                    <div class="col-md-3">
                        <label for="price_min" class="form-label fw-bold">Giá tối thiểu (₫)</label>
                        <input type="number" class="form-control" name="price_min" id="price_min" 
                               placeholder="0" value="{{ request('price_min') }}">
                    </div>

                    {{-- Filter Price Max --}}
                    <div class="col-md-3">
                        <label for="price_max" class="form-label fw-bold">Giá tối đa (₫)</label>
                        <input type="number" class="form-control" name="price_max" id="price_max" 
                               placeholder="999999999" value="{{ request('price_max') }}">
                    </div>

                    {{-- Filter Button --}}
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-funnel"></i> Lọc
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- END FILTER SECTION --}}

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            var btn = document.getElementById('toggleFilterBtn');
            if(btn){
                btn.addEventListener('click', function(){
                    var box = document.getElementById('filterBox');
                    if(box.style.display === 'none'){
                        box.style.display = 'block';
                        btn.innerHTML = '<i class="bi bi-funnel"></i> Ẩn bộ lọc';
                    } else {
                        box.style.display = 'none';
                        btn.innerHTML = '<i class="bi bi-funnel"></i> Hiện bộ lọc';
                    }
                });
            }
        });
    </script>

    <div class="container-products {{ (is_countable($products) ? count($products) : $products->count()) === 1 ? 'single' : '' }}">
        @foreach($products as $p)
            <div class="product-card" style="max-width:520px;">
                <a href="{{ route('product.detail', $p->product_id) }}">
                    <img src="{{ asset($p->product_img) }}" alt="{{ $p->product_name }}">
                </a>

                <div class="card-body-custom">
                    <h3>{{ $p->product_name }}</h3>
                    <p class="price">{{ number_format($p->product_price) }}₫</p>
                    <div class="detail-link">
                        <a href="{{ route('product.detail', $p->product_id) }}">Xem chi tiết</a>
                    </div>
                </div>
                
                <div class="product-actions">
                    {{-- NÚT THÊM GIỎ --}}
                    <a href="{{ route('product.addToCart', $p->product_id) }}" class="btn-add-to-cart">
                        <i class="fas fa-cart-plus"></i> Thêm giỏ
                    </a>

                    {{-- NÚT MUA NGAY --}}
                    <a href="{{ route('product.detail', $p->product_id) }}" class="btn-buy-now">Mua ngay</a>
                </div>
            </div>
        @endforeach

        @if((is_countable($products) ? count($products) : $products->count()) === 0)
        <div class="text-center py-5" style="grid-column: 1/-1;">
            <p style="font-size: 1.2rem; color: #999; font-weight: 500;">
                <i class="bi bi-search" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                Không tìm thấy sản phẩm nào
            </p>
        </div>
        @endif
    </div>
</div>

@include('template/footertrangchu')
</body>