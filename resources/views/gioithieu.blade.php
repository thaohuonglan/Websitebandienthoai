@include('template/headertrangchu')

@section('title', 'Giới thiệu')

@section('content')

<!-- Banner nhỏ trên trang giới thiệu -->
<div class="py-5 text-center" style="background: linear-gradient(90deg, #587C6D, #84A396); color: white;">
    <h1 class="fw-bold">Về My Store</h1>
    <p class="mb-0">Mang đến những chiếc điện thoại chính hãng chất lượng cao cho bạn</p>
</div>

<!-- Nội dung chính -->
<div class="container py-5">

    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-3">
            <img src="https://penviet.com/wp-content/uploads/2021/12/thiet-ke-shop-dien-thoai-a0-1024x725.jpg" 
                 class="img-fluid rounded shadow" 
                 alt="Giới thiệu Shop Hono">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold">📱 Chúng tôi là Shop Hono</h2>
            <p>
                Shop Hono tự hào là địa chỉ cung cấp điện thoại chính hãng uy tín tại Việt Nam. 
                Với nhiều năm kinh nghiệm, chúng tôi cam kết mang đến cho khách hàng những sản phẩm chất lượng, dịch vụ tốt và giá cả cạnh tranh.
            </p>
            <ul class="list-unstyled">
                <li>✔ Các dòng điện thoại chính hãng: Apple, Samsung, Xiaomi, Oppo...</li>
                <li>✔ Giá tốt nhất thị trường</li>
                <li>✔ Hỗ trợ trả góp 0%</li>
                <li>✔ Bảo hành chính hãng và đổi trả trong 7 ngày</li>
                <li>✔ Giao hàng nhanh trên toàn quốc</li>
            </ul>
        </div>
    </div>

    <!-- Section sứ mệnh -->
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm h-100">
                <h4 class="fw-bold">Sứ mệnh</h4>
                <p>Đem đến sản phẩm công nghệ chất lượng với trải nghiệm mua sắm an toàn, nhanh chóng và tiện lợi.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm h-100">
                <h4 class="fw-bold">Tầm nhìn</h4>
                <p>Trở thành shop điện thoại uy tín hàng đầu tại Việt Nam, được khách hàng tin tưởng và yêu mến.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 border rounded shadow-sm h-100">
                <h4 class="fw-bold">Giá trị cốt lõi</h4>
                <p>Chất lượng – Uy tín – Giá trị – Hài lòng khách hàng là kim chỉ nam cho mọi hoạt động của chúng tôi.</p>
            </div>
        </div>
    </div>

</div>

@include('template/footertrangchu')
