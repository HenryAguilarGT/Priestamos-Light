@php
    $c = \App\Models\Company::first();
@endphp

@if($c && $c->logo_path)
    <img src="{{ asset('storage/' . $c->logo_path) }}?v={{ $c->updated_at->timestamp }}" alt="{{ $c->name }}" {{ $attributes }}>
@else
    <div {{ $attributes }} style="display: flex; align-items: center; justify-content: center; font-weight: 800; color: #4f46e5; font-size: 1.5rem;">
        💰 {{ $c->name ?? 'Préstamos' }}
    </div>
@endif
