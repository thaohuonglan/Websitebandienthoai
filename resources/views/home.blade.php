@include('template/headertrangchu')

<body style="background-color:#eef2f5;">

<style>
/* --- Carousel arrow --- */
.carousel-control-prev,
.carousel-control-next {
    width: 5%;
}
.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-image: none !important;
    width: 35px;
    height: 35px;
    background-color: rgba(0,0,0,0.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.carousel-control-prev-icon::after,
.carousel-control-next-icon::after {
    content: "";
    border: solid #fff;
    border-width: 0 3px 3px 0;
    display: inline-block;
    padding: 6px;
}
.carousel-control-prev-icon::after { transform: rotate(135deg); }
.carousel-control-next-icon::after { transform: rotate(-45deg); }
.carousel-control-prev:hover .carousel-control-prev-icon,
.carousel-control-next:hover .carousel-control-next-icon {
    background-color: rgba(0,0,0,0.6);
    transition: 0.3s;
}

/* --- GRID CONTAINER --- */
.container-products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); 
    gap: 30px;
    margin-top: 20px;
    justify-content: center;
    padding: 10px;
}

/* --- CARD SẢN PHẨM (Style mới) --- */
.product-card {
    background-color: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    text-align: center;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
    border: 1px solid #f0f0f0;
    position: relative;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.product-card img {
    width: 100%;
    height: 200px;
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

.product-card h6 {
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

/* --- NÚT HÀNH ĐỘNG (Style mới đồng bộ trang sản phẩm) --- */
.product-actions {
    display: flex;
    gap: 10px;
    padding: 15px;
    border-top: 1px solid #f0f0f0;
    margin-top: auto;
}

/* CSS CHUNG CHO CẢ 2 NÚT */
.product-actions a { 
    flex: 1; /* Chia đều không gian */
    padding: 10px 0; 
    border: none;
    border-radius: 8px; /* Bo tròn mềm mại hơn */
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
}

/* 1. NÚT THÊM GIỎ (Màu Xanh Pastel Đậm) */
.btn-add-to-cart {
    background-color: #9ccaefff; /* Màu xanh chủ đạo */
    color: white;
    border: 1px solid #3490dc;
}
.btn-add-to-cart:hover {
    background-color: #2779bd; /* Đậm hơn khi hover */
    color: white;
    transform: translateY(-3px); 
    box-shadow: 0 4px 12px rgba(52, 144, 220, 0.4); 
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
    transform: translateY(-3px); 
    box-shadow: 0 4px 12px rgba(215, 0, 24, 0.4); 
}
</style>

<div id="bannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://th.bing.com/th/id/R.426ede6199b033a40a7b7ea21f81a37a?rik=y0jl2W8kxvzcWQ&riu=http%3a%2f%2fduclinhmobile.vn%2fwp-content%2fuploads%2f2023%2f02%2fdien-thoai-oppo-moi-nhat-2022-1-1400x788.jpg&ehk=XHXT5Q%2bFVzmXCh85bXvE%2fp2qYY3CHQ%2fBkDvrlvive8k%3d&risl=&pid=ImgRaw&r=0" 
           class="d-block w-100" 
           style="height: 600px; object-fit: cover;" 
           alt="Banner 1">
      <div class="carousel-caption d-none d-md-block">
        <a href="/san-pham" class="btn btn-light fw-bold px-4 py-2 shadow">Xem tất cả sản phẩm</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://file.hstatic.net/1000329106/file/kich_co_web_ngang__9__bca71183ab0345fba2538c93ef9831a1_master.png" 
           class="d-block w-100" 
           style="height: 600px; object-fit: cover;" 
           alt="Banner 2">
      <div class="carousel-caption d-none d-md-block">
        <a href="/san-pham" class="btn btn-light fw-bold px-4 py-2 shadow">Xem tất cả sản phẩm</a>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
</div>

<div class="container py-5">
    
    {{-- Hiển thị thông báo Session nếu có (copy từ trang sản phẩm qua) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="color: #333; border-bottom: 3px solid #3490dc; display: inline-block; padding-bottom: 5px;">
            ✨ Sản phẩm nổi bật
        </h2>
    </div>
    
    <div class="container-products">
        @foreach($products as $product)
            <div class="product-card">
                {{-- Ảnh sản phẩm --}}
                <a href="{{ route('product.detail', $product->product_id) }}">
                    <img src="{{ asset($product->product_img) }}" alt="{{ $product->product_name }}">
                </a>
                
                {{-- Nội dung Text --}}
                <div class="card-body-custom">
                    <h6>{{ $product->product_name }}</h6>
                    <p class="price">{{ number_format($product->product_price) }}₫</p>
                    <div class="detail-link">
                        <a href="{{ route('product.detail', $product->product_id) }}">Xem chi tiết</a>
                    </div>
                </div>

                {{-- NÚT HÀNH ĐỘNG (Đã cập nhật giống trang sản phẩm) --}}
                <div class="product-actions">
                    {{-- 1. Thêm vào giỏ (Dùng thẻ A, Link Route GET) --}}
                    <a href="{{ route('product.addToCart', $product->product_id) }}" class="btn-add-to-cart">
                        <i class="fas fa-cart-plus"></i> Thêm giỏ
                    </a>

                    {{-- 2. Mua ngay (Link tới chi tiết hoặc mua ngay) --}}
                    <a href="{{ route('product.detail', $product->product_id) }}" class="btn-buy-now">
                        Mua ngay
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

<section class="container py-5 border-top">
    <div class="row align-items-center">
        <div class="col-md-5 mb-4 mb-md-0">
            <img src="https://th.bing.com/th/id/OIP.v19q0Vd_ZaXj4a-CRADzNwHaE7?w=256&h=180&c=7&r=0&o=7&pid=1.7&rm=3"
                 class="img-fluid rounded-3 shadow w-100"
                 alt="MyStore">
        </div>
        <div class="col-md-7 ps-md-5">
            <h3 class="fw-bold mb-3 text-primary">📱 Vì sao chọn MyStore?</h3>
            <p class="lead text-muted">
                MyStore cam kết cung cấp các dòng smartphone chính hãng Apple, Samsung, Xiaomi 
                với mức giá tốt nhất. Hỗ trợ trả góp 0%, bảo hành 12 tháng và đổi trả trong 7 ngày.
            </p>
            <div class="row mt-4">
                <div class="col-6 mb-2"><i class="fas fa-check-circle text-success me-2"></i>Hàng chính hãng 100%</div>
                <div class="col-6 mb-2"><i class="fas fa-check-circle text-success me-2"></i>Giá cạnh tranh nhất</div>
                <div class="col-6 mb-2"><i class="fas fa-check-circle text-success me-2"></i>Bảo hành toàn quốc</div>
                <div class="col-6 mb-2"><i class="fas fa-check-circle text-success me-2"></i>Giao nhanh 2 giờ</div>
            </div>
            <a href="/lien-he" class="btn btn-primary px-4 mt-3 rounded-pill shadow-sm">Liên hệ ngay</a>
        </div>
    </div>
</section>

@include('template/footertrangchu')
</body>
</html>