@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Loans Management</h1>
        <p>Manage loan applications and workflow</p>
    </div>
    @if(auth()->user()->canCreateLoans())
        <a href="{{ route('admin.loans.create') }}" class="btn btn-primary">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Create New Loan
        </a>
    @endif
</div>

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Loans</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Pending Review</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['pending'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Pre-Authorized</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['pre_authorized'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Active Loans</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['active'] }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('admin.loans.index') }}" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-input" placeholder="Loan number or customer name..." value="{{ request('search') }}">
        </div>
        <div style="width: 200px;">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="pre_authorized" {{ request('status') == 'pre_authorized' ? 'selected' : '' }}>Pre-Authorized</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="paid_off" {{ request('status') == 'paid_off' ? 'selected' : '' }}>Paid Off</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.loans.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Clear</a>
        @endif
    </form>
</div>

<!-- Loans Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Loan Number</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Term</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td style="font-weight: 600;">{{ $loan->loan_number }}</td>
                    <td>
                        <a href="{{ route('admin.customers.show', $loan->customer) }}" style="color: #3b82f6; text-decoration: none;">
                            {{ $loan->customer->full_name }}
                        </a>
                    </td>
                    <td>
                        <div>${{ number_format($loan->requested_amount, 2) }}</div>
                        @if($loan->approved_amount && $loan->approved_amount != $loan->requested_amount)
                            <div style="font-size: 0.875rem; color: #10b981;">Approved: ${{ number_format($loan->approved_amount, 2) }}</div>
                        @endif
                    </td>
                    <td>{{ $loan->term_months }}m / {{ ucfirst($loan->payment_frequency) }}</td>
                    <td><span class="badge {{ $loan->status_badge_class }}">{{ $loan->status_name }}</span></td>
                    <td style="color: #6b7280; font-size: 0.875rem;">{{ $loan->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-primary">View</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; opacity: 0.3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p style="font-weight: 500;">No loans found</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">Create your first loan to get started</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($loans->hasPages())
    <div style="margin-top: 1.5rem;">
        {{ $loans->links() }}
    </div>
    @endif
</div>
@endsection
