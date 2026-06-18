<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Edition extends Model
{
    protected $fillable = ['name_edition','size','description_edition','brand_id'];

    public function brand(): BelongsTo{
        return $this->belongsTo(Brand::class);
    }

    public function products(): HasMany{
        return $this->hasMany(related:Product::class, foreignKey:'edition_id', localKey:'id');
    }
}
