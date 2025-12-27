@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ __('messages.revenue_report') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.collection_interest_tracking') }}</p>
    </div>
</div>

<!-- Date Filter -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" style="display: flex; flex-direction: column; gap: 0.75rem;">
        <div>
            <label class="form-label">{{ __('messages.from_date') }}</label>
            <input type="date" name="from_date" class="form-input" value="{{ $fromDate->format('Y-m-d') }}">
        </div>
        <div>
            <label class="form-label">{{ __('messages.to_date') }}</label>
            <input type="date" name="to_date" class="form-input" value="{{ $toDate->format('Y-m-d') }}">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">{{ __('messages.filter') }}</button>
    </form>
</div>

<!-- Revenue Stats -->
<div style="display: grid; grid-template-columns: 1fr; gap: 1rem; padding: 0 1rem; margin-bottom: 1rem;">
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.5rem; text-transform: uppercase;">{{ __('messages.total_collected') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">{{ currency($stats['total_collected']) }}</p>
    </div>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 1rem;">
            <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.interest_income') }}</h3>
            <p style="font-size: 1.25rem; font-weight: 700;">{{ currency($stats['total_interest']) }}</p>
        </div>
        <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 1rem;">
            <h3 style="font-size: 0.625rem; opacity: 0.9; margin-bottom: 0.25rem; text-transform: uppercase;">{{ __('messages.principal_collected') }}</h3>
            <p style="font-size: 1.25rem; font-weight: 700;">{{ currency($stats['total_principal']) }}</p>
        </div>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 1rem;">
        <h3 style="font-size: 0.75rem; opacity: 0.9; margin-bottom: 0.5rem; text-transform: uppercase;">{{ __('messages.payments_count') }}</h3>
        <p style="font-size: 1.75rem; font-weight: 700;">{{ $stats['payments_count'] }}</p>
    </div>
</div>

<!-- Daily Collections -->
@if($dailyCollections->count() > 0)
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <h2 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.daily_collections') }}</h2>
    <div style="display: grid; gap: 0.5rem;">
        @foreach($dailyCollections as $day)
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f9fafb; border-radius: 0.375rem;">
            <div style="font-size: 0.875rem; color: #374151;">{{ \Carbon\Carbon::parse($day->date)->translatedFormat('d M Y') }}</div>
            <div style="font-weight: 700; color: #10b981; font-size: 1rem;">{{ currency($day->total) }}</div>
        </div>
        @endforeach
    </div>
    <!-- Total Footer -->
    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
        <div style="font-weight: 700; color: #374151;">{{ __('messages.total') }}</div>
        <div style="font-weight: 700; color: #10b981; font-size: 1.25rem;">{{ currency($dailyCollections->sum('total')) }}</div>
    </div>
</div>
@else
<div class="card" style="margin: 0 1rem 1rem; padding: 3rem 1.5rem; text-align: center;">
    <p style="font-weight: 500; color: #9ca3af;">{{ __('messages.no_payments_collected') }}</p>
</div>
@endif
@endsection
