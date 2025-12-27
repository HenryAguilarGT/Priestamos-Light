<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DeviceDetection;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanCondition;
use App\Services\PaymentScheduleService;
use Illuminate\Http\Request;

class LoansController extends Controller
{
    use DeviceDetection;
    
    protected $paymentScheduleService;

    public function __construct(PaymentScheduleService $paymentScheduleService)
    {
        $this->paymentScheduleService = $paymentScheduleService;
    }

    public function index(Request $request)
    {
        $query = Loan::with(['customer', 'creator'])->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->search($request->search);
            })->orWhere('loan_number', 'like', "%{$request->search}%");
        }

        $loans = $query->paginate(20);

        // Stats
        $stats = [
            'total' => Loan::count(),
            'pending' => Loan::pending()->count(),
            'pre_authorized' => Loan::preAuthorized()->count(),
            'active' => Loan::active()->count(),
        ];

        return view($this->viewPath('admin.loans', 'index'), compact('loans', 'stats'));
    }

    public function create()
    {
        if (!auth()->user()->canCreateLoans()) {
            abort(403, 'You do not have permission to create loans.');
        }

        $customers = Customer::active()->orderBy('first_name')->get();

        return view('admin.loans.create', compact('customers'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->canCreateLoans()) {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'requested_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'term_months' => 'required|integer|min:1|max:6',
            'payment_frequency' => 'required|in:weekly,biweekly,monthly',
            'notes' => 'nullable|string',
        ]);

        $loan = Loan::create(array_merge($validated, [
            'status' => Loan::STATUS_PENDING,
            'created_by' => auth()->id(),
        ]));

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', __('messages.loan_created_successfully'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['customer', 'creator', 'approver', 'releaser', 'conditions.creator', 'paymentSchedules']);

        return view($this->viewPath('admin.loans', 'show'), compact('loan'));
    }

    public function edit(Loan $loan)
    {
        if (!auth()->user()->canCreateLoans()) {
            abort(403);
        }

        // Can only edit pending loans
        if (!$loan->isPending()) {
            return redirect()->route('admin.loans.show', $loan)
                ->with('error', 'No se puede editar préstamo después de decisión de aprobación.');
        }

        $customers = Customer::active()->orderBy('first_name')->get();

        return view('admin.loans.edit', compact('loan', 'customers'));
    }

    public function update(Request $request, Loan $loan)
    {
        if (!auth()->user()->canCreateLoans() || !$loan->isPending()) {
            abort(403);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'requested_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'term_months' => 'required|integer|min:1|max:6',
            'payment_frequency' => 'required|in:weekly,biweekly,monthly',
            'notes' => 'nullable|string',
        ]);

        $loan->update($validated);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', __('messages.loan_updated_successfully'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if (!auth()->user()->canApproveLoans() || !$loan->canBeApproved()) {
            abort(403);
        }

        $loan->update([
            'status' => Loan::STATUS_PRE_AUTHORIZED,
            'approved_amount' => $loan->requested_amount,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', __('messages.loan_approved_successfully'));
    }

    public function reject(Request $request, Loan $loan)
    {
        if (!auth()->user()->canApproveLoans() || !$loan->canBeApproved()) {
            abort(403);
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $loan->update([
            'status' => Loan::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', __('messages.loan_rejected'));
    }

    public function condition(Request $request, Loan $loan)
    {
        if (!auth()->user()->canApproveLoans() || !$loan->canBeApproved()) {
            abort(403);
        }

        $validated = $request->validate([
            'conditioned_amount' => 'required|numeric|min:1|lt:' . $loan->requested_amount,
            'reason' => 'required|string',
            'requirements' => 'nullable|string',
        ]);

        // Update loan
        $loan->update([
            'status' => Loan::STATUS_PRE_AUTHORIZED,
            'approved_amount' => $validated['conditioned_amount'],
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Create condition record
        LoanCondition::create([
            'loan_id' => $loan->id,
            'conditioned_amount' => $validated['conditioned_amount'],
            'reason' => $validated['reason'],
            'requirements' => $validated['requirements'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Préstamo condicionado exitosamente!');
    }

    public function release(Request $request, Loan $loan)
    {
        if (!auth()->user()->canReleaseLoans() || !$loan->canBeReleased()) {
            abort(403);
        }

        $validated = $request->validate([
            'disbursement_method' => 'required|in:cash,bank_transfer',
            'disbursement_date' => 'required|date',
            'disbursement_amount' => 'required|numeric',
        ]);

        $loan->update(array_merge($validated, [
            'status' => Loan::STATUS_ACTIVE,
            'released_by' => auth()->id(),
            'released_at' => now(),
        ]));

        // Generate payment schedule
        $this->paymentScheduleService->generateSchedule($loan);

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Préstamo liberado exitosamente! Calendario de pagos generado.');
    }

    public function destroy(Loan $loan)
    {
        // Can only delete pending loans
        if (!$loan->isPending()) {
            return redirect()->route('admin.loans.index')
                ->with('error', 'No se puede eliminar préstamo después de decisión de aprobación.');
        }

        $loan->delete();

        return redirect()->route('admin.loans.index')
            ->with('success', 'Préstamo eliminado exitosamente!');
    }
}
