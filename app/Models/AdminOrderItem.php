<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminOrderItem extends Model
{
    protected $fillable = ['admin_order_id', 'product_id', 'quantity', 'price'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
