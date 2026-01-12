@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Lead #{{ $lead->id }}</h1>
        <p>{{ __('messages.lead_details_description') }}</p>
    </div>
    <a href="{{ route('admin.leads.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">← {{ __('messages.back') }}</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Lead Info & Actions -->
    <div>
        <!-- Contact Info -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.contact_info') }}</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.phone') }}</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">{{ $lead->phone }}</div>
                    <a href="tel:{{ $lead->phone }}" class="btn btn-sm" style="background: #10b981; color: white; margin-top: 0.5rem;">📞 {{ __('messages.call_now') }}</a>
                </div>
                <div>
                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">{{ __('messages.last_4_digits') }}</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">****{{ $lead->id_digits }}</div>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.update_status') }}</h2>
            <form method="POST" action="{{ route('admin.leads.status', $lead) }}">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 2fr 100px; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">{{ __('messages.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>{{ __('messages.new_leads') }}</option>
                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>{{ __('messages.contacted_leads') }}</option>
                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>{{ __('messages.converted_leads') }}</option>
                            <option value="rejected" {{ $lead->status === 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">{{ __('messages.note_optional') }}</label>
                        <input type="text" name="notes" class="form-input" placeholder="{{ __('messages.add_note_placeholder') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
                </div>
            </form>
        </div>

        <!-- Add Notes -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.add_note') }}</h2>
            <form method="POST" action="{{ route('admin.leads.notes', $lead) }}">
                @csrf
                <div class="form-group">
                    <textarea name="notes" class="form-input" rows="4" placeholder="{{ __('messages.write_notes_here') }}" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('messages.save_note') }}</button>
            </form>
        </div>

        <!-- Notes History -->
        @if($lead->notes)
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">{{ __('messages.notes_history') }}</h2>
            <div style="white-space: pre-wrap; font-size: 0.875rem; line-height: 1.6; background: #f9fafb; padding: 1rem; border-radius: 8px;">{{ $lead->notes }}</div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div>
        <!-- Current Status -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">{{ __('messages.current_status') }}</h3>
            <span class="badge {{ $lead->status_badge_class }}" style="font-size: 1rem; padding: 0.5rem 1rem;">{{ $lead->status_name }}</span>
        </div>

        <!-- Assignment -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">{{ __('messages.assign_lead') }}</h3>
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
                <button type="submit" class="btn btn-primary" style="width: 100%;">{{ __('messages.assign') }}</button>
            </form>
        </div>

        <!-- Metadata -->
        <div class="card">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">{{ __('messages.info') }}</h3>
            <div style="font-size: 0.875rem; color: #6b7280;">
                <div style="margin-bottom: 0.75rem;">
                    <strong>{{ __('messages.captured') }}:</strong><br>
                    {{ $lead->created_at->format('M d, Y H:i') }}<br>
                    <span style="font-size: 0.75rem;">{{ $lead->created_at->diffForHumans() }}</span>
                </div>
                @if($lead->contacted_at)
                <div style="margin-bottom: 0.75rem;">
                    <strong>{{ __('messages.contacted') }}:</strong><br>
                    {{ $lead->contacted_at->format('M d, Y H:i') }}
                </div>
                @endif
                @if($lead->customer)
                <div>
                    <strong>{{ __('messages.converted_customer') }}:</strong><br>
                    <a href="{{ route('admin.customers.show', $lead->customer) }}" style="color: #3b82f6;">
                        {{ $lead->customer->full_name }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
