<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\PaymentSchedule;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Record a payment against a scheduled payment
     */
    public function recordPayment(PaymentSchedule $schedule, float $amount, string $method = 'cash'): void
    {
        DB::transaction(function () use ($schedule, $amount) {
            // Update payment schedule
            $schedule->paid_amount += $amount;
            
            // If fully paid
            if ($schedule->paid_amount >= $schedule->amount_due) {
                $schedule->status = PaymentSchedule::STATUS_PAID;
                $schedule->paid_date = now();
            }
            
            $schedule->save();
            
            // Check if all payments for the loan are complete
            $this->checkLoanCompletion($schedule->loan);
        });
    }

    /**
     * Check if loan is fully paid and update status
     */
    protected function checkLoanCompletion(Loan $loan): void
    {
        $allPaid = $loan->paymentSchedules()
            ->where('status', '!=', PaymentSchedule::STATUS_PAID)
            ->count() === 0;

        if ($allPaid) {
            $loan->update(['status' => Loan::STATUS_PAID_OFF]);
        }
    }

    /**
     * Get total amount paid for a loan
     */
    public function getTotalPaid(Loan $loan): float
    {
        return $loan->paymentSchedules()->sum('paid_amount');
    }

    /**
     * Get outstanding balance for a loan
     */
    public function getOutstandingBalance(Loan $loan): float
    {
        $totalDue = $loan->paymentSchedules()->sum('amount_due');
        $totalPaid = $this->getTotalPaid($loan);
        
        return max(0, $totalDue - $totalPaid);
    }
}
