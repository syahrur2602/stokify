<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'purchase_price',
        'selling_price',
        'minimum_stock',
        'description',
        'image'
    ];

    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockTransactions():HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }
}
