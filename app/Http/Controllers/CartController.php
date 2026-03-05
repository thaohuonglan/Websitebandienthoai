<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CartController extends Controller
{
    // 1. Xem giỏ hàng
    public function index()
    {
        $cart = Session::get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // 2. Thêm vào giỏ hàng
    public function addToCart($id)
    {
        $product = ProductModel::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Sản phẩm không tồn tại');
        }

        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id'       => $product->product_id,
                'name'     => $product->product_name,
                'price'    => $product->product_price,
                'quantity' => 1,
                'image'    => $product->product_img,
            ];
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    // 3. Cập nhật số lượng
    public function update(Request $request, $id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $quantity = (int)$request->quantity;
            if ($quantity > 0) {
                $cart[$id]['quantity'] = $quantity;
                Session::put('cart', $cart);
            }
        }

        return redirect()->back();
    }

    // 4. Xóa sản phẩm khỏi giỏ
    public function remove($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        return redirect()->back();
    }

    // 5. Trang thanh toán
    public function checkout()
    {
        if (!session()->has('user')) {
            return redirect('/admin/dang-nhap')
                ->with('error', 'Vui lòng đăng nhập để thanh toán');
        }

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect('/gio-hang')->with('error', 'Giỏ hàng trống!');
        }

        return view('cart.checkout', compact('cart'));
    }

    // 6. Xử lý đặt hàng
    public function order()
    {
        if (!Session::has('cart') || empty(Session::get('cart'))) {
            return redirect('/gio-hang')->with('error', 'Giỏ hàng trống!');
        }

        if (!session()->has('user')) {
            return redirect('/admin/dang-nhap');
        }

        $cart = Session::get('cart');

        // 1. Tạo đơn hàng
        $order = new OrderModel();
        $order->order_date = Carbon::now();
        $order->order_customer = session('user')['id'];
        $order->order_status = 1; // 1 = mới đặt
        $order->save();

        // 2. Lưu chi tiết đơn hàng
        foreach ($cart as $item) {
            $detail = new OrderDetailModel();
            $detail->order_id = $order->order_id;
            $detail->order_product_id = $item['id'];
            $detail->order_product_quantity = $item['quantity'];
            $detail->order_product_price = $item['price'];
            $detail->save();
        }

        // 3. Xóa giỏ hàng
        Session::forget('cart');

        return redirect('/don-hang')->with('success', 'Đặt hàng thành công!');
    }
}
