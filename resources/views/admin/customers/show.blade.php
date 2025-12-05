@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>{{ $customer->full_name }}</h1>
        <p>Customer Profile</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary">Edit Customer</a>
        @if(auth()->user()->canCreateLoans())
            <a href="{{ route('admin.loans.create', ['customer' => $customer->id]) }}" class="btn btn-success">Create Loan</a>
        @endif
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Personal Information</h2>
        
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Full Name</div>
            <div style="font-weight: 600;">{{ $customer->full_name }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">ID Number</div>
            <div>{{ $customer->id_number }}</div>
        </div>

        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Date of Birth</div>
            <div>{{ $customer->date_of_birth->format('F d, Y') }} ({{ $customer->date_of_birth->age }} years old)</div>
        </div>

        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Status</div>
            @if($customer->is_active)
                <span class="badge badge-success">Active</span>
            @else
                <span class="badge badge-danger">Inactive</span>
            @endif
        </div>
    </div>

    <div class="card">
        <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Contact Information</h2>
        
        <div style="margin-bottom: 1rem;">
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Phone</div>
            <div>{{ $customer->phone }}</div>
        </div>

        @if($customer->email)
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Email</div>
                <div>{{ $customer->email }}</div>
            </div>
        @endif

        <div>
            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Address</div>
            <div>{{ $customer->address }}</div>
            <div>{{ $customer->city }}@if($customer->state), {{ $customer->state }}@endif @if($customer->zip_code) {{ $customer->zip_code }}@endif</div>
        </div>
    </div>
</div>

@if($customer->notes)
<div class="card" style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem;">Notes</h2>
    <p style="color: #374151; white-space: pre-wrap;">{{ $customer->notes }}</p>
</div>
@endif

<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Loan History</h2>
    
    @if($customer->loans->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Loan Number</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->loans as $loan)
                    <tr>
                        <td style="font-weight: 600;">{{ $loan->loan_number }}</td>
                        <td>${{ number_format($loan->requested_amount, 2) }}</td>
                        <td><span class="badge {{ $loan->status_badge_class }}">{{ $loan->status_name }}</span></td>
                        <td style="color: #6b7280; font-size: 0.875rem;">{{ $loan->created_at->format('M d, Y') }}</td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #9ca3af;">
            <p style="font-weight: 500;">No loans yet</p>
            <p style="font-size: 0.875rem; margin-top: 0.5rem;">This customer has no loan history</p>
        </div>
    @endif
</div>
@endsection
