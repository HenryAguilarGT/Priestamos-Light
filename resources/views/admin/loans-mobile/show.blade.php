@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ $loan->loan_number }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.loan_details') }}</p>
    </div>
    <div style="display: grid; gap: 0.5rem;">
        @if($loan->isPending() && auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.edit', $loan) }}" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">{{ __('messages.edit_loan') }}</a>
        @endif
        
        @if($loan->canBeApproved() && auth()->user()->canApproveLoans())
            <button onclick="document.getElementById('approveForm').submit()" class="btn btn-success" style="width: 100%; padding: 0.75rem;">{{ __('messages.approve') }}</button>
            <button onclick="showConditionModal()" class="btn" style="background: #f59e0b; color: white; width: 100%; padding: 0.75rem;">{{ __('messages.condition') }}</button>
            <button onclick="showRejectModal()" class="btn btn-danger" style="width: 100%; padding: 0.75rem;">{{ __('messages.reject') }}</button>
        @endif
        
        @if($loan->canBeReleased() && auth()->user()->canReleaseLoans())
            <button onclick="showReleaseModal()" class="btn btn-success" style="width: 100%; padding: 0.75rem;">{{ __('messages.release_funds') }}</button>
        @endif
    </div>
</div>

<!-- Status Banner -->
<div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; margin: 0 1rem 1rem; padding: 1rem;">
    <div style="text-align: center; margin-bottom: 1rem;">
        <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.5rem; text-transform: uppercase;">{{ __('messages.current_status') }}</div>
        <div style="font-size: 1.25rem; font-weight: 700;">{{ $loan->status_name }}</div>
    </div>
    <div style="text-align: center; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.2);">
        <div style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.5rem; text-transform: uppercase;">{{ __('messages.requested_amount') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ currency($loan->requested_amount) }}</div>
        @if($loan->approved_amount)
            <div style="font-size: 0.875rem; opacity: 0.9; margin-top: 0.5rem;">{{ __('messages.approved_amount') }}: {{ currency($loan->approved_amount) }}</div>
        @endif
    </div>
</div>

<div style="padding: 0 1rem 1rem;">
    <!-- Customer Info -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.customer_info') }}</h2>
        <div style="display: grid; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.name') }}</div>
                <a href="{{ route('admin.customers.show', $loan->customer) }}" style="font-weight: 600; color: #3b82f6; text-decoration: none;">
                    {{ $loan->customer->full_name }}
                </a>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.phone') }}</div>
                <a href="tel:{{ $loan->customer->phone }}" style="color: #3b82f6; text-decoration: none;">{{ $loan->customer->phone }}</a>
            </div>
            @if($loan->customer->email)
                <div>
                    <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.email') }}</div>
                    <a href="mailto:{{ $loan->customer->email }}" style="color: #3b82f6; text-decoration: none;">{{ $loan->customer->email }}</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Loan Terms -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.loan_terms') }}</h2>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.interest_rate') }}</div>
                <div style="font-weight: 600;">{{ $loan->interest_rate }}%</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.term') }}</div>
                <div style="font-weight: 600;">{{ $loan->term_months }} {{ __('messages.months') }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.payment_frequency') }}</div>
                <div style="font-weight: 600;">{{ __('messages.' . $loan->payment_frequency) }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.created_by') }}</div>
                <div>{{ $loan->creator->name }}</div>
            </div>
        </div>
    </div>

    <!-- Conditions -->
    @if($loan->conditions->count() > 0)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">Condiciones del Préstamo</h2>
        @foreach($loan->conditions as $condition)
            <div style="padding: 0.75rem; background: #fef3c7; border-left: 4px solid #f59e0b; margin-bottom: 0.75rem; border-radius: 0.25rem;">
                <div style="font-weight: 600; margin-bottom: 0.5rem; font-size: 0.875rem;">{{ __('messages.conditioned_amount') }}: {{ currency($condition->conditioned_amount) }}</div>
                <div style="margin-bottom: 0.5rem; font-size: 0.875rem;"><strong>{{ __('messages.reason') }}:</strong> {{ $condition->reason }}</div>
                @if($condition->requirements)
                    <div style="font-size: 0.875rem;"><strong>{{ __('messages.requirements') }}:</strong> {{ $condition->requirements }}</div>
                @endif
                <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.5rem;">Por {{ $condition->creator->name }} el {{ $condition->created_at->translatedFormat('d M Y') }}</div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- Rejection Reason -->
    @if($loan->isRejected())
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.rejection_reason') }}</h2>
        <div style="padding: 0.75rem; background: #fee2e2; border-left: 4px solid #ef4444; border-radius: 0.25rem;">
            {{ $loan->rejection_reason }}
        </div>
    </div>
    @endif

    <!-- Disbursement Info -->
    @if($loan->isReleased())
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.disbursement_info') }}</h2>
        <div style="display: grid; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.method') }}</div>
                <div style="font-weight: 600;">{{ __('messages.' . $loan->disbursement_method) }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.disbursement_date') }}</div>
                <div style="font-weight: 600;">{{ $loan->disbursement_date->translatedFormat('d M Y') }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.amount') }}</div>
                <div style="font-weight: 600;">{{ currency($loan->disbursement_amount) }}</div>
            </div>
        </div>
    </div>
    @endif

    <!-- Payment Schedule -->
    @if($loan->paymentSchedules->count() > 0)
    <div class="card" style="padding: 1rem;">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.payment_schedule') }}</h2>
        <div style="display: grid; gap: 0.75rem;">
            @foreach($loan->paymentSchedules as $payment)
            <div style="padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <div style="font-weight: 700; color: #374151;">{{ __('messages.payment_number') }} {{ $payment->payment_number }}</div>
                    <span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.875rem;">
                    <div>
                        <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.due_date') }}</div>
                        <div style="font-weight: 500;">{{ $payment->due_date->translatedFormat('d M Y') }}</div>
                    </div>
                    <div>
                        <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.amount_due') }}</div>
                        <div style="font-weight: 700;">{{ currency($payment->amount_due) }}</div>
                    </div>
                    <div>
                        <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.principal') }}</div>
                        <div>{{ currency($payment->principal_amount) }}</div>
                    </div>
                    <div>
                        <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.interest') }}</div>
                        <div>{{ currency($payment->interest_amount) }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Hidden Forms & Modals (same as desktop) -->
<form id="approveForm" method="POST" action="{{ route('admin.loans.approve', $loan) }}" style="display: none;">
    @csrf
</form>

<div id="rejectModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 1rem;">
        <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.reject_loan') }}</h3>
        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.rejection_reason') }} *</label>
                <textarea name="rejection_reason" class="form-input" rows="4" required></textarea>
            </div>
            <div style="display: grid; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-danger" style="width: 100%;">{{ __('messages.reject_loan') }}</button>
                <button type="button" onclick="hideRejectModal()" class="btn" style="background: #e5e7eb; color: #374151; width: 100%;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="conditionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 1rem;">
        <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.condition_loan') }}</h3>
        <form method="POST" action="{{ route('admin.loans.condition', $loan) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.approved_amount') }} *</label>
                <input type="number" name="conditioned_amount" class="form-input" step="0.01" max="{{ $loan->requested_amount }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.reason') }} *</label>
                <textarea name="reason" class="form-input" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.requirements') }}</label>
                <textarea name="requirements" class="form-input" rows="2"></textarea>
            </div>
            <div style="display: grid; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="submit" class="btn" style="background: #f59e0b; color: white; width: 100%;">{{ __('messages.condition_loan') }}</button>
                <button type="button" onclick="hideConditionModal()" class="btn" style="background: #e5e7eb; color: #374151; width: 100%;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="releaseModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; margin: 1rem;">
        <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.release_loan') }}</h3>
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
            <div style="display: grid; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-success" style="width: 100%;">{{ __('messages.release_funds') }}</button>
                <button type="button" onclick="hideReleaseModal()" class="btn" style="background: #e5e7eb; color: #374151; width: 100%;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal() { document.getElementById('rejectModal').style.display = 'flex'; }
function hideRejectModal() { document.getElementById('rejectModal').style.display = 'none'; }
function showConditionModal() { document.getElementById('conditionModal').style.display = 'flex'; }
function hideConditionModal() { document.getElementById('conditionModal').style.display = 'none'; }
function showReleaseModal() { document.getElementById('releaseModal').style.display = 'flex'; }
function hideReleaseModal() { document.getElementById('releaseModal').style.display = 'none'; }
</script>
@endsection
