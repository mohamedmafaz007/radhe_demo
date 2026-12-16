<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChitAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'admin_id',
        'action',
        'old_values',
        'new_values',
        'notes',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function participant()
    {
        return $this->belongsTo(ChitParticipant::class, 'participant_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}

