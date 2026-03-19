<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'patient_id', 'consultation_id', 'amount', 'payment_status', 'payment_method'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->orderBy('payment_date');
    }

    /**
     * Total amount paid across all installments.
     */
    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments->sum('amount');
    }

    /**
     * Remaining balance.
     */
    public function getRemainingAttribute(): float
    {
        return max(0, (float) $this->amount - $this->paid_amount);
    }

    /**
     * Payment progress percentage (0-100).
     */
    public function getProgressAttribute(): int
    {
        if ($this->amount <= 0) return 100;
        return min(100, (int) round(($this->paid_amount / $this->amount) * 100));
    }

    /**
     * Recalculate and persist payment_status based on payments sum.
     */
    public function recalculateStatus(): void
    {
        $paid = $this->paid_amount;
        $total = (float) $this->amount;

        if ($paid <= 0) {
            $status = 'unpaid';
        } elseif ($paid >= $total) {
            $status = 'paid';
        } else {
            $status = 'partial';
        }

        $this->update(['payment_status' => $status]);
    }
}
