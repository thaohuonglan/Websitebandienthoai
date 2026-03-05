@extends('admin.template.layout')

@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('shop/images/bg_6.jpg'); padding: 2em 0;">
    <div class="container">
      <div class="row no-gutters slider-text align-items-center justify-content-center">
        <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-0 bread">Giỏ hàng của bạn</h1>
        </div>
      </div>
    </div>
</div>

<section class="ftco-section ftco-cart py-5">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <div class="col-md-12 ftco-animate">
                <div class="cart-list">
                    <table class="table">
                        <thead class="thead-primary">
                            <tr class="text-center">
                                <th>Hình ảnh</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Tổng</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(session('cart') && count(session('cart')) > 0)
                                @foreach (session('cart') as $id => $item)
                                <tr class="text-center">
                                    <td class="image-prod">
                                        <div class="img" style="background-image:url({{ asset($item['image']) }}); width: 100px; height: 100px; background-size: cover; margin: 0 auto;"></div>
                                    </td>
                                    
                                    <td class="product-name">
                                        <h3>{{ $item['name'] }}</h3>
                                    </td>
                                    
                                    <td class="price">{{ number_format($item['price'], 0, ',', '.') }} VND</td>
                                    
                                    <td class="quantity">
                                        {{-- Form cập nhật --}}
                                        <form action="{{ route('mycart.update', $id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group mb-3" style="width: 100px; margin: 0 auto;">
                                                <input type="number" name="quantity" class="quantity form-control input-number text-center" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()">
                                            </div>
                                        </form>
                                    </td>
                                    
                                    <td class="total">
                                        {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} VND
                                    </td>
                                    
                                    <td class="product-remove">
                                        {{-- Form xóa --}}
                                        <form action="{{ route('mycart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            
                                            {{-- ĐÃ THÊM ONCLICK CONFIRM TẠI ĐÂY --}}
                                            <button type="submit" 
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng không?');">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                            
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">Giỏ hàng trống</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kiểm tra User Profile --}}
        @if(Auth::check() && method_exists(Auth::user(), 'isProfileComplete') && !Auth::user()->isProfileComplete())
            <div class="alert alert-warning text-center mt-3">
                <strong>Cảnh báo!</strong> Vui lòng hoàn thành việc cập nhật thông tin trước khi đặt hàng.
            </div>
        @endif

        <div class="row justify-content-center mt-5">
            <div class="col col-lg-5 col-md-6 cart-wrap ftco-animate">
                <div class="cart-total mb-3 p-3 border rounded">
                    <h3 class="mb-4">Tổng giỏ hàng</h3>
                    
                    @php
                        $total = 0;
                        if(session('cart')) {
                            foreach(session('cart') as $details) {
                                $total += $details['price'] * $details['quantity'];
                            }
                        }
                    @endphp

                    <p class="d-flex">
                        <span>Tạm tính</span>
                        <span class="ms-auto">{{ number_format($total, 0, ',', '.') }} VND</span>
                    </p>
                    <hr>
                    <p class="d-flex total-price">
                        <span>Tổng cộng</span>
                        <span class="ms-auto fw-bold text-danger">{{ number_format($total, 0, ',', '.') }} VND</span>
                    </p>
                </div>
                <p class="text-center">
                    <a href="{{ route('mycart.checkout') }}" class="btn btn-primary py-3 px-4 w-100">Tiến hành đặt hàng</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection