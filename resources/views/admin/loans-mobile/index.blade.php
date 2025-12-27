@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ __('messages.loan_management') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.loan_management') }}</p>
    </div>
    @if(auth()->user()->canCreateLoans())
        <a href="{{ route('admin.loans.create') }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 0.5rem; padding: 0.75rem;">
            <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            {{ __('messages.create_new_loan') }}
        </a>
    @endif
</div>

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 0 1rem; margin-bottom: 1rem;">
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.total_loans') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['total'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.pending_review') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['pending'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.pre_authorized') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['pre_authorized'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.25rem;">{{ __('messages.active_loans') }}</h3>
        <p style="font-size: 1.5rem; font-weight: 700;">{{ $stats['active'] }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" action="{{ route('admin.loans.index') }}" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.loan_number') }}..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all') }}</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                <option value="pre_authorized" {{ request('status') == 'pre_authorized' ? 'selected' : '' }}>{{ __('messages.pre_authorized') }}</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                <option value="paid_off" {{ request('status') == 'paid_off' ? 'selected' : '' }}>{{ __('messages.paid_off') }}</option>
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('messages.filter') }}</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.loans.index') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>

<!-- Loans Grid -->
<div style="padding: 0 1rem 1rem;">
    @forelse($loans as $loan)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <!-- Loan Header -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb;">
            <div>
                <div style="font-weight: 700; font-size: 1rem; color: #3b82f6;">{{ $loan->loan_number }}</div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">{{ $loan->created_at->translatedFormat('d M Y') }}</div>
            </div>
            <span class="badge {{ $loan->status_badge_class }}">{{ $loan->status_name }}</span>
        </div>

        <!-- Loan Info -->
        <div style="display: grid; gap: 0.75rem; margin-bottom: 1rem;">
            <!-- Customer -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.customer') }}</div>
                <a href="{{ route('admin.customers.show', $loan->customer) }}" style="color: #3b82f6; text-decoration: none; font-weight: 500;">
                    {{ $loan->customer->full_name }}
                </a>
            </div>

            <!-- Amount -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.amount') }}</div>
                <div style="font-size: 1.125rem; font-weight: 700;">{{ currency($loan->requested_amount) }}</div>
                @if($loan->approved_amount && $loan->approved_amount != $loan->requested_amount)
                    <div style="font-size: 0.875rem; color: #10b981; margin-top: 0.25rem;">{{ __('messages.approved') }}: {{ currency($loan->approved_amount) }}</div>
                @endif
            </div>

            <!-- Term -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.term') }}</div>
                <div>{{ $loan->term_months }} {{ __('messages.months') }} / {{ ucfirst(__('messages.' . $loan->payment_frequency)) }}</div>
            </div>
        </div>

        <!-- Action -->
        <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
            {{ __('messages.view') }}
        </a>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center;">
        <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3; color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p style="font-weight: 500; margin-bottom: 0.5rem; color: #374151;">{{ __('messages.no_loans_found') }}</p>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.create_first_loan') }}</p>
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
