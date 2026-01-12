<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DeviceDetection;
use App\Models\Loan;
use App\Models\PaymentSchedule;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    use DeviceDetection;
    
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Payment dashboard - all active loans with schedules
     */
    public function index(Request $request)
    {
        $query = Loan::with(['customer', 'paymentSchedules'])
            ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_RELEASED]);

        // Filter by status
        if ($request->filled('status')) {
            $query->whereHas('paymentSchedules', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('loan_number', 'like', "%{$request->search}%")
                  ->orWhereHas('customer', function ($cq) use ($request) {
                      $cq->search($request->search);
                  });
            });
        }

        $loans = $query->paginate(20);

        // Stats (using dynamic overdue detection)
        $stats = [
            'total_active' => Loan::whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_RELEASED])->count(),
            'late_payments' => PaymentSchedule::late()->count(),
            'missed_payments' => PaymentSchedule::missed()->count(),
            'collected_today' => PaymentSchedule::where('paid_date', today())->sum('paid_amount'),
        ];

        return view($this->viewPath('admin.payments', 'index'), compact('loans', 'stats'));
    }

    /**
     * Show payment schedule for a specific loan
     */
    public function show(Loan $loan)
    {
        $loan->load(['customer', 'paymentSchedules']);

        $summary = [
            'total_due' => $loan->paymentSchedules()->sum('amount_due'),
            'total_paid' => $loan->totalPaid(),
            'outstanding' => $loan->totalOutstanding(),
            'next_payment' => $loan->nextPaymentDue(),
        ];

        return view($this->viewPath('admin.payments', 'show'), compact('loan', 'summary'));
    }

    /**
     * Record a payment
     */
    public function recordPayment(Request $request, PaymentSchedule $schedule)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . ($schedule->amount_due - $schedule->paid_amount),
            'payment_method' => 'required|in:cash,bank_transfer,check',
        ]);

        $this->paymentService->recordPayment(
            $schedule,
            $validated['amount'],
            $validated['payment_method']
        );

        return redirect()->back()->with('success', __('messages.payment_recorded_successfully'));
    }

    /**
     * Late payments list
     */
    public function latePayments(Request $request)
    {
        $query = PaymentSchedule::with(['loan.customer'])
            ->overdue()
            ->orderBy('due_date');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $latePayments = $query->paginate(50);

        // Stats (using dynamic overdue detection)
        $stats = [
            'total_late' => PaymentSchedule::late()->count(),
            'total_missed' => PaymentSchedule::missed()->count(),
            'total_overdue_amount' => PaymentSchedule::overdue()->sum('amount_due'),
        ];

        return view($this->viewPath('admin.payments', 'late'), compact('latePayments', 'stats'));
    }
}
