@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <h1>Edit Loan</h1>
    <p>Modify loan details (pending loans only)</p>
</div>

<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ route('admin.loans.update', $loan) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="customer_id" class="form-label">Customer *</label>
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
                <label for="requested_amount" class="form-label">Requested Amount ($) *</label>
                <input type="number" id="requested_amount" name="requested_amount" class="form-input" 
                       value="{{ old('requested_amount', $loan->requested_amount) }}" step="0.01" min="1" required>
                @error('requested_amount')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="interest_rate" class="form-label">Interest Rate (%) *</label>
                <input type="number" id="interest_rate" name="interest_rate" class="form-input" 
                       value="{{ old('interest_rate', $loan->interest_rate) }}" step="0.01" min="0" max="100" required>
                @error('interest_rate')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="term_months" class="form-label">Term (Months) *</label>
                <select id="term_months" name="term_months" class="form-select" required>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ old('term_months', $loan->term_months) == $i ? 'selected' : '' }}>
                            {{ $i }} {{ $i == 1 ? 'Month' : 'Months' }}
                        </option>
                    @endfor
                </select>
                @error('term_months')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="payment_frequency" class="form-label">Payment Frequency *</label>
                <select id="payment_frequency" name="payment_frequency" class="form-select" required>
                    <option value="weekly" {{ old('payment_frequency', $loan->payment_frequency) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="biweekly" {{ old('payment_frequency', $loan->payment_frequency) == 'biweekly' ? 'selected' : '' }}>Bi-Weekly</option>
                    <option value="monthly" {{ old('payment_frequency', $loan->payment_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
                @error('payment_frequency')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" class="form-input" rows="3">{{ old('notes', $loan->notes) }}</textarea>
            @error('notes')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Update Loan</button>
            <a href="{{ route('admin.loans.show', $loan) }}" class="btn" style="background: #e5e7eb; color: #374151;">Cancel</a>
        </div>
    </form>
</div>
@endsection
