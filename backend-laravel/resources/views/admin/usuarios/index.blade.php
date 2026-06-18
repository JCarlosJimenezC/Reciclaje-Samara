@extends('layouts.admin')
@section('titulo', 'Usuarios')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold"><i class="bi bi-people text-success me-2"></i>Usuarios registrados</h5>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Nuevo usuario</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>#</th><th>Nombre</th><th>Cédula</th><th>Email</th><th>Teléfono</th><th class="text-center">Puntos</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            @foreach($usuarios as $i => $u)
            <tr>
                <td class="text-muted">{{ $i + 1 }}</td>
                <td class="fw-semibold">{{ $u->nombre }}</td>
                <td class="font-monospace text-muted">{{ $u->cedula }}</td>
                <td class="text-muted small">{{ $u->email ?? '—' }}</td>
                <td class="text-muted small">{{ $u->telefono ?? '—' }}</td>
                <td class="text-center">
                    <span class="badge rounded-pill px-3 py-2" style="background:#2e7d32">{{ number_format($u->puntos_totales) }}</span>
                </td>
                <td>
                    <a href="{{ route('admin.usuarios.show', $u) }}" class="btn btn-sm btn-outline-success me-1"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.usuarios.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                </td>
            </tr>
            @endforeach
            @if($usuarios->isEmpty())
                <tr><td colspan="7" class="text-center text-muted py-4">Sin usuarios registrados</td></tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
