<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerOrder extends Model
{
    protected $fillable = ['user_id', 'seller_id', 'total_price', 'status', 'payment_token', 'payment_verified'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(SellerOrderItem::class);
    }

    public function confirmation()
    {
        return $this->hasOne(SellerOrderConfirmation::class);
    }
}
