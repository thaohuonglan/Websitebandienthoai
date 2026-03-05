@include('template/headertrangchu')

@section('title', $product->product_name)

@section('content')

<style>
/* CSS cho Trang chi tiết */
.product-detail-container {
    max-width: 900px;
    margin: 20px auto; 
    padding: 20px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 10px;
    display: flex;
    gap: 30px;
}

.product-image {
    flex: 1;
}

.product-image img {
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: contain;
    border-radius: 8px;
}

.product-info {
    flex: 2;
    text-align: left;
}

.product-info h1 {
    font-size: 2rem;
    color: #333;
    margin-bottom: 10px;
}

.product-info .price {
    font-size: 1.8rem;
    color: #ff6347;
    font-weight: bold;
    margin-bottom: 20px;
}

.product-info .description {
    line-height: 1.6;
    color: #666;
    margin-bottom: 30px;
}

/* --- SỬA CSS NÚT HÀNH ĐỘNG --- */
.action-buttons {
    display: flex;
    gap: 15px; /* Khoảng cách giữa 2 nút */
}

.action-buttons a {
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
    text-decoration: none; /* Bỏ gạch chân thẻ a */
    display: inline-block;
    text-align: center;
    font-weight: 600;
}

.action-buttons a:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.btn-buy-now-lg {
    background-color: #ff6347;
    color: white;
}

.btn-add-to-cart-lg {
    background-color: #3490dc;
    color: white;
}

/* CSS NÚT QUAY LẠI */
.back-link-container {
    max-width: 900px;
    margin: 0 auto 10px auto;
}
.btn-back {
    display: inline-block;
    padding: 8px 15px;
    background-color: #6c757d;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: background-color 0.3s;
}
.btn-back:hover {
    background-color: #5a6268;
    color: white;
}
</style>

{{-- Nội dung HTML --}}
<div class="back-link-container">
    <a href="{{ url('/san-pham') }}" class="btn-back">⬅️ Quay lại danh sách</a> 
</div>

<div class="product-detail-container">
    <div class="product-image">
        <img src="{{ asset($product->product_img) }}" alt="{{ $product->product_name }}">
    </div>
    
    <div class="product-info">
        <h1>{{ $product->product_name }}</h1>
        
        <p class="price">{{ number_format($product->product_price) }} đ</p>
        
        <div class="description">
            <h2>Mô tả sản phẩm</h2>
            <p>{{ $product->product_description ?? 'Sản phẩm chưa có mô tả chi tiết.' }}</p>
        </div>

        <div class="action-buttons">
            {{-- 
               LƯU Ý: Cả 2 nút đều gọi đến cùng 1 route thêm giỏ hàng.
               Việc chuyển hướng sang trang giỏ hàng sẽ do Controller quyết định (xem Bước 2).
            --}}

            {{-- Nút Mua ngay --}}
            <a href="{{ route('product.addToCart', $product->product_id) }}" class="btn-buy-now-lg">
                Mua ngay
            </a>

            {{-- Nút Thêm vào giỏ --}}
            <a href="{{ route('product.addToCart', $product->product_id) }}" class="btn-add-to-cart-lg">
                Thêm vào giỏ
            </a>
        </div>
    </div>
</div>