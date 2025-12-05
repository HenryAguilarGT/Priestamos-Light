<?php

namespace App\Console\Commands;

use App\Models\PaymentSchedule;
use Illuminate\Console\Command;

class MarkLatePayments extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'payments:mark-late';

    /**
     * The console command description.
     */
    protected $description = 'Mark overdue payments as late or missed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue payments...');

        // Get all pending and late payments that are past due
        $overduePayments = PaymentSchedule::whereIn('status', [
                PaymentSchedule::STATUS_PENDING,
                PaymentSchedule::STATUS_LATE
            ])
            ->where('due_date', '<', now())
            ->get();

        $markedLate = 0;
        $markedMissed = 0;

        foreach ($overduePayments as $payment) {
            $daysOverdue = $payment->daysOverdue();

            // Mark as missed if > 15 days overdue
            if ($daysOverdue > 15 && $payment->status !== PaymentSchedule::STATUS_MISSED) {
                $payment->markAsMissed();
                $markedMissed++;
                $this->warn("Payment #{$payment->id} marked as MISSED ({$daysOverdue} days overdue)");
            }
            // Mark as late if > 0 days overdue
            elseif ($daysOverdue > 0 && $payment->status === PaymentSchedule::STATUS_PENDING) {
                $payment->markAsLate();
                $markedLate++;
                $this->warn("Payment #{$payment->id} marked as LATE ({$daysOverdue} days overdue)");
            }
        }

        $this->info("✓ Marked {$markedLate} payments as late");
        $this->info("✓ Marked {$markedMissed} payments as missed");
        $this->info('Done!');

        return 0;
    }
}
