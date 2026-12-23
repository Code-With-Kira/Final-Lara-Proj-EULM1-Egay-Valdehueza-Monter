<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'unit_id',
        'sku',
        'name',
        'description',
        'selling_price',
        'reorder_level',
        'requires_expiration',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'reorder_level' => 'decimal:3',
            'requires_expiration' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function productBatches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Derive eligible available stock strictly from product batches.
     * Excludes non-available, depleted, and expired batches.
     */
    public function eligibleAvailableStock(?CarbonInterface $asOf = null): float
    {
        $today = ($asOf ?? today())->copy()->startOfDay();

        if (!class_exists(ProductBatch::class)) {
            return (float) DB::table('product_batches')
                ->where('product_id', $this->id)
                ->where('status', 'available')
                ->where('quantity_remaining', '>', 0)
                ->where(function ($query) use ($today) {
                    $query->whereNull('expiration_date')
                        ->orWhereDate('expiration_date', '>=', $today->toDateString());
                })
                ->sum('quantity_remaining');
        }

        if ($this->relationLoaded('productBatches')) {
            return (float) $this->productBatches
                ->filter(function (ProductBatch $batch) use ($today) {
                    return $batch->status === 'available'
                        && (float) $batch->quantity_remaining > 0
                        && (
                            $batch->expiration_date === null
                            || $batch->expiration_date->gte($today)
                        );
                })
                ->sum('quantity_remaining');
        }

        return (float) $this->productBatches()
            ->where('status', 'available')
            ->where('quantity_remaining', '>', 0)
            ->where(function ($query) use ($today) {
                $query->whereNull('expiration_date')
                    ->orWhereDate('expiration_date', '>=', $today->toDateString());
            })
            ->sum('quantity_remaining');
    }
}
