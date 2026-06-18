@extends('layouts.admin')
@section('titulo', $usuario->nombre)

@section('contenido')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center p-4">
            <div class="mb-3" style="font-size:4rem">👤</div>
            <h5 class="fw-bold mb-1">{{ $usuario->nombre }}</h5>
            <p class="text-muted font-monospace mb-2">{{ $usuario->cedula }}</p>
            <span class="badge rounded-pill px-4 py-2 fs-6" style="background:#2e7d32">
                {{ number_format($usuario->puntos_totales) }} puntos
            </span>
            <hr>
            <div class="text-start text-muted small">
                @if($usuario->email)<div><i class="bi bi-envelope me-2"></i>{{ $usuario->email }}</div>@endif
                @if($usuario->telefono)<div><i class="bi bi-telephone me-2"></i>{{ $usuario->telefono }}</div>@endif
                <div><i class="bi bi-calendar me-2"></i>Desde {{ $usuario->created_at->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0"><i class="bi bi-clock-history text-primary me-2"></i>Historial de reciclaje</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Fecha</th><th>Material</th><th>Cantidad</th><th>Puntos</th><th>Estación</th></tr></thead>
                    <tbody>
                    @foreach($registros as $r)
                    <tr>
                        <td class="text-muted small">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $r->material->nombre }}</span></td>
                        <td>{{ number_format($r->cantidad_kg, 2) }} {{ $r->material->unidad }}</td>
                        <td><span class="badge" style="background:#2e7d32">+{{ $r->puntos_obtenidos }}</span></td>
                        <td class="text-muted small">{{ $r->estacion->nombre }}</td>
                    </tr>
                    @endforeach
                    @if($registros->isEmpty())
                        <tr><td colspan="5" class="text-center text-muted py-4">Sin registros aún</td></tr>
                    @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0">{{ $registros->links() }}</div>
        </div>
    </div>
</div>
<a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Volver</a>
@endsection
