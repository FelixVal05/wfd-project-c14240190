<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = ['logo_brand', 'name_brand', 'year_production', 'origin_country', 'description_brand', 'website_brand'];

    public function editions(): HasMany
    {
        return $this->hasMany(related: Edition::class, foreignKey: 'brand_id', localKey: 'id');
    }
}
