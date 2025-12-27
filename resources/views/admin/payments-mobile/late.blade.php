@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">⚠️ Pagos Atrasados</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.track_overdue_payments') }}</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">{{ __('messages.all') }} {{ __('messages.payments') }}</a>
</div>

<!-- Alert Stats -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; padding: 0 1rem; margin-bottom: 1rem;">
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.total_late') }}</h3>
        <p style="font-size: 1.25rem; font-weight: 700;">{{ $stats['total_late'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.total_missed') }}</h3>
        <p style="font-size: 1.25rem; font-weight: 700;">{{ $stats['total_missed'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">Total</h3>
        <p style="font-size: 1.125rem; font-weight: 700;">{{ currency($stats['total_overdue_amount']) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all_overdue') }}</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>{{ __('messages.late_only') }}</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>{{ __('messages.missed_only') }}</option>
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('messages.filter') }}</button>
            @if(request('status'))
                <a href="{{ route('admin.payments.late') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>

<!-- Late Payments Grid -->
<div style="padding: 0 1rem 1rem;">
    @forelse($latePayments as $payment)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem; border-left: 4px solid {{ $payment->daysOverdue() > 15 ? '#dc2626' : '#f59e0b' }}; background: {{ $payment->daysOverdue() > 15 ? '#fef2f2' : '#fef3c7' }};">
        <!-- Payment Header -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid {{ $payment->daysOverdue() > 15 ? '#fecaca' : '#fde68a' }};">
            <div style="flex: 1;">
                <a href="{{ route('admin.customers.show', $payment->loan->customer) }}" style="font-weight: 700; font-size: 1rem; color: #3b82f6; text-decoration: none; display: block; margin-bottom: 0.25rem;">
                    {{ $payment->loan->customer->full_name }}
                </a>
                <a href="tel:{{ $payment->loan->customer->phone }}" style="font-size: 0.875rem; color: #6b7280; text-decoration: none;">
                    📞 {{ $payment->loan->customer->phone }}
                </a>
            </div>
            <span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span>
        </div>

        <!-- Payment Info -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.loan') }} #</div>
                <a href="{{ route('admin.loans.show', $payment->loan) }}" style="font-weight: 600; color: #3b82f6; text-decoration: none;">{{ $payment->loan->loan_number }}</a>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.payment_number') }}</div>
                <div style="font-weight: 600;">#{{ $payment->payment_number }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.due_date') }}</div>
                <div>{{ $payment->due_date->translatedFormat('d M Y') }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.days_overdue') }}</div>
                <div style="font-weight: 700; color: {{ $payment->daysOverdue() > 15 ? '#dc2626' : '#d97706' }};">
                    {{ $payment->daysOverdue() }} {{ __('messages.days') }}
                </div>
            </div>
            <div style="grid-column: span 2;">
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.amount') }}</div>
                <div style="font-size: 1.25rem; font-weight: 700;">{{ currency($payment->amount_due) }}</div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white; display: flex; justify-content: center; align-items: center; padding: 0.75rem;">
                📞 {{ __('messages.call') }}
            </a>
            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary" style="display: flex; justify-content: center; align-items: center; padding: 0.75rem;">
                {{ __('messages.view') }}
            </a>
        </div>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center; background: #f0fdf4;">
        <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p style="font-weight: 500; margin-bottom: 0.5rem; color: #374151;">{{ __('messages.no_late_payments') }}</p>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.all_payments_on_time') }}</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($latePayments->hasPages())
    <div style="margin-top: 1rem;">
        {{ $latePayments->links() }}
    </div>
    @endif
</div>
@endsection
