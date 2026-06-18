@extends('layouts.admin')
@section('titulo', 'Editar estación')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0"><i class="bi bi-pencil text-primary me-2"></i>Editar: {{ $estacion->nombre }}</div>
            <div class="card-body">
                <form action="{{ route('admin.estaciones.update', $estacion) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $estacion->nombre) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ubicación</label>
                        <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion', $estacion->ubicacion) }}" required>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="activa" class="form-check-input" id="activa" {{ $estacion->activa ? 'checked' : '' }}>
                        <label class="form-check-label" for="activa">Estación activa</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Actualizar</button>
                        <a href="{{ route('admin.estaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
