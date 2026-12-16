<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ChitInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'installment_number',
        'due_date',
        'amount',
        'amount_paid',
        'status',
        'paid_at',
        'reminder_sent_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'paid_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'installment_number' => 'integer',
    ];

    public function participant()
    {
        return $this->belongsTo(ChitParticipant::class, 'participant_id');
    }

    public function payments()
    {
        return $this->hasMany(ChitPayment::class, 'installment_id');
    }

    public function getUnlockDateAttribute()
    {
        // Month 1 is always unlocked immediately upon joining
        if ($this->installment_number === 1) {
            if ($this->participant && $this->participant->joining_date) {
                return Carbon::parse($this->participant->joining_date)->startOfDay();
            }
            return $this->created_at ? $this->created_at->copy()->startOfDay() : Carbon::today()->startOfDay();
        }

        // Subsequent installments unlock on their scheduled due date (10th of each month)
        if ($this->due_date) {
            return Carbon::parse($this->due_date)->startOfDay();
        }

        return Carbon::today()->startOfDay();
    }

    public function isUnlocked()
    {
        // Month 1 is always unlocked
        if ($this->installment_number === 1) {
            return true;
        }

        // Already paid installments are always accessible
        if ($this->status === 'paid' || (float)$this->amount_paid >= (float)$this->amount) {
            return true;
        }

        // Unlocks once its scheduled month/date has arrived.
        // Even if prior months are unpaid, when this month's date arrives, it unlocks along with prior months.
        $unlockDate = $this->unlock_date;
        if ($unlockDate && Carbon::today()->startOfDay()->gte($unlockDate)) {
            return true;
        }

        return false;
    }

    public function getDaysOverdueAttribute()
    {
        if ($this->status === 'paid') {
            return 0;
        }

        $today = Carbon::today();
        if ($today->gt($this->due_date)) {
            return $today->diffInDays($this->due_date);
        }

        return 0;
    }
}

