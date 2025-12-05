<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\PaymentSchedule;
use Carbon\Carbon;

class PaymentScheduleService
{
    /**
     * Generate payment schedule for a loan
     */
    public function generateSchedule(Loan $loan): void
    {
        // Clear existing schedules
        $loan->paymentSchedules()->delete();

        $amount = $loan->approved_amount ?? $loan->requested_amount;
        $annualRate = $loan->interest_rate / 100;
        $frequency = $loan->payment_frequency;
        $termMonths = $loan->term_months;

        // Calculate number of payments
        $numPayments = match($frequency) {
            'weekly' => $termMonths * 4,
            'biweekly' => $termMonths * 2,
            'monthly' => $termMonths,
        };

        // Calculate period interest rate
        $periodRate = match($frequency) {
            'weekly' => $annualRate / 52,
            'biweekly' => $annualRate / 26,
            'monthly' => $annualRate / 12,
        };

        // Calculate payment amount using amortization formula
        if ($periodRate > 0) {
            $paymentAmount = $amount * ($periodRate * pow(1 + $periodRate, $numPayments)) / 
                             (pow(1 + $periodRate, $numPayments) - 1);
        } else {
            $paymentAmount = $amount / $numPayments;
        }

        $balance = $amount;
        $startDate = $loan->released_at ? Carbon::parse($loan->released_at) : now();

        // Generate each payment
        for ($i = 1; $i <= $numPayments; $i++) {
            // Calculate due date
            $dueDate = match($frequency) {
                'weekly' => $startDate->copy()->addWeeks($i),
                'biweekly' => $startDate->copy()->addWeeks($i * 2),
                'monthly' => $startDate->copy()->addMonths($i),
            };

            // Calculate interest and principal
            $interestAmount = $balance * $periodRate;
            $principalAmount = $paymentAmount - $interestAmount;

            // Last payment adjustment
            if ($i == $numPayments) {
                $principalAmount = $balance;
                $paymentAmount = $principalAmount + $interestAmount;
            }

            PaymentSchedule::create([
                'loan_id' => $loan->id,
                'payment_number' => $i,
                'due_date' => $dueDate,
                'amount_due' => round($paymentAmount, 2),
                'principal_amount' => round($principalAmount, 2),
                'interest_amount' => round($interestAmount, 2),
                'status' => PaymentSchedule::STATUS_PENDING,
            ]);

            $balance -= $principalAmount;
        }
    }
}
