<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category_id','stock'];

    // Relacion de uno a muchos inversa con Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
