@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $customer->full_name }}</h1>
        <p>{{ __('messages.customer_profile') }}</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary">{{ __('messages.edit_customer') }}</a>
        @if(auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.create', ['customer' => $customer->id]) }}" class="btn btn-success">{{ __('messages.create_loan') }}</a>
        @endif
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.personal_info') }}</h2>
        
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.full_name') }}</div>
            <div style="font-weight: 600;">{{ $customer->full_name }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.id_number') }}</div>
            <div>{{ $customer->id_number }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.date_of_birth') }}</div>
            <div>{{ $customer->date_of_birth->translatedFormat('d \d\e F \d\e Y') }} ({{ $customer->date_of_birth->age }} {{ __('messages.years_old') }})</div>
        </div>

        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.status') }}</div>
            @if($customer->is_active)
                <span class="badge badge-success">{{ __('messages.active') }}</span>
            @else
                <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
            @endif
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.contact_info') }}</h2>
        
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.phone') }}</div>
            <div>{{ $customer->phone }}</div>
        </div>

        @if($customer->email)
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.email') }}</div>
                <div>{{ $customer->email }}</div>
            </div>
        @endif

        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.address') }}</div>
            <div>{{ $customer->address }}</div>
            <div>{{ $customer->city }}@if($customer->state), {{ $customer->state }}@endif @if($customer->zip_code) {{ $customer->zip_code }}@endif</div>
        </div>
    </div>
</div>

@if($customer->notes)
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">{{ __('messages.notes') }}</h2>
    <p style="color: #374151; white-space: pre-wrap;">{{ $customer->notes }}</p>
</div>
@endif

<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.loan_history') }}</h2>
    
    @if($customer->loans->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('messages.loan_number') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.created') }}</th>
                        <th style="text-align: right;">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->loans as $loan)
                    <tr>
                        <td style="font-weight: 600;">{{ $loan->loan_number }}</td>
                        <td>${{ number_format($loan->requested_amount, 2) }}</td>
                        <td><span class="badge {{ $loan->status_badge_class }}">{{ $loan->status_name }}</span></td>
                        <td style="color: #6b7280; font-size: 0.875rem;">{{ $loan->created_at->translatedFormat('d M Y') }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-primary">{{ __('messages.view') }}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #9ca3af;">
            <p style="font-weight: 500;">{{ __('messages.no_loans_yet') }}</p>
            <p style="font-size: 0.875rem; margin-top: 0.5rem;">{{ __('messages.customer_no_loan_history') }}</p>
        </div>
    @endif
</div>
@endsection
