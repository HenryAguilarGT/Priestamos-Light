@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h2 style="font-size: 0.875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">{{ $loan->loan_number }}</h2>
        <h1 style="font-size: 1.5rem;">{{ __('messages.payment_schedule') }}</h1>
        <p style="color: #6b7280;">{{ $loan->customer->full_name }}</p>
    </div>
    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">
        {{ __('messages.view') }} {{ __('messages.loans') }}
    </a>
</div>

<div style="padding: 0 1rem 1rem;">
    <!-- Payment Summary Cards -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
        <div class="card" style="padding: 1rem;">
            <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.total_due') }}</div>
            <div style="font-size: 1.125rem; font-weight: 700;">{{ currency($summary['total_due']) }}</div>
        </div>
        <div class="card" style="padding: 1rem;">
            <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.total_paid') }}</div>
            <div style="font-size: 1.125rem; font-weight: 700; color: #10b981;">{{ currency($summary['total_paid']) }}</div>
        </div>
        <div class="card" style="padding: 1rem;">
            <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.outstanding') }}</div>
            <div style="font-size: 1.125rem; font-weight: 700; color: #ef4444;">{{ currency($summary['outstanding']) }}</div>
        </div>
        <div class="card" style="padding: 1rem;">
            <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.next_payment') }}</div>
            <div style="font-size: 0.875rem; font-weight: 600;">
                @if($summary['next_payment'])
                    {{ $summary['next_payment']->due_date->translatedFormat('d M Y') }}
                @else
                    <span style="color: #10b981;">{{ __('messages.completed') }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment Schedule Cards -->
    <h2 style="font-size: 1.125rem; font-weight: 700; margin: 1.5rem 0 1rem;">{{ __('messages.payment_schedule') }}</h2>
    
    @foreach($loan->paymentSchedules as $payment)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem; border-left: 4px solid {{ $payment->status === 'paid' ? '#10b981' : (in_array($payment->status, ['late', 'missed']) ? '#ef4444' : '#3b82f6') }};">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <div>
                <span style="font-weight: 700; color: #374151;">#{{ $payment->payment_number }}</span>
                <span style="margin-left: 0.5rem; color: #6b7280; font-size: 0.875rem;">{{ $payment->due_date->translatedFormat('d M, Y') }}</span>
            </div>
            <span class="badge {{ $payment->status_badge_class }}" style="font-size: 0.75rem;">{{ __('messages.' . $payment->status) }}</span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem; font-size: 0.875rem;">
            <div>
                <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.amount_due') }}</div>
                <div style="font-weight: 600;">{{ currency($payment->amount_due) }}</div>
            </div>
            <div>
                <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.paid') }}</div>
                <div style="font-weight: 600; color: #10b981;">{{ currency($payment->paid_amount) }}</div>
            </div>
            <div>
                <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.balance') }}</div>
                <div style="font-weight: 600; color: #ef4444;">{{ currency($payment->amount_due - $payment->paid_amount) }}</div>
            </div>
            @if($payment->daysOverdue() > 0 && $payment->status !== 'paid')
            <div>
                <div style="color: #6b7280; font-size: 0.75rem;">{{ __('messages.overdue') }}</div>
                <div style="font-weight: 600; color: #ef4444;">{{ $payment->daysOverdue() }} {{ __('messages.days') }}</div>
            </div>
            @endif
        </div>

        @if($payment->status !== 'paid')
            <button onclick="showPaymentModal({{ $payment->id }}, {{ $payment->amount_due - $payment->paid_amount }})" 
                    class="btn btn-success" style="width: 100%; justify-content: center; padding: 0.625rem;">
                {{ __('messages.record_payment') }}
            </button>
        @else
            <div style="text-align: center; color: #6b7280; font-size: 0.8125rem; font-style: italic;">
                {{ __('messages.paid') }} {{ $payment->paid_date->translatedFormat('d M, Y') }}
            </div>
        @endif
    </div>
    @endforeach
</div>

<!-- Payment Modal -->
<div id="paymentModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1002; align-items: flex-end; justify-content: center;">
    <div class="card" style="width: 100%; border-radius: 20px 20px 0 0; animation: slideUp 0.3s ease-out; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.25rem; font-weight: 700;">{{ __('messages.record_payment') }}</h3>
            <button onclick="hidePaymentModal()" style="background: none; border: none; font-size: 1.5rem; color: #6b7280;">&times;</button>
        </div>
        <form id="paymentForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.amount') }}</label>
                <input type="number" name="amount" id="paymentAmount" class="form-input" step="0.01" style="font-size: 1.125rem; padding: 0.875rem;" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.payment_method') }}</label>
                <select name="payment_method" class="form-select" style="font-size: 1.125rem; padding: 0.875rem;" required>
                    <option value="cash">{{ __('messages.cash') }}</option>
                    <option value="bank_transfer">{{ __('messages.bank_transfer') }}</option>
                    <option value="check">{{ __('messages.check') }}</option>
                </select>
            </div>
            <div style="display: grid; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-success" style="padding: 1rem; justify-content: center; font-size: 1rem;">{{ __('messages.record_payment') }}</button>
                <button type="button" onclick="hidePaymentModal()" class="btn" style="background: #f3f4f6; color: #374151; padding: 1rem; justify-content: center;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes slideUp {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}
</style>

<script>
function showPaymentModal(scheduleId, maxAmount) {
    const form = document.getElementById('paymentForm');
    form.action = `/admin/payments/${scheduleId}/record`;
    document.getElementById('paymentAmount').max = maxAmount;
    document.getElementById('paymentAmount').value = maxAmount;
    document.getElementById('paymentModal').style.display = 'flex';
}
function hidePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}
</script>
@endsection
