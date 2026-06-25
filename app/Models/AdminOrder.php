<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminOrder extends Model
{
    protected $fillable = ['seller_id', 'total_price', 'status', 'payment_token', 'payment_verified'];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(AdminOrderItem::class);
    }

    public function confirmation()
    {
        return $this->hasOne(OrderConfirmation::class);
    }
}
