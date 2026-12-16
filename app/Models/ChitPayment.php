<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChitPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'installment_id',
        'installment_number',
        'amount',
        'payment_method',
        'upi_id',
        'transaction_id',
        'screenshot_path',
        'status',
        'notes',
        'verified_at',
        'verified_by',
        'is_manual',
    ];

    protected $appends = [
        'screenshot_url',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
        'is_manual' => 'boolean',
        'installment_number' => 'integer',
    ];

    public function getScreenshotUrlAttribute(): ?string
    {
        if (empty($this->screenshot_path)) {
            return null;
        }

        return route('chit-funds.payment.screenshot', $this->id);
    }

    public function participant()
    {
        return $this->belongsTo(ChitParticipant::class, 'participant_id');
    }

    public function installment()
    {
        return $this->belongsTo(ChitInstallment::class, 'installment_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

