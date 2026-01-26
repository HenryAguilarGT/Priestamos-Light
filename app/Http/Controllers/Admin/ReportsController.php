<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DeviceDetection;
use App\Models\Loan;
use App\Models\PaymentSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    use DeviceDetection;
    /**
     * Reports dashboard
     */
    public function index()
    {
        $stats = [
            'total_disbursed' => Loan::whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_PAID_OFF])
                ->sum('disbursement_amount'),
            'total_collected' => PaymentSchedule::sum('paid_amount'),
            'active_loans' => Loan::where('status', Loan::STATUS_ACTIVE)->count(),
            'defaulted_loans' => Loan::where('status', Loan::STATUS_DEFAULTED)->count(),
            'late_payments' => PaymentSchedule::overdue()->count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }

    /**
     * Missed/Late payments report (PRIMARY REPORT)
     */
    public function missedPayments(Request $request)
    {
        $query = PaymentSchedule::with(['loan.customer'])
            ->overdue()
            ->orderBy('due_date');

        // Date range filter
        if ($request->filled('from_date')) {
            $query->where('due_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->where('due_date', '<=', $request->to_date);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(50);

        // Summary stats (using dynamic overdue detection)
        $summary = [
            'total_count' => $payments->total(),
            'total_amount' => PaymentSchedule::overdue()->sum('amount_due'),
            'total_unpaid' => PaymentSchedule::overdue()->get()->sum(function ($p) {
                return $p->amount_due - $p->paid_amount;
            }),
        ];

        return view($this->viewPath('admin.reports', 'missed-payments'), compact('payments', 'summary'));
    }

    /**
     * Loan performance report
     */
    public function loanPerformance(Request $request)
    {
        $stats = [
            'total_loans' => Loan::count(),
            'active_loans' => Loan::where('status', Loan::STATUS_ACTIVE)->count(),
            'paid_off' => Loan::where('status', Loan::STATUS_PAID_OFF)->count(),
            'defaulted' => Loan::where('status', Loan::STATUS_DEFAULTED)->count(),
            'rejected' => Loan::where('status', Loan::STATUS_REJECTED)->count(),
            'total_disbursed' => Loan::whereNotNull('disbursement_amount')->sum('disbursement_amount'),
            'total_collected' => PaymentSchedule::sum('paid_amount'),
            'outstanding_balance' => DB::table('payment_schedules')
                ->selectRaw('SUM(amount_due - paid_amount) as total')
                ->whereIn('status', [PaymentSchedule::STATUS_PENDING, PaymentSchedule::STATUS_LATE, PaymentSchedule::STATUS_MISSED])
                ->value('total') ?? 0,
        ];

        // Loans by status
        $loansByStatus = Loan::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.reports.loan-performance', compact('stats', 'loansByStatus'));
    }

    /**
     * Revenue report
     */
    public function revenue(Request $request)
    {
        $fromDate = $request->filled('from_date') ? \Carbon\Carbon::parse($request->from_date) : now()->startOfMonth();
        $toDate = $request->filled('to_date') ? \Carbon\Carbon::parse($request->to_date) : now()->endOfMonth();

        $stats = [
            'total_interest' => PaymentSchedule::whereBetween('paid_date', [$fromDate, $toDate])
                ->sum('interest_amount'),
            'total_principal' => PaymentSchedule::whereBetween('paid_date', [$fromDate, $toDate])
                ->sum('principal_amount'),
            'total_collected' => PaymentSchedule::whereBetween('paid_date', [$fromDate, $toDate])
                ->sum('paid_amount'),
            'payments_count' => PaymentSchedule::whereBetween('paid_date', [$fromDate, $toDate])
                ->where('status', PaymentSchedule::STATUS_PAID)
                ->count(),
        ];

        // Daily collections (for chart)
        $dailyCollections = PaymentSchedule::select(
                DB::raw('DATE(paid_date) as date'),
                DB::raw('SUM(paid_amount) as total')
            )
            ->whereBetween('paid_date', [$fromDate, $toDate])
            ->whereNotNull('paid_date')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view($this->viewPath('admin.reports', 'revenue'), compact('stats', 'dailyCollections', 'fromDate', 'toDate'));
    }
}
