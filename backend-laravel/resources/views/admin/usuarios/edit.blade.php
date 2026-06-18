@extends('layouts.admin')
@section('titulo', 'Editar usuario')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0"><i class="bi bi-pencil text-primary me-2"></i>Editar: {{ $usuario->nombre }}</div>
            <div class="card-body">
                <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cédula</label>
                        <input type="text" class="form-control bg-light" value="{{ $usuario->cedula }}" disabled>
                        <small class="text-muted">La cédula no se puede modificar</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $usuario->telefono) }}">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Actualizar</button>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
