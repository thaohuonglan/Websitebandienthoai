<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use Illuminate\Support\Facades\Session;

class OrderUserController extends Controller
{
    // ======================
    // DANH SÁCH ĐƠN HÀNG
    // ======================
    public function index()
    {
        $user = session('user');

        if (!$user) {
            return redirect('/admin/dang-nhap')
                ->with('error', 'Vui lòng đăng nhập để xem đơn hàng.');
        }

        // ✅ DÙNG USER ID
        $orders = OrderModel::where('order_customer', $user['id'])
            ->orderBy('order_id', 'desc')
            ->get();

        return view('order.list', compact('orders'));
    }

    // ======================
    // CHI TIẾT ĐƠN HÀNG
    // ======================
    public function detail($id)
    {
        $user = session('user');

        if (!$user) {
            return redirect('/admin/dang-nhap')
                ->with('error', 'Vui lòng đăng nhập.');
        }

        // ✅ USER ID + LOAD CHI TIẾT
        $order = OrderModel::where('order_id', $id)
            ->where('order_customer', $user['id'])
            ->with('orderDetails')
            ->firstOrFail();

        return view('order.detail', compact('order'));
    }
}
