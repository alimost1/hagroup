<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class QuoteRequest extends Model
{
    protected $fillable = [
        'company', 'name', 'email', 'phone', 'ice',
        'message', 'status', 'total_estimate', 'reference',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->reference ??= 'DV-' . strtoupper(Str::random(8));
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'En attente',
            'processed' => 'En cours',
            'completed' => 'Complété',
            'rejected'  => 'Rejeté',
            default     => 'Inconnu',
        };
    }
}
