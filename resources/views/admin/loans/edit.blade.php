@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>{{ __('messages.edit_loan') }}</h1>
    <p>Modificar detalles del préstamo (solo préstamos pendientes)</p>
</div>

<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ route('admin.loans.update', $loan) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="customer_id" class="form-label">{{ __('messages.customer') }} *</label>
            <select id="customer_id" name="customer_id" class="form-select" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id', $loan->customer_id) == $customer->id ? 'selected' : '' }}>
                        {{ $customer->full_name }} - {{ $customer->id_number }}
                    </option>
                @endforeach
            </select>
            @error('customer_id')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="requested_amount" class="form-label">{{ __('messages.requested_amount') }} *</label>
                <input type="number" id="requested_amount" name="requested_amount" class="form-input" 
                       value="{{ old('requested_amount', $loan->requested_amount) }}" step="0.01" min="1" required>
                @error('requested_amount')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="interest_rate" class="form-label">{{ __('messages.interest_rate') }} (%) *</label>
                <input type="number" id="interest_rate" name="interest_rate" class="form-input" 
                       value="{{ old('interest_rate', $loan->interest_rate) }}" step="0.01" min="0" max="100" required>
                @error('interest_rate')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="term_months" class="form-label">{{ __('messages.term_months') }} *</label>
                <select id="term_months" name="term_months" class="form-select" required>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ old('term_months', $loan->term_months) == $i ? 'selected' : '' }}>
                            {{ $i }} {{ $i == 1 ? __('messages.month') : __('messages.months') }}
                        </option>
                    @endfor
                </select>
                @error('term_months')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="payment_frequency" class="form-label">{{ __('messages.payment_frequency') }} *</label>
                <select id="payment_frequency" name="payment_frequency" class="form-select" required>
                    <option value="weekly" {{ old('payment_frequency', $loan->payment_frequency) == 'weekly' ? 'selected' : '' }}>{{ __('messages.weekly') }}</option>
                    <option value="biweekly" {{ old('payment_frequency', $loan->payment_frequency) == 'biweekly' ? 'selected' : '' }}>{{ __('messages.biweekly') }}</option>
                    <option value="monthly" {{ old('payment_frequency', $loan->payment_frequency) == 'monthly' ? 'selected' : '' }}>{{ __('messages.monthly') }}</option>
                </select>
                @error('payment_frequency')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
            <textarea id="notes" name="notes" class="form-input" rows="3">{{ old('notes', $loan->notes) }}</textarea>
            @error('notes')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">{{ __('messages.update') }} {{ __('messages.loans') }}</button>
            <a href="{{ route('admin.loans.show', $loan) }}" class="btn" style="background: #e5e7eb; color: #374151;">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
