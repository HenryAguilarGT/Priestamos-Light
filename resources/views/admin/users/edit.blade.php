@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.edit_user') }}</h1>
    <p>Actualizar información y permisos del usuario</p>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">{{ __('messages.full_name') }} *</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                class="form-input" 
                value="{{ old('name', $user->name) }}" 
                required 
                autofocus
            >
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">{{ __('messages.email') }} *</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-input" 
                value="{{ old('email', $user->email) }}" 
                required
            >
            @error('email')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role" class="form-label">{{ __('messages.role') }} *</label>
            <select id="role" name="role" class="form-select" required>
                @foreach($roles as $value => $label)
                    <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Active Status -->
        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input 
                    type="checkbox" 
                    name="is_active" 
                    value="1" 
                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                    style="width: 18px; height: 18px; cursor: pointer;"
                >
                <span class="form-label" style="margin: 0;">{{ __('messages.active_customer') }}</span>
            </label>
            @error('is_active')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <hr style="border: none; border-top: 1px solid var(--gray-200); margin: 2rem 0;">

        <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem;">Cambiar Contraseña (Opcional)</h3>
        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1.5rem;">Dejar en blanco para mantener la contraseña actual</p>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Nueva Contraseña</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-input"
            >
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Confirmation -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                class="form-input"
            >
        </div>

        <!-- Submit Buttons -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
