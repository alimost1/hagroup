<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    protected $fillable = ['quote_request_id', 'product_id', 'product_name', 'product_sku', 'quantity', 'unit_price'];
    protected $casts = ['unit_price' => 'decimal:2'];

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getLineTotalAttribute(): ?float
    {
        return $this->unit_price ? (float)($this->unit_price * $this->quantity) : null;
    }
}
