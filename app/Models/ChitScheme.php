<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChitScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_code',
        'name',
        'monthly_amount',
        'total_months',
        'total_amount',
        'bonus_amount',
        'total_benefit',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'monthly_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'total_benefit' => 'decimal:2',
        'is_active' => 'boolean',
        'total_months' => 'integer',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function participants()
    {
        return $this->hasMany(ChitParticipant::class, 'scheme_id');
    }

    public function activeParticipants()
    {
        return $this->hasMany(ChitParticipant::class, 'scheme_id')->where('status', 'active');
    }
}
