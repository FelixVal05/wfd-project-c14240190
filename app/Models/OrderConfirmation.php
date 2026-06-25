<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderConfirmation extends Model
{
    protected $fillable = ['admin_order_id', 'photo', 'review'];

    public function order()
    {
        return $this->belongsTo(AdminOrder::class, 'admin_order_id');
    }
}
