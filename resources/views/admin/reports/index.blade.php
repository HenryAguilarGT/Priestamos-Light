@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.reports_dashboard') }}</h1>
    <p>{{ __('messages.analytics_reporting') }}</p>
</div>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_disbursed') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">${{ number_format($stats['total_disbursed'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total_collected') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">${{ number_format($stats['total_collected'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.active_loans') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">{{ $stats['active_loans'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.late_payments') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">{{ $stats['late_payments'] }}</p>
    </div>
</div>

<!-- Report Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
    <a href="{{ route('admin.reports.missed') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.missed_payments') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.track_overdue_payments') }}</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.performance') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.loan_performance') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.analyze_portfolio') }}</p>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.reports.revenue') }}" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.25rem;">{{ __('messages.revenue_report') }}</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.track_collections') }}</p>
            </div>
        </div>
    </a>
</div>
@endsection
