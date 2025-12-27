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
        <p style="font-size: 2rem; font-weight: 700;">{{ currency($stats['total_overdue_amount']) }}</p>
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
                <tr style="background: {{ $payment->daysOverdue() > 15 ? '#fee2e2' : '#fef3c7' }};">
                    <td>
                        <a href="{{ route('admin.customers.show', $payment->loan->customer) }}" style="color: #3b82f6; text-decoration: none; font-weight: 600;">
                            {{ $payment->loan->customer->full_name }}
                        </a>
                    </td>
                    <td style="font-weight: 600;">{{ $payment->loan->loan_number }}</td>
                    <td>{{ $payment->payment_number }}</td>
                    <td>{{ $payment->due_date->translatedFormat('d M Y') }}</td>
                    <td>
                        <span style="color: {{ $payment->daysOverdue() > 15 ? '#dc2626' : '#d97706' }}; font-weight: 700;">
                            {{ $payment->daysOverdue() }} {{ __('messages.days') }}
                        </span>
                    </td>
                    <td style="font-weight: 600;">{{ currency($payment->amount_due) }}</td>
                    <td><span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white;">{{ __('messages.call') }}</a>
                            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary">{{ __('messages.view') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <p style="font-weight: 500;">{{ __('messages.no_late_payments') }}</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">{{ __('messages.all_payments_on_track') }}</p>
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
