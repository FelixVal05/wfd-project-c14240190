<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerOrderItem extends Model
{
    protected $fillable = ['seller_order_id', 'seller_stock_id', 'quantity', 'price'];

    public function sellerStock()
    {
        return $this->belongsTo(SellerStock::class);
    }
}
