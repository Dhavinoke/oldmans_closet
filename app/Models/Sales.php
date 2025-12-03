<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sales extends Model
{
    protected $fillable = [
        'product_id',
        'sale_price',
        'quantity',
        'buyer_name',
        'buyer_whatsapp',
        'sold_by',
        'sold_at',
    ];

    protected $casts = [
        'sold_at' => 'date',
        'sale_price' => 'integer',
        'quantity' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get total revenue for this sale.
     */
    public function getTotalAttribute(): int
    {
        return $this->sale_price * $this->quantity;
    }
}