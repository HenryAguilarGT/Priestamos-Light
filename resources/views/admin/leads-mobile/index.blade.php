@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">🎯 {{ __('messages.leads_management') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">{{ __('messages.leads_captured_landing') }}</p>
    </div>
</div>

<!-- Stats Grid (Mobile) -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; padding: 0 1rem 1rem;">
    <div class="card" style="padding: 1rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
        <div style="font-size: 0.75rem; opacity: 0.9;">{{ __('messages.new_leads') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $stats['new'] }}</div>
    </div>
    <div class="card" style="padding: 1rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <div style="font-size: 0.75rem; opacity: 0.9;">{{ __('messages.contacted_leads') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $stats['contacted'] }}</div>
    </div>
    <div class="card" style="padding: 1rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <div style="font-size: 0.75rem; opacity: 0.9;">{{ __('messages.converted_leads') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $stats['converted'] }}</div>
    </div>
    <div class="card" style="padding: 1rem; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
        <div style="font-size: 0.75rem; opacity: 0.9;">{{ __('messages.total') }}</div>
        <div style="font-size: 1.5rem; font-weight: 700;">{{ $stats['total'] }}</div>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin: 0 1rem 1rem; padding: 1rem;">
    <form method="GET" style="display: flex; flex-direction: column; gap: 1rem;">
        <div>
            <label class="form-label">{{ __('messages.search') }}</label>
            <input type="text" name="search" class="form-input" placeholder="{{ __('messages.phone') }} o ID..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label">{{ __('messages.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('messages.all') }}</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>{{ __('messages.new_leads') }}</option>
                <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>{{ __('messages.contacted_leads') }}</option>
                <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>{{ __('messages.converted_leads') }}</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
            </select>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">{{ __('messages.filter') }}</button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.leads.index') }}" class="btn" style="background: #e5e7eb; color: #374151; flex: 1; text-align: center;">{{ __('messages.clear') }}</a>
            @endif
        </div>
    </form>
</div>

<!-- Leads Cards -->
<div style="padding: 0 1rem 1rem;">
    @forelse($leads as $lead)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.75rem;">
            <div>
                <div style="font-weight: 700; font-size: 1.125rem;">#{{ $lead->id }}</div>
                <div style="font-size: 0.75rem; color: #6b7280;">{{ $lead->created_at->format('d M, Y H:i') }}</div>
            </div>
            <span class="badge {{ $lead->status_badge_class }}">{{ $lead->status_name }}</span>
        </div>

        <div style="display: grid; gap: 0.75rem; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase;">{{ __('messages.phone') }}</div>
                <div style="font-weight: 600;">
                    <a href="tel:{{ $lead->phone }}" style="color: #3b82f6; text-decoration: none;">{{ $lead->phone }}</a>
                </div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase;">{{ __('messages.last_4_digits') }}</div>
                <div>****{{ $lead->id_digits }}</div>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase;">{{ __('messages.assigned_to') }}</div>
                <div style="font-size: 0.875rem;">{{ $lead->assignedUser?->name ?? __('messages.unassigned') }}</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
            <a href="{{ route('admin.leads.show', $lead) }}" class="btn btn-primary" style="text-align: center; padding: 0.75rem;">
                {{ __('messages.view') }}
            </a>
            <a href="tel:{{ $lead->phone }}" class="btn" style="background: #10b981; color: white; text-align: center; padding: 0.75rem;">
                {{ __('messages.call') }}
            </a>
        </div>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1rem; text-align: center; color: #9ca3af;">
        <p style="font-weight: 500;">{{ __('messages.no_leads_found') }}</p>
    </div>
    @endforelse

    @if($leads->hasPages())
    <div style="margin-top: 1rem;">
        {{ $leads->links() }}
    </div>
    @endif
</div>
@endsection
