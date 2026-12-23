<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'purchase_item_id',
        'batch_number',
        'manufacturing_date',
        'expiration_date',
        'quantity_received',
        'quantity_remaining',
        'unit_cost',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'manufacturing_date' => 'date',
            'expiration_date' => 'date',
            'quantity_received' => 'decimal:3',
            'quantity_remaining' => 'decimal:3',
            'unit_cost' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function purchaseItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class);
    }

    public function saleItemBatches(): HasMany
    {
        return $this->hasMany(SaleItemBatch::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isExpired(?CarbonInterface $asOf = null): bool
    {
        if ($this->expiration_date === null) {
            return false;
        }

        $today = ($asOf ?? today())->copy()->startOfDay();

        return $this->expiration_date->lt($today);
    }

    public function isEligibleForSale(?CarbonInterface $asOf = null): bool
    {
        return $this->status === 'available'
            && (float) $this->quantity_remaining > 0
            && !$this->isExpired($asOf);
    }
}
