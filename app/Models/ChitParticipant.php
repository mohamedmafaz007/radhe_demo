<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ChitParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'scheme_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'customer_city',
        'customer_state',
        'customer_pincode',
        'monthly_installment',
        'total_scheme_amount',
        'bonus_amount',
        'total_benefit',
        'total_paid',
        'installments_completed',
        'status',
        'joining_date',
        'start_date',
        'completion_date',
        'is_first_ten_offer',
        'first_ten_offer_delivered',
        'calendar_offer_delivered',
        'admin_notes',
    ];

    protected $casts = [
        'monthly_installment' => 'decimal:2',
        'total_scheme_amount' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'total_benefit' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'installments_completed' => 'integer',
        'joining_date' => 'date',
        'start_date' => 'date',
        'completion_date' => 'date',
        'is_first_ten_offer' => 'boolean',
        'first_ten_offer_delivered' => 'boolean',
        'calendar_offer_delivered' => 'boolean',
    ];

    public function scheme()
    {
        return $this->belongsTo(ChitScheme::class, 'scheme_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function installments()
    {
        return $this->hasMany(ChitInstallment::class, 'participant_id')->orderBy('installment_number');
    }

    public function payments()
    {
        return $this->hasMany(ChitPayment::class, 'participant_id')->orderBy('id', 'desc');
    }

    public function auditLogs()
    {
        return $this->hasMany(ChitAuditLog::class, 'participant_id')->orderBy('id', 'desc');
    }

    public function getPendingAmountAttribute()
    {
        return max(0, $this->total_scheme_amount - $this->total_paid);
    }

    public function getRemainingInstallmentsAttribute()
    {
        return max(0, 8 - $this->installments_completed);
    }

    public function getProgressPercentAttribute()
    {
        return round(($this->installments_completed / 8) * 100);
    }

    public function nextPendingInstallment()
    {
        return $this->installments()
            ->whereIn('status', ['pending', 'overdue', 'partially_paid'])
            ->orderBy('installment_number')
            ->first();
    }

    /**
     * Recalculate participant totals and installment statuses based on verified payments
     */
    public function recalculateProgress()
    {
        $verifiedPayments = $this->payments()->where('status', 'verified')->get();

        // Count how many full installments are covered
        $completedCount = 0;

        foreach ($this->installments()->get() as $inst) {
            $instPaid = (float)$verifiedPayments->where('installment_number', $inst->installment_number)->sum('amount');

            if ($inst->status === 'paid' || $instPaid >= (float)$inst->amount) {
                $inst->status = 'paid';
                $inst->amount_paid = max((float)$inst->amount, $instPaid);
                $inst->paid_at = $inst->paid_at ?: now();
                $completedCount++;
            } elseif ($instPaid > 0) {
                $inst->status = 'partially_paid';
                $inst->amount_paid = $instPaid;
            } else {
                $today = Carbon::today();
                $inst->status = $today->gt($inst->due_date) ? 'overdue' : 'pending';
                $inst->amount_paid = 0;
            }
            $inst->save();
        }

        $allInst = $this->installments()->get();
        $calcPaid = $allInst->where('status', 'paid')->sum('amount') 
            + $allInst->where('status', 'partially_paid')->sum('amount_paid');
        $this->total_paid = max($calcPaid, (float)$verifiedPayments->sum('amount'));

        $this->installments_completed = $completedCount;
        if ($completedCount >= 8) {
            $this->status = 'completed';
            $this->completion_date = $this->completion_date ?: now();
        } elseif ($this->status === 'completed' && $completedCount < 8) {
            $this->status = 'active';
            $this->completion_date = null;
        }

        $this->save();
    }
}

