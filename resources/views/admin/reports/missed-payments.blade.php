@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>⚠️ {{ __('messages.missed_payments_report') }}</h1>
    <p>{{ __('messages.track_overdue_payments') }}</p>
</div>

<!-- Summary Cards -->
<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_overdue') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $summary['total_count'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.amount') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($summary['total_amount'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.unpaid_balance') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($summary['total_unpaid'], 2) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
        <div style="width: 150px;">
            <label class="form-label">{{ __('messages.from_date') }}</label>
            <input type="date" name="from_date" class="form-input" value="{{ request('from_date') }}">
        </div>
        <div style="width: 150px;">
            <label class="form-label">{{ __('messages.to_date') }}</label>
            <input type="date" name="to_date" class="form-input" value="{{ request('to_date') }}">
        </div>
        <div style="width: 150px;">
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all_overdue') }}</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>{{ __('messages.late_only') }}</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>{{ __('messages.missed_only') }}</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('messages.filter') }}</button>
        @if(request()->hasAny(['from_date', 'to_date', 'status']))
            <a href="{{ route('admin.reports.missed') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.clear') }}</a>
        @endif
    </form>
</div>

<!-- Report Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.customer') }}</th>
                    <th>{{ __('messages.contact') }}</th>
                    <th>{{ __('messages.loan_number') }}</th>
                    <th>{{ __('messages.payment_number') }}</th>
                    <th>{{ __('messages.due_date') }}</th>
                    <th>{{ __('messages.days_overdue') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th style="text-align: right;">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr style="{{ $payment->status === 'missed' ? 'background: #fef2f2;' : '' }}">
                    <td style="font-weight: 600;">{{ $payment->loan->customer->full_name }}</td>
                    <td>
                        <div style="font-size: 0.875rem;">{{ $payment->loan->customer->phone }}</div>
                        @if($payment->loan->customer->email)
                            <div style="font-size: 0.875rem; color: #6b7280;">{{ $payment->loan->customer->email }}</div>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.loans.show', $payment->loan) }}" style="color: #3b82f6;">
                            {{ $payment->loan->loan_number }}
                        </a>
                    </td>
                    <td>#{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->translatedFormat('d M Y') }}</td>
                    <td style="font-weight: 700; color: #dc2626;">{{ $payment->daysOverdue() }} {{ __('messages.days_overdue') }}</td>
                    <td style="font-weight: 600;">${{ number_format($payment->amount_due, 2) }}</td>
                    <td><span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary">{{ __('messages.record_payment') }}</a>
                            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white;">{{ __('messages.call') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p style="font-weight: 500;">{{ __('messages.no_late_payments_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div style="margin-top: 1.5rem;">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
