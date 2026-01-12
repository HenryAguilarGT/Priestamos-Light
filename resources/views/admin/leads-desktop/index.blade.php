@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>🎯 {{ __('messages.leads_management') }}</h1>
        <p>{{ __('messages.leads_captured_landing') }}</p>
    </div>
</div>

<!-- Stats Cards -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.new_leads') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['new'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.contacted_leads') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['contacted'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.converted_leads') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['converted'] }}</p>
    </div>
    <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
        <h3 style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">{{ __('messages.total') }}</h3>
        <p style="font-size: 2rem; font-weight: 700;">{{ $stats['total'] }}</p>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom: 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
        <div style="flex: 1;">
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.phone') }} o ID..." value="{{ request('search') }}">
        </div>
        <div style="width: 200px;">
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all') }}</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>{{ __('messages.new_leads') }}</option>
                <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>{{ __('messages.contacted_leads') }}</option>
                <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>{{ __('messages.converted_leads') }}</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">{{ __('messages.filter') }}</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.leads.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.clear') }}</a>
        @endif
    </form>
</div>

<!-- Leads Table -->
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('messages.phone') }}</th>
                    <th>{{ __('messages.last_4_digits') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.assigned_to') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th style="text-align: right;">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td style="font-weight: 600;">#{{ $lead->id }}</td>
                    <td>
                        <a href="tel:{{ $lead->phone }}" style="color: #3b82f6; text-decoration: none;">
                            {{ $lead->phone }}
                        </a>
                    </td>
                    <td>****{{ $lead->id_digits }}</td>
                    <td><span class="badge {{ $lead->status_badge_class }}">{{ $lead->status_name }}</span></td>
                    <td style="font-size: 0.875rem; color: #6b7280;">
                        {{ $lead->assignedUser?->name ?? __('messages.unassigned') }}
                    </td>
                    <td style="font-size: 0.875rem; color: #6b7280;">
                        {{ $lead->created_at->format('M d, Y H:i') }}
                        <div style="font-size: 0.75rem;">{{ $lead->created_at->diffForHumans() }}</div>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="{{ route('admin.leads.show', $lead) }}" class="btn btn-sm btn-primary">{{ __('messages.view') }}</a>
                            <a href="tel:{{ $lead->phone }}" class="btn btn-sm" style="background: #10b981; color: white;">{{ __('messages.call') }}</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #9ca3af;">
                        <p style="font-weight: 500;">{{ __('messages.no_leads_found') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($leads->hasPages())
    <div style="margin-top: 1.5rem;">
        {{ $leads->links() }}
    </div>
    @endif
</div>
@endsection
