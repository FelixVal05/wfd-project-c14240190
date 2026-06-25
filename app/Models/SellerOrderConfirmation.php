<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerOrderConfirmation extends Model
{
    protected $fillable = ['seller_order_id', 'photo', 'review', 'rating'];

    public function order()
    {
        return $this->belongsTo(SellerOrder::class, 'seller_order_id');
    }
}
