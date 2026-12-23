<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'user_id',
        'purchase_number',
        'purchase_date',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'notes',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'received_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function hasPayments(): bool
    {
        if (class_exists(Payment::class)) {
            return $this->payments()->exists();
        }

        return DB::table('payments')
            ->where('purchase_id', $this->id)
            ->exists();
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'ordered'], true)
            && $this->received_at === null
            && !$this->hasPayments();
    }

    public function isReceivable(): bool
    {
        return $this->status === 'ordered'
            && $this->received_at === null;
    }
}
