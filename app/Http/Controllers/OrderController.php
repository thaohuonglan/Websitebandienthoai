<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    // ======================
    // ADMIN - DANH SÁCH ĐƠN HÀNG
    // ======================
    public function index()
    {
        if (!session()->has('user')) {
            return redirect('/admin/dang-nhap');
        }

        $orders = OrderModel::orderBy('order_id', 'desc')->get();

        return view('admin.donhang', compact('orders'));
    }

    // ======================
    // ADMIN - CHI TIẾT ĐƠN HÀNG
    // ======================
    public function detail($id)
    {
        if (!session()->has('user')) {
            return redirect('/admin/dang-nhap');
        }

        $order = OrderModel::with('orderDetails')->findOrFail($id);

        return view('admin.chitietdonhang', compact('order'));
    }

    // ======================
    // ADMIN - XÓA ĐƠN HÀNG
    // ======================
    public function delete($id)
    {
        if (!session()->has('user')) {
            return redirect('/admin/dang-nhap');
        }

        $order = OrderModel::findOrFail($id);

        // Xóa chi tiết đơn hàng trước
        $order->orderDetails()->delete();

        // Xóa đơn hàng
        $order->delete();

        return redirect('/admin/don-hang')
            ->with('success', 'Đã xóa đơn hàng thành công');
    }
}
