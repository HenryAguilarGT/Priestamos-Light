@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>Edit Customer</h1>
    <p>Update customer information</p>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="first_name" class="form-label">First Name *</label>
                <input type="text" id="first_name" name="first_name" class="form-input" value="{{ old('first_name', $customer->first_name) }}" required>
                @error('first_name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="last_name" class="form-label">Last Name *</label>
                <input type="text" id="last_name" name="last_name" class="form-input" value="{{ old('last_name', $customer->last_name) }}" required>
                @error('last_name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $customer->email) }}">
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Phone *</label>
                <input type="text" id="phone" name="phone" class="form-input" value="{{ old('phone', $customer->phone) }}" required>
                @error('phone')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="id_number" class="form-label">ID Number *</label>
                <input type="text" id="id_number" name="id_number" class="form-input" value="{{ old('id_number', $customer->id_number) }}" required>
                @error('id_number')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="date_of_birth" class="form-label">Date of Birth *</label>
                <input type="date" id="date_of_birth" name="date_of_birth" class="form-input" value="{{ old('date_of_birth', $customer->date_of_birth->format('Y-m-d')) }}" required>
                @error('date_of_birth')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Address *</label>
            <input type="text" id="address" name="address" class="form-input" value="{{ old('address', $customer->address) }}" required>
            @error('address')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="city" class="form-label">City *</label>
                <input type="text" id="city" name="city" class="form-input" value="{{ old('city', $customer->city) }}" required>
                @error('city')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="state" class="form-label">State</label>
                <input type="text" id="state" name="state" class="form-input" value="{{ old('state', $customer->state) }}">
                @error('state')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="zip_code" class="form-label">Zip Code</label>
                <input type="text" id="zip_code" name="zip_code" class="form-input" value="{{ old('zip_code', $customer->zip_code) }}">
                @error('zip_code')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" class="form-input" rows="3">{{ old('notes', $customer->notes) }}</textarea>
            @error('notes')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <span class="form-label" style="margin: 0;">Active Customer</span>
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</a>
        </div>
    </form>
</div>
@endsection
