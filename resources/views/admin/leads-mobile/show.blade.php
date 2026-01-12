@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h2 style="font-size: 0.875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;">Lead #{{ $lead->id }}</h2>
        <h1 style="font-size: 1.5rem;">{{ __('messages.lead_details') }}</h1>
    </div>
    <a href="{{ route('admin.leads.index') }}" class="btn" style="background: #e5e7eb; color: #374151; width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
        ← {{ __('messages.back') }}
    </a>
</div>

<div style="padding: 0 1rem 1rem;">
    <!-- Status Badge Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-weight: 600;">{{ __('messages.current_status') }}</span>
        <span class="badge {{ $lead->status_badge_class }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">{{ $lead->status_name }}</span>
    </div>

    <!-- Contact Info Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.contact_info') }}</h3>
        <div style="display: grid; gap: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase;">{{ __('messages.phone') }}</div>
                <div style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">{{ $lead->phone }}</div>
                <a href="tel:{{ $lead->phone }}" class="btn" style="background: #10b981; color: white; width: 100%; display: flex; justify-content: center; padding: 0.75rem;">
                    📞 {{ __('messages.call_now') }}
                </a>
            </div>
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase;">{{ __('messages.last_4_digits') }}</div>
                <div style="font-weight: 600;">****{{ $lead->id_digits }}</div>
            </div>
        </div>
    </div>

    <!-- Assignment Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.assign_lead') }}</h3>
        <form method="POST" action="{{ route('admin.leads.assign', $lead) }}">
            @csrf
            <div class="form-group">
                <select name="assigned_to" class="form-select">
                    <option value="">{{ __('messages.unassigned') }}</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $lead->assigned_to == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">{{ __('messages.assign') }}</button>
        </form>
    </div>

    <!-- Update Status Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.update_status') }}</h3>
        <form method="POST" action="{{ route('admin.leads.status', $lead) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('messages.status') }}</label>
                <select name="status" class="form-select">
                    <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>{{ __('messages.new_leads') }}</option>
                    <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>{{ __('messages.contacted_leads') }}</option>
                    <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>{{ __('messages.converted_leads') }}</option>
                    <option value="rejected" {{ $lead->status === 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('messages.note_optional') }}</label>
                <input type="text" name="notes" class="form-input" placeholder="{{ __('messages.add_note_placeholder') }}">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">{{ __('messages.update') }}</button>
        </form>
    </div>

    <!-- Add Notes Card -->
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.add_note') }}</h3>
        <form method="POST" action="{{ route('admin.leads.notes', $lead) }}">
            @csrf
            <div class="form-group">
                <textarea name="notes" class="form-input" rows="4" placeholder="{{ __('messages.write_notes_here') }}" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">{{ __('messages.save_note') }}</button>
        </form>
    </div>

    <!-- Notes History Card -->
    @if($lead->notes)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.notes_history') }}</h3>
        <div style="white-space: pre-wrap; font-size: 0.875rem; line-height: 1.6; background: #f9fafb; padding: 1rem; border-radius: 8px;">{{ $lead->notes }}</div>
    </div>
    @endif

    <!-- Metadata Card -->
    <div class="card" style="padding: 1rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid #e5e7eb;">{{ __('messages.info') }}</h3>
        <div style="font-size: 0.875rem; color: #6b7280; display: grid; gap: 0.75rem;">
            <div>
                <strong style="color: #374151;">{{ __('messages.captured') }}:</strong><br>
                {{ $lead->created_at->format('M d, Y H:i') }}<br>
                <span style="font-size: 0.75rem;">{{ $lead->created_at->diffForHumans() }}</span>
            </div>
            @if($lead->contacted_at)
            <div>
                <strong style="color: #374151;">{{ __('messages.contacted') }}:</strong><br>
                {{ $lead->contacted_at->format('M d, Y H:i') }}
            </div>
            @endif
            @if($lead->customer)
            <div>
                <strong style="color: #374151;">{{ __('messages.converted_customer') }}:</strong><br>
                <a href="{{ route('admin.customers.show', $lead->customer) }}" style="color: #3b82f6;">
                    {{ $lead->customer->full_name }}
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
