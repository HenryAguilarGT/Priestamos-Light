<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CONDITIONED = 'conditioned';
    const STATUS_PRE_AUTHORIZED = 'pre_authorized';
    const STATUS_RELEASED = 'released';
    const STATUS_ACTIVE = 'active';
    const STATUS_PAID_OFF = 'paid_off';
    const STATUS_DEFAULTED = 'defaulted';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'loan_number',
        'customer_id',
        'requested_amount',
        'approved_amount',
        'interest_rate',
        'term_months',
        'payment_frequency',
        'status',
        'disbursement_method',
        'disbursement_date',
        'disbursement_amount',
        'rejection_reason',
        'notes',
        'created_by',
        'approved_by',
        'released_by',
        'approved_at',
        'released_at',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'disbursement_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'disbursement_date' => 'date',
        'approved_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    /**
     * Boot model and generate loan number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            if (!$loan->loan_number) {
                $loan->loan_number = 'LN-' . date('Ymd') . '-' . str_pad(self::max('id') + 1, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationships
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function releaser()
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function conditions()
    {
        return $this->hasMany(LoanCondition::class);
    }

    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class)->orderBy('payment_number');
    }

    /**
     * Status check methods
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return in_array($this->status, [self::STATUS_APPROVED, self::STATUS_PRE_AUTHORIZED]);
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isConditioned(): bool
    {
        return $this->status === self::STATUS_CONDITIONED;
    }

    public function isPreAuthorized(): bool
    {
        return $this->status === self::STATUS_PRE_AUTHORIZED;
    }

    public function isReleased(): bool
    {
        return in_array($this->status, [self::STATUS_RELEASED, self::STATUS_ACTIVE]);
    }

    public function canBeApproved(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function canBeReleased(): bool
    {
        return $this->status === self::STATUS_PRE_AUTHORIZED;
    }

    /**
     * Get status display name
     */
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => __('messages.pending_review'),
            self::STATUS_APPROVED => __('messages.approved'),
            self::STATUS_REJECTED => __('messages.rejected'),
            self::STATUS_CONDITIONED => __('messages.conditioned'),
            self::STATUS_PRE_AUTHORIZED => __('messages.pre_authorized'),
            self::STATUS_RELEASED => __('messages.released'),
            self::STATUS_ACTIVE => __('messages.active'),
            self::STATUS_PAID_OFF => __('messages.paid_off'),
            self::STATUS_DEFAULTED => __('messages.defaulted'),
            self::STATUS_CANCELLED => __('messages.cancelled'),
            default => 'Unknown',
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'badge-warning',
            self::STATUS_APPROVED, self::STATUS_PRE_AUTHORIZED => 'badge-success',
            self::STATUS_REJECTED, self::STATUS_CANCELLED => 'badge-danger',
            self::STATUS_CONDITIONED => 'badge-primary',
            self::STATUS_RELEASED, self::STATUS_ACTIVE => 'badge-primary',
            self::STATUS_PAID_OFF => 'badge-success',
            self::STATUS_DEFAULTED => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopePreAuthorized($query)
    {
        return $query->where('status', self::STATUS_PRE_AUTHORIZED);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Check if loan has late payments
     */
    public function hasLatePayments(): bool
    {
        return $this->paymentSchedules()
            ->whereIn('status', [PaymentSchedule::STATUS_LATE, PaymentSchedule::STATUS_MISSED])
            ->exists();
    }

    /**
     * Get total amount paid
     */
    public function totalPaid(): float
    {
        return $this->paymentSchedules()->sum('paid_amount');
    }

    /**
     * Get total outstanding balance
     */
    public function totalOutstanding(): float
    {
        $totalDue = $this->paymentSchedules()->sum('amount_due');
        return max(0, $totalDue - $this->totalPaid());
    }

    /**
     * Get next payment due
     */
    public function nextPaymentDue()
    {
        return $this->paymentSchedules()
            ->where('status', '!=', PaymentSchedule::STATUS_PAID)
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->first();
    }

    /**
     * Get overdue payments count
     */
    public function overduePaymentsCount(): int
    {
        return $this->paymentSchedules()
            ->whereIn('status', [PaymentSchedule::STATUS_LATE, PaymentSchedule::STATUS_MISSED])
            ->count();
    }
}
