@extends('admin.layouts.admin')

@section('content')
<div class="page-header">
    <div>
        <h1>🏢 {{ __('messages.company_settings') }}</h1>
        <p>{{ __('messages.manage_company_info_help') }}</p>
    </div>
</div>

<div class="card">
    <form action="{{ route('admin.company.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
            <!-- Logo Column -->
            <div style="text-align: center; border-right: 1px solid var(--gray-200); padding-right: 2rem;">
                <h3 class="form-label" style="margin-bottom: 1.5rem;">{{ __('messages.company_logo') }}</h3>
                <div style="margin-bottom: 1.5rem;">
                    @if($company && $company->logo_path)
                        <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" style="max-width: 200px; max-height: 200px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    @else
                        <div style="width: 200px; height: 200px; background: var(--gray-100); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto; color: var(--gray-300);">
                            <svg style="width: 64px; height: 64px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p style="margin-top: 1rem; color: var(--gray-700); font-size: 0.875rem;">{{ __('messages.no_logo_uploaded') }}</p>
                    @endif
                </div>
                <div class="form-group">
                    <label class="btn btn-primary" style="cursor: pointer;">
                        {{ __('messages.change_logo') }}
                        <input type="file" name="logo" style="display: none;" onchange="this.form.submit()">
                    </label>
                    <p style="font-size: 0.75rem; color: var(--gray-700); margin-top: 0.5rem;">PNG, JPG, SVG (Max. 2MB)</p>
                </div>
            </div>

            <!-- Info Column -->
            <div>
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

                <div style="display: flex; justify-content: flex-end; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2.5rem;">
                        {{ __('messages.update_company') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
