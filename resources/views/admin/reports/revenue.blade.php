@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>Revenue Report</h1>
    <p>Collection and interest tracking</p>
</div>

<!-- Date Filter -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="width: 150px;">
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" class="form-input" value="{{ $fromDate->format('Y-m-d') }}">
        </div>
        <div style="width: 150px;">
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" class="form-input" value="{{ $toDate->format('Y-m-d') }}">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
</div>

<!-- Revenue Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Collected</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['total_collected'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Interest Income</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['total_interest'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Principal Collected</h3>
        <p style="font-size: 2rem; font-weight: 700;">${{ number_format($stats['total_principal'], 2) }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Payments Count</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['payments_count'] }}</p>
    </div>
</div>

<!-- Daily Collections -->
@if($dailyCollections->count() > 0)
<div class="card">
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Daily Collections</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount Collected</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyCollections as $day)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($day->date)->format('M d, Y') }}</td>
                    <td style="font-weight: 600; color: #10b981;">${{ number_format($day->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="font-weight: 700; background: #f9fafb;">
                    <td>Total</td>
                    <td style="color: #10b981;">${{ number_format($dailyCollections->sum('total'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@else
<div class="card" style="text-align: center; padding: 3rem; color: #9ca3af;">
    <p style="font-weight: 500;">No payments collected in this period</p>
</div>
@endif
@endsection
