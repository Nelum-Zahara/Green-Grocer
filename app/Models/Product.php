<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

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

    /**
     * Determine whether the product has enough stock to fulfill at least one minimum order.
     */
    public function isInStock(): bool
    {
        return (float) $this->stock_quantity > 0 && (float) $this->stock_quantity >= (float) $this->min_quantity;
    }

    /**
     * Build selectable quantity options honoring min_quantity, step_quantity, and available stock.
     *
     * @return list<float>
     */
    public function quantityOptions(int $limit = 5): array
    {
        $min = max((float) $this->min_quantity, 0.1);
        $step = max((float) $this->step_quantity, 0.1);
        $stock = (float) $this->stock_quantity;

        if ($stock < $min) {
            return [];
        }

        $options = [];
        for ($i = 0; $i < $limit; $i++) {
            $qty = round($min + ($i * $step), 2);
            if ($qty > $stock) {
                break;
            }
            $options[] = $qty;
        }

        return $options;
    }

    /**
     * Format a quantity value cleanly without trailing zeroes.
     */
    public function formatQuantity(float $qty): string
    {
        $formatted = rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.');
        $unit = $qty == 1.0 ? $this->unit_type : ($this->unit_type . (in_array($this->unit_type, ['kg', 'g']) ? '' : 's'));

        return "{$formatted} {$unit}";
    }
}

