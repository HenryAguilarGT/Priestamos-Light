@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $loan->loan_number }} - {{ __('messages.payment_schedule') }}</h1>
        <p>{{ $loan->customer->full_name }}</p>
    </div>
    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-primary">{{ __('messages.view') }} {{ __('messages.loans') }}</a>
</div>

<!-- Payment Summary -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.total_due') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">${{ number_format($summary['total_due'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.total_paid') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #10b981;">${{ number_format($summary['total_paid'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.outstanding') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #ef4444;">${{ number_format($summary['outstanding'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.next_payment') }}</div>
        <div style="font-size: 1.125rem; font-weight: 600;">
            @if($summary['next_payment'])
                {{ $summary['next_payment']->due_date->translatedFormat('d M Y') }}
            @else
                <span style="color: #10b981;">{{ __('messages.completed') }}</span>
            @endif
        </div>
    </div>
</div>

<!-- Payment Schedule -->
<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.payment_schedule') }}</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.due_date') }}</th>
                    <th>{{ __('messages.amount_due') }}</th>
                    <th>{{ __('messages.principal') }}</th>
                    <th>{{ __('messages.interest') }}</th>
                    <th>{{ __('messages.paid') }}</th>
                    <th>{{ __('messages.balance') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th style="text-align: right;">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loan->paymentSchedules as $payment)
                <tr style="{{ in_array($payment->status, ['late', 'missed']) ? 'background: #fef2f2;' : '' }}">
                    <td style="font-weight: 600;">{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->translatedFormat('d M Y') }}</td>
                    <td>${{ number_format($payment->amount_due, 2) }}</td>
                    <td>${{ number_format($payment->principal_amount, 2) }}</td>
                    <td>${{ number_format($payment->interest_amount, 2) }}</td>
                    <td style="color: #10b981; font-weight: 600;">${{ number_format($payment->paid_amount, 2) }}</td>
                    <td>${{ number_format($payment->amount_due - $payment->paid_amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span>
                        @if($payment->daysOverdue() > 0 && $payment->status !== 'paid')
                            <span style="font-size: 0.75rem; color: #dc2626;">{{ $payment->daysOverdue() }}d {{ __('messages.overdue') }}</span>
                        @endif
                    </td>
                    <td>
                        @if($payment->status !== 'paid')
                            <button onclick="showPaymentModal({{ $payment->id }}, {{ $payment->amount_due - $payment->paid_amount }})" 
                                    class="btn btn-sm btn-success">
                                {{ __('messages.record_payment') }}
                            </button>
                        @else
                            <span style="color: #6b7280; font-size: 0.875rem;">{{ __('messages.paid') }} {{ $payment->paid_date->translatedFormat('d M') }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 50; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 400px; margin: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.record_payment') }}</h3>
        <form id="paymentForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.amount') }} ($)</label>
                <input type="number" name="amount" id="paymentAmount" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.payment_method') }}</label>
                <select name="payment_method" class="form-select" required>
                    <option value="cash">{{ __('messages.cash') }}</option>
                    <option value="bank_transfer">{{ __('messages.bank_transfer') }}</option>
                    <option value="check">{{ __('messages.check') }}</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-success">{{ __('messages.record_payment') }}</button>
                <button type="button" onclick="hidePaymentModal()" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</button>
            </div>
        </form>
    </div>
</div>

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
