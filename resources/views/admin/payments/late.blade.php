@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>⚠️ Missed & Late Payments</h1>
        <p>Track and manage overdue payments</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-primary">All Payments</a>
</div>

<!-- Alert Stats -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Late</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total_late'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Missed</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total_missed'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Overdue Amount</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['total_overdue_amount'], 2) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="width: 200px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Overdue</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late Only</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed Only</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request('status'))
            <a href="{{ route('admin.payments.late') }}" class="btn" style="background: #e5e7eb; color: #374151;">Clear</a>
        @endif
    </form>
</div>

<!-- Late Payments Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Loan #</th>
                    <th>Payment #</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latePayments as $payment)
                <tr style="{{ $payment->status === 'missed' ? 'background: #fef2f2;' : '' }}">
                    <td>
                        <div style="font-weight: 600;">{{ $payment->loan->customer->full_name }}</div>
                        <div style="font-size: 0.875rem; color: #6b7280;">{{ $payment->loan->customer->phone }}</div>
                    </td>
                    <td>
                        <a href="{{ route('admin.loans.show', $payment->loan) }}" style="color: #3b82f6; text-decoration: none;">
                            {{ $payment->loan->loan_number }}
                        </a>
                    </td>
                    <td>#{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->format('M d, Y') }}</td>
                    <td>
                        <span style="font-weight: 600; color: #dc2626;">{{ $payment->daysOverdue() }} days</span>
                    </td>
                    <td style="font-weight: 600;">${{ number_format($payment->amount_due, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status_badge_class }}">{{ ucfirst($payment->status) }}</span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary">Record Payment</a>
                            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white;">Call</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p style="font-weight: 500;">No late payments! 🎉</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">All payments are on time</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($latePayments->hasPages())
    <div style="margin-top: 1.5rem;">
        {{ $latePayments->links() }}
    </div>
    @endif
</div>
@endsection
