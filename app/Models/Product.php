<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'sale_price',
        'unit_type',
        'step_quantity',
        'min_quantity',
        'stock_quantity',
        'is_organic',
        'organic_certification',
        'farm_origin',
        'harvest_date',
        'image_url',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'step_quantity' => 'decimal:2',
        'min_quantity' => 'decimal:2',
        'stock_quantity' => 'decimal:2',
        'is_organic' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'harvest_date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->sale_price !== null && $this->sale_price > 0 ? (float) $this->sale_price : (float) $this->price;
    }
}

