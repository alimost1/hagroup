<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerApplication extends Model
{
    protected $fillable = [
        'company', 'contact_name', 'email', 'phone',
        'sector', 'message', 'status', 'reviewed_at', 'admin_notes',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'En attente',
            'reviewed' => 'En révision',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default    => 'Inconnu',
        };
    }
}
