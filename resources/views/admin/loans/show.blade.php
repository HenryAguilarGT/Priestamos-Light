@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $loan->loan_number }}</h1>
        <p>{{ __('messages.loan_details') }}</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        @if($loan->isPending() && auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.edit', $loan) }}" class="btn btn-primary">{{ __('messages.edit_loan') }}</a>
        @endif
        
        @if($loan->canBeApproved() && auth()->user()->canApproveLoans())
            <button onclick="document.getElementById('approveForm').submit()" class="btn btn-success">{{ __('messages.approve') }}</button>
            <button onclick="showConditionModal()" class="btn" style="background: #f59e0b; color: white;">{{ __('messages.condition') }}</button>
            <button onclick="showRejectModal()" class="btn btn-danger">{{ __('messages.reject') }}</button>
        @endif
        
        @if($loan->canBeReleased() && auth()->user()->canReleaseLoans())
            <button onclick="showReleaseModal()" class="btn btn-success">{{ __('messages.release_funds') }}</button>
        @endif
    </div>
</div>

<!-- Status Banner -->
<div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.current_status') }}</div>
            <div style="font-size: 1.5rem; font-weight: 700;">{{ $loan->status_name }}</div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.requested_amount') }}</div>
            <div style="font-size: 1.5rem; font-weight: 700;">${{ number_format($loan->requested_amount, 2) }}</div>
            @if($loan->approved_amount)
                <div style="font-size: 0.875rem; opacity: 0.9; margin-top: 0.25rem;">{{ __('messages.approved_amount') }}: ${{ number_format($loan->approved_amount, 2) }}</div>
            @endif
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Customer Info -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.customer_info') }}</h2>
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.name') }}</div>
            <a href="{{ route('admin.customers.show', $loan->customer) }}" style="font-weight: 600; color: #3b82f6; text-decoration: none;">
                {{ $loan->customer->full_name }}
            </a>
        </div>
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.phone') }}</div>
            <div>{{ $loan->customer->phone }}</div>
        </div>
        @if($loan->customer->email)
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.email') }}</div>
                <div>{{ $loan->customer->email }}</div>
            </div>
        @endif
    </div>

    <!-- Loan Details -->
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.loan_terms') }}</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.interest_rate') }}</div>
                <div style="font-weight: 600;">{{ $loan->interest_rate }}%</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.term') }}</div>
                <div style="font-weight: 600;">{{ $loan->term_months }} {{ __('messages.months') }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.payment_frequency') }}</div>
                <div style="font-weight: 600;">{{ __('messages.' . $loan->payment_frequency) }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.created_by') }}</div>
                <div>{{ $loan->creator->name }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Conditions (if any) -->
@if($loan->conditions->count() > 0)
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.loan_conditions') }}</h2>
    @foreach($loan->conditions as $condition)
        <div style="padding: 1rem; background: #fef3c7; border-left: 4px solid #f59e0b; margin-bottom: 1rem;">
            <div style="font-weight: 600; margin-bottom: 0.5rem;">{{ __('messages.conditioned_amount') }}: ${{ number_format($condition->conditioned_amount, 2) }}</div>
            <div style="margin-bottom: 0.5rem;"><strong>{{ __('messages.reason') }}:</strong> {{ $condition->reason }}</div>
            @if($condition->requirements)
                <div><strong>{{ __('messages.requirements') }}:</strong> {{ $condition->requirements }}</div>
            @endif
            <div style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">Por {{ $condition->creator->name }} el {{ $condition->created_at->translatedFormat('d M Y') }}</div>
        </div>
    @endforeach
</div>
@endif

<!-- Rejection Reason -->
@if($loan->isRejected())
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.rejection_reason') }}</h2>
    <div style="padding: 1rem; background: #fee2e2; border-left: 4px solid #ef4444;">
        {{ $loan->rejection_reason }}
    </div>
</div>
@endif

<!-- Disbursement Info -->
@if($loan->isReleased())
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.disbursement_info') }}</h2>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.method') }}</div>
            <div style="font-weight: 600;">{{ __('messages.' . $loan->disbursement_method) }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.disbursement_date') }}</div>
            <div style="font-weight: 600;">{{ $loan->disbursement_date->translatedFormat('d M Y') }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.amount') }}</div>
            <div style="font-weight: 600;">${{ number_format($loan->disbursement_amount, 2) }}</div>
        </div>
    </div>
</div>
@endif

<!-- Payment Schedule -->
@if($loan->paymentSchedules->count() > 0)
<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.payment_schedule') }}</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.payment_number') }}</th>
                    <th>{{ __('messages.due_date') }}</th>
                    <th>{{ __('messages.amount_due') }}</th>
                    <th>{{ __('messages.principal') }}</th>
                    <th>{{ __('messages.interest') }}</th>
                    <th>{{ __('messages.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loan->paymentSchedules as $payment)
                <tr>
                    <td>{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->translatedFormat('d M Y') }}</td>
                    <td>${{ number_format($payment->amount_due, 2) }}</td>
                    <td>${{ number_format($payment->principal_amount, 2) }}</td>
                    <td>${{ number_format($payment->interest_amount, 2) }}</td>
                    <td><span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span></td>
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
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.reject_loan') }}</h3>
        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.rejection_reason') }} *</label>
                <textarea name="rejection_reason" class="form-input" rows="4" required></textarea>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-danger">{{ __('messages.reject_loan') }}</button>
                <button type="button" onclick="hideRejectModal()" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="conditionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.condition_loan') }}</h3>
        <form method="POST" action="{{ route('admin.loans.condition', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.approved_amount') }} *</label>
                <input type="number" name="conditioned_amount" class="form-input" step="0.01" max="{{ $loan->requested_amount }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.reason_for_reduction') }} *</label>
                <textarea name="reason" class="form-input" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.additional_requirements') }}</label>
                <textarea name="requirements" class="form-input" rows="2"></textarea>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn" style="background: #f59e0b; color: white;">{{ __('messages.condition_loan') }}</button>
                <button type="button" onclick="hideConditionModal()" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="releaseModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.release_loan') }}</h3>
        <form method="POST" action="{{ route('admin.loans.release', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.disbursement_method') }} *</label>
                <select name="disbursement_method" class="form-select" required>
                    <option value="">{{ __('messages.select_method') }}</option>
                    <option value="cash">{{ __('messages.cash') }}</option>
                    <option value="bank_transfer">{{ __('messages.bank_transfer') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.disbursement_date') }} *</label>
                <input type="date" name="disbursement_date" class="form-input" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.disbursement_amount') }} *</label>
                <input type="number" name="disbursement_amount" class="form-input" step="0.01" value="{{ $loan->approved_amount }}" required>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-success">{{ __('messages.release_funds') }}</button>
                <button type="button" onclick="hideReleaseModal()" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</button>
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
