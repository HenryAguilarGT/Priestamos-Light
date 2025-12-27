@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ __('messages.payment_dashboard') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.track_loan_payments') }}</p>
    </div>
    <a href="{{ route('admin.payments.late') }}" class="btn btn-danger" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">{{ __('messages.view_late_payments') }}</a>
</div>

<!-- Stats -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 0 1rem; margin-bottom: 1rem;">
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.active_loans') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['total_active'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.late_payments') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['late_payments'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.missed_payments') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['missed_payments'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.collected_today') }}</h3>
        <p style="font-size: 1.25rem; font-weight: 700;">{{ currency($stats['collected_today']) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.loan_number') }} o {{ strtolower(__('messages.customer')) }}..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label">{{ __('messages.payment_status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all') }}</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>{{ __('messages.late') }}</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>{{ __('messages.missed') }}</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ __('messages.paid') }}</option>
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('messages.filter') }}</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.payments.index') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>

<!-- Loans Grid -->
<div style="padding: 0 1rem 1rem;">
    @forelse($loans as $loan)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem; {{ $loan->hasLatePayments() ? 'border-left: 4px solid #ef4444;' : '' }}">
        <!-- Loan Header -->
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb;">
            <div style="font-weight: 700; font-size: 1rem; color: #3b82f6; margin-bottom: 0.25rem;">{{ $loan->loan_number }}</div>
            <div style="font-size: 0.875rem; color: #6b7280;">{{ $loan->customer->full_name }}</div>
        </div>

        <!-- Payment Info -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.total_due') }}</div>
                <div style="font-weight: 600;">{{ currency($loan->paymentSchedules->sum('amount_due')) }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.paid') }}</div>
                <div style="font-weight: 700; color: #10b981;">{{ currency($loan->totalPaid()) }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.outstanding') }}</div>
                <div style="font-weight: 700; font-size: 1.125rem;">{{ currency($loan->totalOutstanding()) }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.next_payment') }}</div>
                @if($next = $loan->nextPaymentDue())
                    <div style="font-weight: 600;">{{ $next->due_date->format('M d') }}</div>
                    <span class="badge {{ $next->status_badge_class }}" style="font-size: 0.75rem; margin-top: 0.25rem;">{{ ucfirst(__('messages.' . $next->status)) }}</span>
                @else
                    <span class="badge badge-success">{{ __('messages.completed') }}</span>
                @endif
            </div>
        </div>

        <!-- Action -->
        <a href="{{ route('admin.payments.show', $loan) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
            {{ __('messages.view_schedule') }}
        </a>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center;">
        <p style="font-weight: 500; margin-bottom: 0.5rem; color: #374151;">{{ __('messages.no_active_loans') }}</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($loans->hasPages())
    <div style="margin-top: 1rem;">
        {{ $loans->links() }}
    </div>
    @endif
</div>
@endsection
