<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_LATE = 'late';
    const STATUS_MISSED = 'missed';

    protected $fillable = [
        'loan_id',
        'payment_number',
        'due_date',
        'amount_due',
        'principal_amount',
        'interest_amount',
        'paid_amount',
        'paid_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount_due' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isLate(): bool
    {
        return $this->status === self::STATUS_LATE;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PAID => 'badge-success',
            self::STATUS_PENDING => 'badge-warning',
            self::STATUS_LATE => 'badge-danger',
            self::STATUS_MISSED => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Calculate days overdue
     */
    public function daysOverdue(): int
    {
        if ($this->isPaid() || $this->due_date->isFuture()) {
            return 0;
        }
        
        return now()->diffInDays($this->due_date, false) * -1;
    }

    /**
     * Mark payment as late
     */
    public function markAsLate(): void
    {
        if ($this->status === self::STATUS_PENDING && $this->daysOverdue() > 0) {
            $this->update(['status' => self::STATUS_LATE]);
        }
    }

    /**
     * Mark payment as missed (very overdue)
     */
    public function markAsMissed(): void
    {
        if ($this->status !== self::STATUS_PAID && $this->daysOverdue() > 15) {
            $this->update(['status' => self::STATUS_MISSED]);
        }
    }

    /**
     * Scope: Get all overdue payments (past due date and not paid)
     */
    public function scopeOverdue($query)
    {
        return $query->whereNotIn('status', [self::STATUS_PAID])
            ->where('due_date', '<', now());
    }

    /**
     * Scope: Get late payments (1-15 days overdue)
     */
    public function scopeLate($query)
    {
        $fifteenDaysAgo = now()->subDays(15);
        return $query->overdue()
            ->where('due_date', '>=', $fifteenDaysAgo);
    }

    /**
     * Scope: Get missed payments (>15 days overdue)
     */
    public function scopeMissed($query)
    {
        $fifteenDaysAgo = now()->subDays(15);
        return $query->overdue()
            ->where('due_date', '<', $fifteenDaysAgo);
    }


    /**
     * Record a payment
     */
    public function recordPayment(float $amount): void
    {
        $this->paid_amount += $amount;
        
        if ($this->paid_amount >= $this->amount_due) {
            $this->status = self::STATUS_PAID;
            $this->paid_date = now();
        }
        
        $this->save();
    }
}
