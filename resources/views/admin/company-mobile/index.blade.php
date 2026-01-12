@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div>
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">🏢 {{ __('messages.company_settings') }}</h1>
        <p style="font-size: 0.875rem;">{{ __('messages.manage_company_info_help') }}</p>
    </div>
</div>

<div style="padding: 0 1rem 1rem;">
    <form action="{{ route('admin.company.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Logo Section -->
        <div class="card" style="margin-bottom: 1rem; text-align: center; padding: 1.5rem;">
            <h3 class="form-label" style="margin-bottom: 1rem;">{{ __('messages.company_logo') }}</h3>
            <div style="margin-bottom: 1rem;">
                @if($company && $company->logo_path)
                    <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                @else
                    <div style="width: 120px; height: 120px; background: var(--gray-100); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: var(--gray-300);">
                        <svg style="width: 48px; height: 48px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>
            <label class="btn btn-primary" style="width: 100%; justify-content: center; cursor: pointer;">
                {{ __('messages.change_logo') }}
                <input type="file" name="logo" style="display: none;" onchange="this.form.submit()">
            </label>
        </div>

        <!-- Info Section -->
        <div class="card" style="padding: 1.5rem;">
            <div class="form-group">
                <label class="form-label">{{ __('messages.company_name') }}</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $company->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.company_email') }}</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $company->email ?? '') }}">
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.company_phone') }}</label>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', $company->phone ?? '') }}">
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('messages.company_address') }}</label>
                <textarea name="address" class="form-input" rows="4">{{ old('address', $company->address ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.875rem; margin-top: 1rem;">
                {{ __('messages.update_company') }}
            </button>
        </div>
    </form>
</div>
@endsection
