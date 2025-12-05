<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\PaymentSchedule;
use Carbon\Carbon;

class PaymentScheduleService
{
    /**
     * Generate payment schedule for a loan using SIMPLE FLAT-RATE INTEREST
     */
    public function generateSchedule(Loan $loan): void
    {
        // Clear existing schedules
        $loan->paymentSchedules()->delete();

        $principal = $loan->approved_amount ?? $loan->requested_amount;
        $monthlyRate = $loan->interest_rate / 100; // Convert percentage to decimal
        $frequency = $loan->payment_frequency;
        $termMonths = $loan->term_months;

        // Calculate TOTAL INTEREST (Simple Interest: Principal × Rate × Time)
        $totalInterest = $principal * $monthlyRate * $termMonths;
        
        // Total amount to pay
        $totalAmount = $principal + $totalInterest;

        // Calculate number of payments based on frequency
        $numPayments = match($frequency) {
            'weekly' => $termMonths * 4,      // 4 weeks per month
            'biweekly' => $termMonths * 2,    // 2 payments per month
            'monthly' => $termMonths,          // 1 payment per month
        };

        // Equal payment amount (flat rate)
        $paymentAmount = $totalAmount / $numPayments;
        
        // Interest per payment (equal distribution)
        $interestPerPayment = $totalInterest / $numPayments;
        
        // Principal per payment (equal distribution)
        $principalPerPayment = $principal / $numPayments;

        $startDate = $loan->released_at ? Carbon::parse($loan->released_at) : now();

        // Generate each payment
        for ($i = 1; $i <= $numPayments; $i++) {
            // Calculate due date
            $dueDate = match($frequency) {
                'weekly' => $startDate->copy()->addWeeks($i),
                'biweekly' => $startDate->copy()->addWeeks($i * 2),
                'monthly' => $startDate->copy()->addMonths($i),
            };

            PaymentSchedule::create([
                'loan_id' => $loan->id,
                'payment_number' => $i,
                'due_date' => $dueDate,
                'amount_due' => round($paymentAmount, 2),
                'principal_amount' => round($principalPerPayment, 2),
                'interest_amount' => round($interestPerPayment, 2),
                'status' => PaymentSchedule::STATUS_PENDING,
            ]);
        }
    }
}
