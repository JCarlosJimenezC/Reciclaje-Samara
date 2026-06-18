@extends('layouts.admin')
@section('titulo', 'Materiales')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam text-success me-2"></i>Materiales</h5>
    <a href="{{ route('admin.materiales.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Nuevo material</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nombre</th><th>Pts/kg</th><th>Unidad</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            @foreach($materiales as $m)
            <tr>
                <td class="fw-semibold">{{ $m->nombre }}</td>
                <td><span class="badge" style="background:#2e7d32">{{ $m->puntos_por_kg }}</span></td>
                <td>{{ $m->unidad }}</td>
                <td class="text-muted small">{{ $m->descripcion ?? '—' }}</td>
                <td>
                    @if($m->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.materiales.edit', $m) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.materiales.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este material?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($materiales->isEmpty())
                <tr><td colspan="6" class="text-center text-muted py-4">Sin materiales registrados</td></tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
