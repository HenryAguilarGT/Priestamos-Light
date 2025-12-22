@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ __('messages.customers') }}</h1>
        <p>{{ __('messages.customer_management') }}</p>
    </div>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        {{ __('messages.add_new_customer') }}
    </a>
</div>

@if($customers->total() > 0)
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('admin.customers.index') }}" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.name') }}, {{ strtolower(__('messages.email')) }}, {{ strtolower(__('messages.phone')) }}..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary">{{ __('messages.search') }}</button>
        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.clear') }}</a>
        @endif
    </form>
</div>
@endif

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.contact') }}</th>
                    <th>{{ __('messages.id_number') }}</th>
                    <th>{{ __('messages.location') }}</th>
                    <th>{{ __('messages.loans') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th style="text-align: right;">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $customer->full_name }}</div>
                        <div style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.date_of_birth') }}: {{ $customer->date_of_birth->format('M d, Y') }}</div>
                    </td>
                    <td>
                        <div style="font-size: 0.875rem;">{{ $customer->phone }}</div>
                        @if($customer->email)
                            <div style="font-size: 0.875rem; color: #6b7280;">{{ $customer->email }}</div>
                        @endif
                    </td>
                    <td>{{ $customer->id_number }}</td>
                    <td style="font-size: 0.875rem;">
                        {{ $customer->city }}@if($customer->state), {{ $customer->state }}@endif
                    </td>
                    <td>
                        <span class="badge badge-primary">{{ $customer->loans()->count() }}</span>
                    </td>
                    <td>
                        @if($customer->is_active)
                            <span class="badge badge-success">{{ __('messages.active') }}</span>
                        @else
                            <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-primary">{{ __('messages.view') }}</a>
                            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-primary">{{ __('messages.edit') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p style="font-weight: 500;">{{ __('messages.no_customers_found') }}</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">{{ __('messages.get_started_creating_first_customer') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($customers->hasPages())
    <div style="margin-top: 1.5rem;">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
