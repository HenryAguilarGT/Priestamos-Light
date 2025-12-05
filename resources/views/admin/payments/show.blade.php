@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $loan->loan_number }} - Payment Schedule</h1>
        <p>{{ $loan->customer->full_name }}</p>
    </div>
    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-primary">View Loan</a>
</div>

<!-- Payment Summary -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Total Due</div>
        <div style="font-size: 1.5rem; font-weight: 700;">${{ number_format($summary['total_due'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Total Paid</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #10b981;">${{ number_format($summary['total_paid'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Outstanding</div>
        <div style="font-size: 1.5rem; font-weight: 700; color: #ef4444;">${{ number_format($summary['outstanding'], 2) }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Next Payment</div>
        <div style="font-size: 1.125rem; font-weight: 600;">
            @if($summary['next_payment'])
                {{ $summary['next_payment']->due_date->format('M d, Y') }}
            @else
                <span style="color: #10b981;">Completed</span>
            @endif
        </div>
    </div>
</div>

<!-- Payment Schedule -->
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
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loan->paymentSchedules as $payment)
                <tr style="{{ in_array($payment->status, ['late', 'missed']) ? 'background: #fef2f2;' : '' }}">
                    <td style="font-weight: 600;">{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->format('M d, Y') }}</td>
                    <td>${{ number_format($payment->amount_due, 2) }}</td>
                    <td>${{ number_format($payment->principal_amount, 2) }}</td>
                    <td>${{ number_format($payment->interest_amount, 2) }}</td>
                    <td style="color: #10b981; font-weight: 600;">${{ number_format($payment->paid_amount, 2) }}</td>
                    <td>${{ number_format($payment->amount_due - $payment->paid_amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status_badge_class }}">{{ ucfirst($payment->status) }}</span>
                        @if($payment->daysOverdue() > 0 && $payment->status !== 'paid')
                            <span style="font-size: 0.75rem; color: #dc2626;">{{ $payment->daysOverdue() }}d overdue</span>
                        @endif
                    </td>
                    <td>
                        @if($payment->status !== 'paid')
                            <button onclick="showPaymentModal({{ $payment->id }}, {{ $payment->amount_due - $payment->paid_amount }})" 
                                    class="btn btn-sm btn-success">
                                Record Payment
                            </button>
                        @else
                            <span style="color: #6b7280; font-size: 0.875rem;">Paid {{ $payment->paid_date->format('M d') }}</span>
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
        <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem;">Record Payment</h3>
        <form id="paymentForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Amount ($)</label>
                <input type="number" name="amount" id="paymentAmount" class="form-input" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="check">Check</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-success">Record Payment</button>
                <button type="button" onclick="hidePaymentModal()" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</button>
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
