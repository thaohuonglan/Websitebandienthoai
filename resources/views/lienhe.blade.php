@include('template/headertrangchu')

@section('title', 'Liên hệ')

@section('content')

<!-- Banner nhỏ trên trang liên hệ -->
<div class="py-5 text-center" style="background: linear-gradient(90deg, #587C6D, #84A396); color: white;">
    <h1 class="fw-bold">Liên hệ với My Store</h1>
    <p class="mb-0">Chúng tôi luôn sẵn sàng hỗ trợ bạn!</p>
</div>

<div class="container py-5">
    <div class="row align-items-start g-4">
        <!-- Thông tin liên hệ -->
        <div class="col-md-5">
            <div class="p-4 bg-light rounded shadow-sm">
                <h3 class="fw-bold mb-3">Thông tin liên hệ</h3>
                <p><strong>Email:</strong> support@shophono.com</p>
                <p><strong>Hotline:</strong> 0123 456 789</p>
                <p><strong>Địa chỉ:</strong> 123 Đường Lý Thường Kiệt, Quận 10, TP. Hồ Chí Minh</p>
                <p><strong>Giờ làm việc:</strong> 8:00 - 20:00 (Thứ 2 - Chủ nhật)</p>

                <h5 class="mt-4 mb-2">Mạng xã hội</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-primary fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-info fs-4"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-danger fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-danger fs-4"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Bản đồ Google Maps -->
        <div class="col-md-7">
            <div class="rounded shadow-sm overflow-hidden" style="height: 400px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.067532840096!2d106.7009810753551!3d10.777188892330208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f2fa5c6c5b7%3A0x1f3f5c8c9b0a0a6b!2zMTIzIMSQxrDhu51uZyBD4bqndCBOZ2jhu41jLCBRdeG6rXAgxJDhuqFjaCBUaMO0aCBI4bqjYywgVmnhu4d0IE5hbQ!5e0!3m2!1sen!2s!4v1699999999999!5m2!1sen!2s" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>

@include('template/footertrangchu')
