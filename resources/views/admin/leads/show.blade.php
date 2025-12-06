@extends('admin.layouts.admin')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Lead #{{ $lead->id }}</h1>
        <p>Detalles y seguimiento del lead</p>
    </div>
    <a href="{{ route('admin.leads.index') }}" class="btn" style="background: #e5e7eb; color: #374151;">← Volver</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Lead Info & Actions -->
    <div>
        <!-- Contact Info -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Información de Contacto</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Teléfono</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">{{ $lead->phone }}</div>
                    <a href="tel:{{ $lead->phone }}" class="btn btn-sm" style="background: #10b981; color: white; margin-top: 0.5rem;">📞 Llamar Ahora</a>
                </div>
                <div>
                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.25rem;">Últimos 4 Dígitos ID</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">****{{ $lead->id_digits }}</div>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Actualizar Estado</h2>
            <form method="POST" action="{{ route('admin.leads.status', $lead) }}">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 2fr 100px; gap: 1rem; align-items: end;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>Nuevo</option>
                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contactado</option>
                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Convertido</option>
                            <option value="rejected" {{ $lead->status === 'rejected' ? 'selected' : '' }}>Rechazado</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Nota (opcional)</label>
                        <input type="text" name="notes" class="form-input" placeholder="Agregar nota sobre el cambio...">
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>

        <!-- Add Notes -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Agregar Notas</h2>
            <form method="POST" action="{{ route('admin.leads.notes', $lead) }}">
                @csrf
                <div class="form-group">
                    <textarea name="notes" class="form-input" rows="4" placeholder="Escribe tus notas aquí..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Guardar Nota</button>
            </form>
        </div>

        <!-- Notes History -->
        @if($lead->notes)
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Historial de Notas</h2>
            <div style="white-space: pre-wrap; font-size: 0.875rem; line-height: 1.6; background: #f9fafb; padding: 1rem; border-radius: 8px;">{{ $lead->notes }}</div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div>
        <!-- Current Status -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">Estado Actual</h3>
            <span class="badge {{ $lead->status_badge_class }}" style="font-size: 1rem; padding: 0.5rem 1rem;">{{ $lead->status_name }}</span>
        </div>

        <!-- Assignment -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">Asignación</h3>
            <form method="POST" action="{{ route('admin.leads.assign', $lead) }}">
                @csrf
                <div class="form-group">
                    <select name="assigned_to" class="form-select">
                        <option value="">Sin asignar</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $lead->assigned_to == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Asignar</button>
            </form>
        </div>

        <!-- Metadata -->
        <div class="card">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem;">Información</h3>
            <div style="font-size: 0.875rem; color: #6b7280;">
                <div style="margin-bottom: 0.75rem;">
                    <strong>Capturado:</strong><br>
                    {{ $lead->created_at->format('M d, Y H:i') }}<br>
                    <span style="font-size: 0.75rem;">{{ $lead->created_at->diffForHumans() }}</span>
                </div>
                @if($lead->contacted_at)
                <div style="margin-bottom: 0.75rem;">
                    <strong>Contactado:</strong><br>
                    {{ $lead->contacted_at->format('M d, Y H:i') }}
                </div>
                @endif
                @if($lead->customer)
                <div>
                    <strong>Cliente Convertido:</strong><br>
                    <a href="{{ route('admin.customers.show', $lead->customer) }}" style="color: #3b82f6;">
                        {{ $lead->customer->full_name }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
