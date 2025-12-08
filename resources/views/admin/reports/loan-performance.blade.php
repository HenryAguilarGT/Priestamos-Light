@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.loan_performance') }}</h1>
    <p>{{ __('messages.portfolio_analysis') }}</p>
</div>

<!-- Main Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_disbursed') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">${{ number_format($stats['total_disbursed'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_collected') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">${{ number_format($stats['total_collected'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.outstanding') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">${{ number_format($stats['outstanding_balance'], 2) }}</p>
    </div>
</div>

<!-- Loan Counts -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.total_loans') }}</div>
        <div style="font-size: 2rem; font-weight: 700;">{{ $stats['total_loans'] }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.active') }}</div>
        <div style="font-size: 2rem; font-weight: 700; color: #3b82f6;">{{ $stats['active_loans'] }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.paid_off_loans') }}</div>
        <div style="font-size: 2rem; font-weight: 700; color: #10b981;">{{ $stats['paid_off'] }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color:#6b7280; margin-bottom: 0.5rem;">{{ __('messages.defaulted_loans') }}</div>
        <div style="font-size: 2rem; font-weight: 700; color: #ef4444;">{{ $stats['defaulted'] }}</div>
    </div>
    <div class="card">
        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">{{ __('messages.rejected_loans') }}</div>
        <div style="font-size: 2rem; font-weight: 700; color: #6b7280;">{{ $stats['rejected'] }}</div>
    </div>
</div>

<!-- Loans by Status -->
<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.loans_by_status') }}</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.count') }}</th>
                    <th>{{ __('messages.percentage') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loansByStatus as $row)
                <tr>
                    <td style="font-weight: 600;">{{ __('messages.' . $row->status) }}</td>
                    <td>{{ $row->count }}</td>
                    <td>
                        @php
                            $percentage = $stats['total_loans'] > 0 ? round(($row->count / $stats['total_loans']) * 100, 1) : 0;
                        @endphp
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                <div style="height: 100%; background: #3b82f6; width: {{ $percentage }}%;"></div>
                            </div>
                            <span style="font-weight: 600;">{{ $percentage }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
