@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="padding: 1rem;">
    <div style="margin-bottom: 1rem;">
        <h1 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ __('messages.user_management') }}</h1>
        <p style="font-size: 0.875rem; color: #6b7280;">Gestionar usuarios del sistema</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 0.5rem; padding: 0.75rem;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        {{ __('messages.create_user') }}
    </a>
</div>

<!-- Users Grid (Mobile Cards) -->
<div style="padding: 0 1rem 1rem;">
    @forelse($users as $user)
    <div class="card" style="margin-bottom: 1rem; padding: 1rem;">
        <!-- User Header -->
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.125rem; flex-shrink: 0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 600; font-size: 1rem; margin-bottom: 0.25rem;">{{ $user->name }}</div>
                <div style="font-size: 0.875rem; color: #6b7280; overflow: hidden; text-overflow: ellipsis;">{{ $user->email }}</div>
            </div>
        </div>

        <!-- User Info Grid -->
        <div style="display: grid; gap: 0.75rem; margin-bottom: 1rem;">
            <!-- Role -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.role') }}</div>
                @php
                    $badgeClass = match($user->role) {
                        'super_admin' => 'badge-danger',
                        'admin' => 'badge-warning',
                        'loan_officer' => 'badge-primary',
                        default => 'badge-success'
                    };
                @endphp
                <span class="badge {{ $badgeClass }}" style="display: inline-block;">{{ $user->role_name }}</span>
            </div>

            <!-- Status -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.status') }}</div>
                @if($user->is_active)
                    <span class="badge badge-success">{{ __('messages.active') }}</span>
                @else
                    <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
                @endif
            </div>

            <!-- Created By -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.created_by') }}</div>
                <div style="font-size: 0.875rem;">{{ $user->creator ? $user->creator->name : '—' }}</div>
            </div>

            <!-- Created Date -->
            <div>
                <div style="font-size: 0.75rem; color: #6b7280; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('messages.created') }}</div>
                <div style="font-size: 0.875rem;">{{ $user->created_at->translatedFormat('d M Y') }}</div>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: grid; gap: 0.5rem;">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary" style="width: 100%; display: flex; justify-content: center; align-items: center; padding: 0.75rem; font-weight: 500;">
                {{ __('messages.edit') }}
            </a>
            
            @if($user->id !== auth()->id())
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-danger' : 'btn-success' }}" style="width: 100%; padding: 0.75rem; font-size: 0.875rem;">
                            {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                          onsubmit="return confirm('¿Está seguro que desea eliminar este usuario?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="width: 100%; padding: 0.75rem; font-size: 0.875rem;">{{ __('messages.delete') }}</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
    @empty
    <div class="card" style="padding: 3rem 1.5rem; text-align: center;">
        <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; opacity: 0.3; color: #667eea;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <p style="font-weight: 500; margin-bottom: 0.5rem; color: #374151;">No users found</p>
        <p style="font-size: 0.875rem; color: #6b7280;">Get started by creating your first user</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($users->hasPages())
    <div style="margin-top: 1rem;">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
