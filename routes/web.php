<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session; // Thêm cái này nếu cần debug session

// Import các Controller
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderUserController;
use App\Http\Controllers\OrderController;


// ====================================================
// 1. KHU VỰC FRONTEND (KHÁCH HÀNG & NGƯỜI DÙNG)
// ====================================================

// Trang chủ (Nơi User thường sẽ được chuyển hướng tới sau khi đăng nhập)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('home', [HomeController::class, 'index']);

// Trang danh sách sản phẩm
Route::get('/san-pham', [HomeController::class, 'sanpham']);

// Trang chi tiết sản phẩm (Dành cho khách xem)
// Đã xóa route trùng lặp trỏ về ProductController::show (vì hàm đó view admin)
Route::get('/chi-tiet-san-pham/{id}', [HomeController::class, 'productDetail'])->name('product.detail');

// Trang giới thiệu & Liên hệ
Route::get('/gioi-thieu', [HomeController::class, 'gioithieu']);
Route::get('/lien-he', [HomeController::class, 'lienhe']);

// --- Chức năng Giỏ hàng ---
Route::prefix('gio-hang')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cap-nhat/{id}', [CartController::class, 'update'])->name('mycart.update');
    Route::delete('/xoa/{id}', [CartController::class, 'remove'])->name('mycart.remove');
    // Trang hiển thị form thanh toán
    Route::get('/thanh-toan', [CartController::class, 'checkout'])->name('mycart.checkout');
});

// Ajax thêm vào giỏ hàng
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('product.addToCart');

// Xử lý đặt hàng (Nên dùng POST thay vì GET để bảo mật, nhưng mình giữ tạm theo code cũ của bạn)
Route::get('/xu-ly-dat-hang', [CartController::class, 'order'])->name('cart.order'); 

// danh sách đơn hàng của user
Route::get('/don-hang', [OrderUserController::class, 'index']);

// chi tiết đơn hàng
Route::get('/don-hang/{id}', [OrderUserController::class, 'detail']);

Route::post('/gio-hang/dat-hang', [CartController::class, 'order']);

// ====================================================
// 2. KHU VỰC ADMIN (QUẢN TRỊ VIÊN)
// ====================================================

Route::prefix('admin')->group(function () {
    
    // --- AUTH (Đăng nhập / Đăng ký / Đăng xuất) ---
    Route::get('dang-nhap', [UserController::class, 'login']);
    Route::post('xu-ly-dang-nhap', [UserController::class, 'action_login']); // Hàm này đã sửa ở bước trước
    Route::get('thoat', [UserController::class, 'logout']);
    
    // Đăng ký (View tĩnh)
    Route::get('register', function () {
        return view('admin.register');
    });

    // --- Quản lý Người dùng ---
    Route::get('danh-sach-nguoi-dung', [UserController::class, 'get_all']); // Admin sẽ được chuyển hướng về đây
    Route::get('them-nguoi-dung', [UserController::class, 'insert_form']);
    Route::post('xu-ly-them-nguoi-dung', [UserController::class, 'action_insert']);
    Route::get('xoa-nguoi-dung/{id}', [UserController::class, 'del']);
    Route::get('thong-tin-nguoi-dung/{id}', [UserController::class, 'show']);
    Route::post('xu-ly-cap-nhat-nguoi-dung', [UserController::class, 'action_update']);

    // --- Quản lý Danh mục ---
    Route::get('danh-sach-danh-muc', [CategoryController::class, 'get_all']);
    Route::get('them-danh-muc', [CategoryController::class, 'insert_form']);
    Route::post('xu-ly-them-danh-muc', [CategoryController::class, 'action_insert']);
    Route::get('xoa-danh-muc/{id}', [CategoryController::class, 'del']);
    Route::get('thong-tin-danh-muc/{id}', [CategoryController::class, 'show']);
    Route::post('xu-ly-cap-nhat-danh-muc', [CategoryController::class, 'action_update']);

    // --- Quản lý Sản phẩm ---
    Route::get('danh-sach-san-pham', [ProductController::class, 'get_all']);
    Route::get('them-san-pham', [ProductController::class, 'insert_form']);
    Route::post('xu-ly-them-san-pham', [ProductController::class, 'action_insert']);
    Route::get('xoa-san-pham/{id}', [ProductController::class, 'del']);
    Route::get('thong-tin-san-pham/{id}', [ProductController::class, 'show']); // Hàm show này trả về view Admin
    Route::post('xu-ly-cap-nhat-san-pham', [ProductController::class, 'action_update']);

    // --- Quản lý Đơn hàng ---
Route::get('don-hang', [OrderController::class, 'index']);
Route::get('don-hang/{id}', [OrderController::class, 'detail']);
Route::get('don-hang/xoa/{id}', [OrderController::class, 'delete']);

});

// ====================================================
// CÁC ROUTE TEST / DEBUG (Có thể xóa khi chạy thật)
// ====================================================

Route::get('laydulieu', function () {
    $data = DB::table('user')->get();
    print_r($data);
});

Route::prefix('greeting')->group(function () {
    Route::get('vn', function () { return "Xin chào!"; });
    Route::get('en', function () { return "Hello!"; });
});