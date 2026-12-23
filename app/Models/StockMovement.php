<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    public const INCOMING_TYPES = [
        'purchase_in',
        'adjustment_in',
        'opening_stock',
        'return_in',
    ];

    protected $fillable = [
        'product_id',
        'product_batch_id',
        'user_id',
        'purchase_item_id',
        'sale_item_batch_id',
        'movement_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'reason',
        'movement_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'previous_stock' => 'decimal:3',
            'new_stock' => 'decimal:3',
            'movement_date' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productBatch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class);
    }

    public function saleItemBatch(): BelongsTo
    {
        return $this->belongsTo(SaleItemBatch::class);
    }

    public function isIncoming(): bool
    {
        return in_array($this->movement_type, self::INCOMING_TYPES, true);
    }
}
