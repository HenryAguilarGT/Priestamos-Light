@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Payments Dashboard</h1>
        <p>Track all loan payments and schedules</p>
    </div>
    <a href="{{ route('admin.payments.late') }}" class="btn btn-danger">View Late Payments</a>
</div>

<!-- Stats -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Active Loans</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total_active'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Late Payments</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['late_payments'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Missed Payments</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['missed_payments'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Collected Today</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['collected_today'], 2) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-input" placeholder="Loan number or customer..." value="{{ request('search') }}">
        </div>
        <div style="width: 200px;">
            <label class="form-label">Payment Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.payments.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Clear</a>
        @endif
    </form>
</div>

<!-- Active Loans Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Loan Number</th>
                    <th>Customer</th>
                    <th>Total Due</th>
                    <th>Paid</th>
                    <th>Outstanding</th>
                    <th>Next Payment</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr style="{{ $loan->hasLatePayments() ? 'background: #fef2f2;' : '' }}">
                    <td style="font-weight: 600;">{{ $loan->loan_number }}</td>
                    <td>{{ $loan->customer->full_name }}</td>
                    <td>${{ number_format($loan->paymentSchedules->sum('amount_due'), 2) }}</td>
                    <td style="color: #10b981; font-weight: 600;">${{ number_format($loan->totalPaid(), 2) }}</td>
                    <td style="font-weight: 600;">${{ number_format($loan->totalOutstanding(), 2) }}</td>
                    <td>
                        @if($next = $loan->nextPaymentDue())
                            {{ $next->due_date->format('M d') }}
                            <span class="badge {{ $next->status_badge_class }}">{{ ucfirst($next->status) }}</span>
                        @else
                            <span class="badge badge-success">Complete</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.payments.show', $loan) }}" class="btn btn-sm btn-primary">View Schedule</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <p style="font-weight: 500;">No active loans</p>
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
