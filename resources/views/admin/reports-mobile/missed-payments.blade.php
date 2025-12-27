@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">⚠️ Pagos Vencidos</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.track_overdue_payments') }}</p>
    </div>
</div>

<!-- Summary Cards -->
<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; padding: 0 1rem; margin-bottom: 1rem;">
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">Total</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $summary['total_count'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">Monto</h3>
        <p style="font-size: 1.125rem; font-weight: 700;">{{ currency($summary['total_amount']) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%); color: white; padding: 0.75rem;">
        <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem;">Pendiente</h3>
        <p style="font-size: 1.125rem; font-weight: 700;">{{ currency($summary['total_unpaid']) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.from_date') }}</label>
            <input type="date" name="from_date" class="form-input" value="{{ request('from_date') }}">
        </div>
        <div>
            <label class="form-label">{{ __('messages.to_date') }}</label>
            <input type="date" name="to_date" class="form-input" value="{{ request('to_date') }}">
        </div>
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
            @if(request()->hasAny(['from_date', 'to_date', 'status']))
                <a href="{{ route('admin.reports.missed') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>

<!-- Payments Grid -->
<div style="padding: 0 1rem 1rem;">
    @forelse($payments as $payment)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem; border-left: 4px solid {{ $payment->status === 'missed' ? '#dc2626' : '#f59e0b' }}; background: {{ $payment->status === 'missed' ? '#fef2f2' : '#fef3c7' }};">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid {{ $payment->status === 'missed' ? '#fecaca' : '#fde68a' }};">
            <div style="flex: 1;">
                <div style="font-weight: 700; font-size: 1rem; margin-bottom: 0.25rem;">{{ $payment->loan->customer->full_name }}</div>
                <a href="tel:{{ $payment->loan->customer->phone }}" style="font-size: 0.875rem; color: #3b82f6; text-decoration: none;">
                    📞 {{ $payment->loan->customer->phone }}
                </a>
            </div>
            <span class="badge {{ $payment->status_badge_class }}">{{ __('messages.' . $payment->status) }}</span>
        </div>

        <!-- Info -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.loan_number') }}</div>
                <a href="{{ route('admin.loans.show', $payment->loan) }}" style="font-weight: 600; color: #3b82f6; text-decoration: none;">{{ $payment->loan->loan_number }}</a>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">Pago #</div>
                <div style="font-weight: 600;">#{{ $payment->payment_number }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.due_date') }}</div>
                <div>{{ $payment->due_date->translatedFormat('d M Y') }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.days_overdue') }}</div>
                <div style="font-weight: 700; color: #dc2626;">{{ $payment->daysOverdue() }} días</div>
            </div>
            <div style="grid-column: span 2;">
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.amount') }}</div>
                <div style="font-size: 1.25rem; font-weight: 700;">{{ currency($payment->amount_due) }}</div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
            <a href="tel:{{ $payment->loan->customer->phone }}" class="btn btn-sm" style="background: #10b981; color: white; display: flex; justify-content: center; padding: 0.75rem; font-size: 0.875rem;">
                📞 {{ __('messages.call') }}
            </a>
            <a href="{{ route('admin.payments.show', $payment->loan) }}" class="btn btn-sm btn-primary" style="display: flex; justify-content: center; padding: 0.75rem; font-size: 0.875rem;">
                {{ __('messages.record_payment') }}
            </a>
        </div>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center; background: #f0fdf4;">
        <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p style="font-weight: 500; color: #374151;">{{ __('messages.no_late_payments_found') }}</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($payments->hasPages())
    <div style="margin-top: 1rem;">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
