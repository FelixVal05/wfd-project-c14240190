<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = ['name_product','rarity_product','price_product','production_date','stock','edition_id'];
    
    public function edition(): BelongsTo{
        return $this->belongsTo(Edition::class);
    }

    public function images(): HasMany{
        return $this->hasMany(related:Image::class, foreignKey:'product_id', localKey:'id');
    }
}
