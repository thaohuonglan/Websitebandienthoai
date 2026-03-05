<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    protected $table = 'orders'; // đúng tên bảng
    protected $primaryKey = 'order_id'; // đúng khóa chính
    public $timestamps = false; // bảng không có created_at, updated_at

    protected $fillable = [
        'order_date',
        'order_customer',
        'order_status',
        'order_note'
    ];

    // Một đơn hàng có nhiều chi tiết
    public function orderDetails()
    {
        return $this->hasMany(OrderDetailModel::class, 'order_id', 'order_id');
    }

    // Hàm tính tổng tiền của đơn hàng
    public function total()
    {
        return $this->orderDetails->sum(function ($item) {
            return $item->order_product_price * $item->order_product_quantity;
        });
    }
}
