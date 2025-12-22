@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ __('messages.customers') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.customer_management') }}</p>
    </div>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 0.5rem; padding: 0.75rem;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        {{ __('messages.add_new_customer') }}
    </a>
</div>

@if($customers->total() > 0)
<div class="card" style="margin: 0 1rem 1rem;">
    <form method="GET" action="{{ route('admin.customers.index') }}" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.name') }}, {{ strtolower(__('messages.phone')) }}..." value="{{ request('search') }}">
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('messages.search') }}</button>
            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>
@endif

<!-- Customers Grid (Mobile Cards) -->
<div style="padding: 0 1rem 1rem;">
    @forelse($customers as $customer)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <!-- Customer Header -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb;">
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 600; font-size: 1.125rem; margin-bottom: 0.25rem;">{{ $customer->full_name }}</div>
                <div style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.date_of_birth') }}: {{ $customer->date_of_birth->format('M d, Y') }}</div>
            </div>
            <div>
                @if($customer->is_active)
                    <span class="badge badge-success">{{ __('messages.active') }}</span>
                @else
                    <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
                @endif
            </div>
        </div>

        <!-- Customer Info Grid -->
        <div style="display: grid; gap: 0.75rem; margin-bottom: 1rem;">
            <!-- Contact -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.contact') }}</div>
                <div style="font-size: 0.875rem; font-weight: 500;">
                    <a href="tel:{{ $customer->phone }}" style="color: #3b82f6; text-decoration: none;">{{ $customer->phone }}</a>
                </div>
                @if($customer->email)
                    <div style="font-size: 0.875rem; color: #6b7280;">{{ $customer->email }}</div>
                @endif
            </div>

            <!-- ID Number -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.id_number') }}</div>
                <div style="font-size: 0.875rem;">{{ $customer->id_number }}</div>
            </div>

            <!-- Location -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.location') }}</div>
                <div style="font-size: 0.875rem;">{{ $customer->city }}@if($customer->state), {{ $customer->state }}@endif</div>
            </div>

            <!-- Loans Count -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.loans') }}</div>
                <span class="badge badge-primary">{{ $customer->loans()->count() }}</span>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
            <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-primary" style="display: flex; justify-content: center; align-items: center; padding: 0.75rem; font-size: 0.875rem;">
                {{ __('messages.view') }}
            </a>
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-primary" style="display: flex; justify-content: center; align-items: center; padding: 0.75rem; font-size: 0.875rem;">
                {{ __('messages.edit') }}
            </a>
        </div>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center;">
        <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3; color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <p style="font-weight: 500; margin-bottom: 0.5rem; color: #374151;">{{ __('messages.no_customers_found') }}</p>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.get_started_creating_first_customer') }}</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($customers->hasPages())
    <div style="margin-top: 1rem;">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
