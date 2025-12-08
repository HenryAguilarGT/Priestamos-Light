@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.create_user') }}</h1>
    <p>{{ __('messages.add_new_customer') }}</p>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">{{ __('messages.full_name') }}</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-input" 
                value="{{ old('name') }}" 
                required 
                autofocus
            >
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">{{ __('messages.email') }}</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-input" 
                value="{{ old('email') }}" 
                required
            >
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role" class="form-label">{{ __('messages.role') }}</label>
            <select id="role" name="role" class="form-select" required>
                <option value="">{{ __('messages.role') }}</option>
                @foreach($roles as $value => $label)
                    <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">{{ __('messages.password') }}</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-input" 
                required
            >
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Confirmation -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">{{ __('messages.password_confirmation') }}</label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                class="form-input" 
                required
            >
        </div>

        <!-- Submit Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">{{ __('messages.create_user') }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
