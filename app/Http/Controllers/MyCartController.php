<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

class MyCartController extends Controller
{
    // Xem giỏ hàng
    public function index()
    {
        $userId = Auth::id();
        // Lấy giỏ hàng của user
        $cart = Cart::where('user_id', $userId)->first();
        
        // Nếu có giỏ thì lấy items, không thì trả về collection rỗng
        $cartItems = $cart ? $cart->cartItems()->with('variant')->get() : collect();
    
        return view('page.cart.showcart', compact('cartItems'));
    }

    // Thêm vào giỏ
    public function addToCart(Request $request)
    {
        // 1. Kiểm tra sản phẩm
        // Lưu ý: Đảm bảo form gửi lên có name="productid_hidden"
        $product = Product::findOrFail($request->productid_hidden);

        // 2. Tạo hoặc lấy giỏ hàng của User
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        // 3. Lấy thông tin size và variant
        $size = $request->input('size', 'Nhỏ'); // Mặc định là Nhỏ nếu không chọn
        $qty = $request->input('qty', 1);

        $variant = ProductVariant::where('product_id', $product->product_id) // Sửa: Dùng khóa chính đúng của Product (product_id hay id?)
                                 ->where('size', $size)
                                 ->firstOrFail();

        // 4. Kiểm tra tồn kho
        if ($variant->quantity < $qty) {
            return redirect()->route('cart.index')->with('error', 'Sản phẩm tạm hết hàng hoặc không đủ số lượng.');
        }
    
        // 5. Kiểm tra xem sản phẩm này + size này đã có trong giỏ chưa
        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $product->product_id)
                            ->where('variant_id', $variant->id)
                            ->first();
    
        if ($cartItem) {
            // Có rồi thì cộng dồn số lượng
            $cartItem->quantity += $qty;
            $cartItem->save();
        } else {
            // Chưa có thì tạo mới
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->product_id, // Lưu ý tên cột ID
                'variant_id' => $variant->id,
                'size'       => $size,
                'quantity'   => $qty,
                'price'      => $product->product_price, // Lưu ý tên cột giá
                'img'        => $product->product_img,   // Lưu ý tên cột ảnh
            ]);
        }
    
        return redirect()->route('cart.index')->with('success', 'Đã thêm vào giỏ hàng!');
    }

    // Xóa khỏi giỏ
    public function removeFromCart($id)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if ($cart) {
            // Lưu ý: $id ở đây là product_id hay cart_item_id? 
            // Theo logic code cũ của bạn là product_id, nhưng xóa chính xác nên dùng cart_item_id hoặc variant_id
            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $id)->first();
            if ($cartItem) {
                $cartItem->delete();
            }
        }

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm.');
    }

    // Cập nhật số lượng
    public function updateQuantity(Request $request, $id)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if ($cart) {
            $cartItem = CartItem::where('cart_id', $cart->id)->where('product_id', $id)->first();
            if ($cartItem) {
                $cartItem->quantity = $request->input('quantity', 1);
                $cartItem->save();

                return redirect()->route('cart.index')->with('success', 'Đã cập nhật số lượng!');
            }
        }

        return redirect()->route('cart.index')->with('error', 'Không tìm thấy sản phẩm!');
    }

    // Thanh toán (Checkout)
    public function checkout(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
    
        if (!$cart || $cart->cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        // 1. Tạo đơn hàng (Order)
        $order = Order::create([
            'user_id'     => Auth::id(),
            'status'      => 'Đang Xác Thực',
            'total_price' => $cart->cartItems->sum(function ($item) {
                return $item->price * $item->quantity;
            }),
        ]);

        // 2. Chuyển CartItem sang OrderItem
        foreach ($cart->cartItems as $cartItem) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cartItem->product_id,
                'variant_id' => $cartItem->variant_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $cartItem->price,
            ]);
            // Xóa item trong giỏ sau khi chuyển sang đơn hàng
            $cartItem->delete();
        }

        // Xóa luôn giỏ hàng (hoặc chỉ xóa items tùy logic của bạn)
        // $cart->delete(); // Thường chỉ cần xóa items, giữ lại cart ID cũng được, hoặc xóa luôn.
    
        // 3. Chuyển hướng đến trang thành công
        // Lưu ý: Bạn cần tạo route 'orders.success' trong web.php
        return redirect()->route('orders.success', $order->id)->with('success', 'Đặt hàng thành công!');
    }

    // Hàm tiện ích lấy số lượng (nếu cần gọi Ajax)
    public function getCartItemCount()
    {
        $userId = Auth::id();
        $cart = Cart::where('user_id', $userId)->first();
        return $cart ? $cart->cartItems->sum('quantity') : 0;
    }
}