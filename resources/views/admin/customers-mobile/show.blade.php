@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ $customer->full_name }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.customer_profile') }}</p>
    </div>
    <div style="display: grid; gap: 0.5rem;">
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
            {{ __('messages.edit_customer') }}
        </a>
        @if(auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.create', ['customer' => $customer->id]) }}" class="btn btn-success" style="width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
                {{ __('messages.create_loan') }}
            </a>
        @endif
    </div>
</div>

<!-- Customer Info -->
<div style="padding: 0 1rem 1rem;">
    <!-- Personal Info Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.personal_info') }}</h2>
        
        <div style="display: grid; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.full_name') }}</div>
                <div style="font-weight: 600;">{{ $customer->full_name }}</div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.id_number') }}</div>
                <div>{{ $customer->id_number }}</div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.date_of_birth') }}</div>
                <div>{{ $customer->date_of_birth->translatedFormat('d \d\e F \d\e Y') }}</div>
                <div style="font-size: 0.875rem; color: #6b7280;">({{ $customer->date_of_birth->age }} {{ __('messages.years_old') }})</div>
            </div>

            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.status') }}</div>
                @if($customer->is_active)
                    <span class="badge badge-success">{{ __('messages.active') }}</span>
                @else
                    <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Contact Info Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.contact_info') }}</h2>
        
        <div style="display: grid; gap: 0.75rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.phone') }}</div>
                <div><a href="tel:{{ $customer->phone }}" style="color: #3b82f6; text-decoration: none;">{{ $customer->phone }}</a></div>
            </div>

            @if($customer->email)
                <div>
                    <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.email') }}</div>
                    <div><a href="mailto:{{ $customer->email }}" style="color: #3b82f6; text-decoration: none;">{{ $customer->email }}</a></div>
                </div>
            @endif

            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.address') }}</div>
                <div>{{ $customer->address }}</div>
                <div style="color: #6b7280;">{{ $customer->city }}@if($customer->state), {{ $customer->state }}@endif @if($customer->zip_code) {{ $customer->zip_code }}@endif</div>
            </div>
        </div>
    </div>

    @if($customer->notes)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.notes') }}</h2>
        <p style="color: #374151; white-space: pre-wrap; font-size: 0.875rem;">{{ $customer->notes }}</p>
    </div>
    @endif

    <!-- Loan History -->
    <div class="card" style="padding: 1rem;">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.loan_history') }}</h2>
        
        @if($customer->loans->count() > 0)
            <div style="display: grid; gap: 0.75rem;">
                @foreach($customer->loans as $loan)
                <div style="padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                    <!-- Loan Header -->
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                        <div>
                            <div style="font-weight: 700; font-size: 1rem; color: #3b82f6;">{{ $loan->loan_number }}</div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">{{ $loan->created_at->translatedFormat('d M Y') }}</div>
                        </div>
                        <span class="badge {{ $loan->status_badge_class }}">{{ $loan->status_name }}</span>
                    </div>

                    <!-- Amount -->
                    <div style="margin-bottom: 0.75rem;">
                        <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.amount') }}</div>
                        <div style="font-size: 1.125rem; font-weight: 700;">{{ currency($loan->requested_amount) }}</div>
                    </div>

                    <!-- Action -->
                    <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-primary" style="width: 100%; display: flex; justify-content: center; padding: 0.625rem;">
                        {{ __('messages.view') }}
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 2rem; color: #9ca3af;">
                <p style="font-weight: 500;">{{ __('messages.no_loans_yet') }}</p>
                <p style="font-size: 0.875rem; margin-top: 0.5rem;">{{ __('messages.customer_no_loan_history') }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
