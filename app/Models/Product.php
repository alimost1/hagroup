<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'sku', 'reference', 'price', 'promo_price',
        'stock_status', 'category_id', 'brand_id', 'description', 'content',
        'specs', 'is_featured', 'is_promo', 'is_active', 'image', 'sort_order', 'views'
    ];

    protected $casts = [
        'specs' => 'array',
        'is_featured' => 'boolean',
        'is_promo' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'promo_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->slug ??= Str::slug($model->name));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) return asset('storage/' . $this->image);
        $primary = $this->images()->where('is_primary', true)->first();
        return $primary ? asset('storage/' . $primary->path) : asset('images/products/placeholder.jpg');
    }

    public function getCurrentPriceAttribute(): ?float
    {
        return $this->is_promo && $this->promo_price ? (float) $this->promo_price : (float) $this->price;
    }

    public function getStockLabelAttribute(): string
    {
        return match($this->stock_status) {
            'in_stock'    => 'En Stock',
            'on_demand'   => 'Sur Commande',
            'out_of_stock'=> 'Rupture de Stock',
            default       => 'Inconnu',
        };
    }

    public function getStockColorAttribute(): string
    {
        return match($this->stock_status) {
            'in_stock'    => 'green',
            'on_demand'   => 'amber',
            'out_of_stock'=> 'red',
            default       => 'gray',
        };
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopePromo($query)
    {
        return $query->where('is_promo', true)->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
