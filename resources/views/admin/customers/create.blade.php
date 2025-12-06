@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.create_new_customer') }}</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">{{ __('messages.first_name') }} *</label>
            <input type="text" name="first_name" class="form-input" value="{{ old('first_name') }}" required>
            @error('first_name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">{{ __('messages.last_name') }} *</label>
            <input type="text" name="last_name" class="form-input" value="{{ old('last_name') }}" required>
            @error('last_name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">{{ __('messages.phone') }} *</label>
                <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}" required>
                @error('phone')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.email') }}</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">{{ __('messages.id_number') }} *</label>
            <input type="text" name="id_number" class="form-input" value="{{ old('id_number') }}" required>
            @error('id_number')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">{{ __('messages.date_of_birth') }} *</label>
            <input type="date" name="date_of_birth" class="form-input" value="{{ old('date_of_birth') }}" required>
            @error('date_of_birth')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">{{ __('messages.address') }}</label>
            <input type="text" name="address" class="form-input" value="{{ old('address') }}">
            @error('address')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">{{ __('messages.city') }}</label>
                <input type="text" name="city" class="form-input" value="{{ old('city') }}">
                @error('city')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.state') }}</label>
                <input type="text" name="state" class="form-input" value="{{ old('state') }}">
                @error('state')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.zip_code') }}</label>
                <input type="text" name="zip_code" class="form-input" value="{{ old('zip_code') }}">
                @error('zip_code')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">{{ __('messages.notes') }}</label>
            <textarea name="notes" class="form-input" rows="3">{{ old('notes') }}</textarea>
            @error('notes')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">{{ __('messages.create') }}</button>
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
