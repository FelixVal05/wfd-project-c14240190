<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerStock extends Model
{
    protected $fillable = ['seller_id', 'product_id', 'stock', 'selling_price'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}
