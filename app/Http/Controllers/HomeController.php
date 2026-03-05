<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class HomeController extends Controller
{
    public function index()
    {
        // Danh sách ID sản phẩm nổi bật
        $featured_ids = [1, 2, 3, 4];

        // Lấy 4 sản phẩm nổi bật
        $products = ProductModel::whereIn('product_id', $featured_ids)->get();

        return view('home', ['products' => $products]);
    }

    // Trang danh sách sản phẩm
    public function sanpham(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $price_min = $request->input('price_min');
        $price_max = $request->input('price_max');

        $query = ProductModel::query();

        // Lọc theo tên sản phẩm
        if ($search) {
            $query->where('product_name', 'like', "%{$search}%");
        }

        // Lọc theo category
        if ($category) {
            $query->where('product_category', $category);
        }

        // Lọc theo giá
        if ($price_min) {
            $query->where('product_price', '>=', $price_min);
        }
        if ($price_max) {
            $query->where('product_price', '<=', $price_max);
        }

        $products = $query->get();
        $categories = CategoryModel::all();

        return view('sanpham', ['products' => $products, 'categories' => $categories]);
    }

    // ⭐⭐ Trang chi tiết sản phẩm ⭐⭐
    public function productDetail($id)
    {
        // Lấy sản phẩm theo id
        $product = ProductModel::where('product_id', $id)->first();

        // Nếu không có sản phẩm → trả về trang 404
        if (!$product) {
            abort(404);
        }

        return view('product-detail', ['product' => $product]);
    }

    // Trang giới thiệu
    public function gioithieu()
    {
        return view('gioithieu');
    }

    // Trang liên hệ
    public function lienhe()
    {
        return view('lienhe');
    }
}
