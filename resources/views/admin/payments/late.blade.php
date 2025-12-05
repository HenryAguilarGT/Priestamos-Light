@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>⚠️ {{ __('messages.missed_payments') }} y {{ __('messages.late_payments') }}</h1>
        <p>{{ __('messages.track_overdue_payments') }}</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-primary">{{ __('messages.all') }} {{ __('messages.payments') }}</a>
</div>

<!-- Alert Stats -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_late') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total_late'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_missed') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total_missed'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.overdue_amount') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['total_overdue_amount'], 2) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="width: 200px;">
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all_overdue') }}</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>{{ __('messages.late_only') }}</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>{{ __('messages.missed_only') }}</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('messages.filter') }}</button>
        @if(request('status'))
            <a href="{{ route('admin.payments.late') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.clear') }}</a>
        @endif
    </form>
</div>

<!-- Late Payments Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.customer') }}</th>
                    <th>{{ __('messages.loan') }} #</th>
                    <th>{{ __('messages.payment_number') }}</th>
                    <th>{{ __('messages.due_date') }}</th>
                    <th>{{ __('messages.days_overdue') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th style="text-align: right;">{{ __('messages.actions') }}</th>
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
                        <span style="font-weight: 600; color: #dc2626;">{{ $payment->daysOverdue() }} días</span>
                    </td>
                    <td style="font-weight: 600;">${{ number_format($payment->amount_due, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status_badge_class }}">{{ ucfirst(__('messages.' . $payment->status)) }}</span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary">{{ __('messages.record_payment') }}</a>
                            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white;">{{ __('messages') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p style="font-weight: 500;">{{ __('messages.no_late_payments') }}</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">{{ __('messages.all_payments_on_time') }}</p>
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
