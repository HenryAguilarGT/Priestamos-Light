@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $loan->loan_number }}</h1>
        <p>Loan Details</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        @if($loan->isPending() && auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.edit', $loan) }}" class="btn btn-primary">Edit Loan</a>
        @endif
        
        @if($loan->canBeApproved() && auth()->user()->canApproveLoans())
            <button onclick="document.getElementById('approveForm').submit()" class="btn btn-success">Approve</button>
            <button onclick="showConditionModal()" class="btn" style="background: #f59e0b; color: white;">Condition</button>
            <button onclick="showRejectModal()" class="btn btn-danger">Reject</button>
        @endif
        
        @if($loan->canBeReleased() && auth()->user()->canReleaseLoans())
            <button onclick="showReleaseModal()" class="btn btn-success">Release Funds</button>
        @endif
    </div>
</div>

<!-- Status Banner -->
<div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Current Status</div>
            <div style="font-size: 1.5rem; font-weight: 700;">{{ $loan->status_name }}</div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Requested Amount</div>
            <div style="font-size: 1.5rem; font-weight: 700;">${{ number_format($loan->requested_amount, 2) }}</div>
            @if($loan->approved_amount)
                <div style="font-size: 0.875rem; opacity: 0.9; margin-top: 0.25rem;">Approved: ${{ number_format($loan->approved_amount, 2) }}</div>
            @endif
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Customer Info -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Customer Information</h2>
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Name</div>
            <a href="{{ route('admin.customers.show', $loan->customer) }}" style="font-weight: 600; color: #3b82f6; text-decoration: none;">
                {{ $loan->customer->full_name }}
            </a>
        </div>
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Phone</div>
            <div>{{ $loan->customer->phone }}</div>
        </div>
        @if($loan->customer->email)
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Email</div>
                <div>{{ $loan->customer->email }}</div>
            </div>
        @endif
    </div>

    <!-- Loan Details -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Loan Terms</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Interest Rate</div>
                <div style="font-weight: 600;">{{ $loan->interest_rate }}%</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Term</div>
                <div style="font-weight: 600;">{{ $loan->term_months }} Months</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Payment Frequency</div>
                <div style="font-weight: 600;">{{ ucfirst($loan->payment_frequency) }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Created By</div>
                <div>{{ $loan->creator->name }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Conditions (if any) -->
@if($loan->conditions->count() > 0)
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Loan Conditions</h2>
    @foreach($loan->conditions as $condition)
        <div style="padding: 1rem; background: #fef3c7; border-left: 4px solid #f59e0b; margin-bottom: 1rem;">
            <div style="font-weight: 600; margin-bottom: 0.5rem;">Conditioned Amount: ${{ number_format($condition->conditioned_amount, 2) }}</div>
            <div style="margin-bottom: 0.5rem;"><strong>Reason:</strong> {{ $condition->reason }}</div>
            @if($condition->requirements)
                <div><strong>Requirements:</strong> {{ $condition->requirements }}</div>
            @endif
            <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">By {{ $condition->creator->name }} on {{ $condition->created_at->format('M d, Y') }}</div>
        </div>
    @endforeach
</div>
@endif

<!-- Rejection Reason -->
@if($loan->isRejected())
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Rejection Reason</h2>
    <div style="padding: 1rem; background: #fee2e2; border-left: 4px solid #ef4444;">
        {{ $loan->rejection_reason }}
    </div>
</div>
@endif

<!-- Disbursement Info -->
@if($loan->isReleased())
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Disbursement Information</h2>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Method</div>
            <div style="font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $loan->disbursement_method)) }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Date</div>
            <div style="font-weight: 600;">{{ $loan->disbursement_date->format('M d, Y') }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Amount</div>
            <div style="font-weight: 600;">${{ number_format($loan->disbursement_amount, 2) }}</div>
        </div>
    </div>
</div>
@endif

<!-- Payment Schedule -->
@if($loan->paymentSchedules->count() > 0)
<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Payment Schedule</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Due Date</th>
                    <th>Amount Due</th>
                    <th>Principal</th>
                    <th>Interest</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loan->paymentSchedules as $payment)
                <tr>
                    <td>{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->format('M d, Y') }}</td>
                    <td>${{ number_format($payment->amount_due, 2) }}</td>
                    <td>${{ number_format($payment->principal_amount, 2) }}</td>
                    <td>${{ number_format($payment->interest_amount, 2) }}</td>
                    <td><span class="badge {{ $payment->status_badge_class }}">{{ ucfirst($payment->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Hidden Forms -->
<form id="approveForm" method="POST" action="{{ route('admin.loans.approve', $loan) }}" style="display: none;">
    @csrf
</form>

<!-- Modals would go here (simplified for now) -->
<div id="rejectModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">Reject Loan</h3>
        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Rejection Reason *</label>
                <textarea name="rejection_reason" class="form-input" rows="4" required></textarea>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-danger">Reject Loan</button>
                <button type="button" onclick="hideRejectModal()" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<div id="conditionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">Condition Loan</h3>
        <form method="POST" action="{{ route('admin.loans.condition', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Approved Amount ($) *</label>
                <input type="number" name="conditioned_amount" class="form-input" step="0.01" max="{{ $loan->requested_amount }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Reason for Reduction *</label>
                <textarea name="reason" class="form-input" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Additional Requirements</label>
                <textarea name="requirements" class="form-input" rows="2"></textarea>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn" style="background: #f59e0b; color: white;">Condition Loan</button>
                <button type="button" onclick="hideConditionModal()" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<div id="releaseModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">Release Loan</h3>
        <form method="POST" action="{{ route('admin.loans.release', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Disbursement Method *</label>
                <select name="disbursement_method" class="form-select" required>
                    <option value="">Select method</option>
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Disbursement Date *</label>
                <input type="date" name="disbursement_date" class="form-input" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Disbursement Amount ($) *</label>
                <input type="number" name="disbursement_amount" class="form-input" step="0.01" value="{{ $loan->approved_amount }}" required>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-success">Release Funds</button>
                <button type="button" onclick="hideReleaseModal()" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal() {
    document.getElementById('rejectModal').style.display = 'flex';
}
function hideRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
}
function showConditionModal() {
    document.getElementById('conditionModal').style.display = 'flex';
}
function hideConditionModal() {
    document.getElementById('conditionModal').style.display = 'none';
}
function showReleaseModal() {
    document.getElementById('releaseModal').style.display = 'flex';
}
function hideReleaseModal() {
    document.getElementById('releaseModal').style.display = 'none';
}
</script>
@endsection
