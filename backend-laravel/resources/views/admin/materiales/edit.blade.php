@extends('layouts.admin')
@section('titulo', 'Editar material')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-pencil text-primary me-2"></i>Editar: {{ $material->nombre }}
            </div>
            <div class="card-body">
                <form action="{{ route('admin.materiales.update', $material) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $material->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label class="form-label fw-semibold">Puntos por unidad</label>
                            <input type="number" name="puntos_por_kg" step="0.01" min="0" class="form-control" value="{{ old('puntos_por_kg', $material->puntos_por_kg) }}" required>
                        </div>
                        <div class="col">
                            <label class="form-label fw-semibold">Unidad</label>
                            <select name="unidad" class="form-select">
                                @foreach(['kg','litros','unidad'] as $u)
                                <option value="{{ $u }}" {{ old('unidad', $material->unidad)==$u?'selected':'' }}>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $material->descripcion) }}</textarea>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="activo" class="form-check-input" id="activo" {{ old('activo', $material->activo) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">Material activo</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Actualizar</button>
                        <a href="{{ route('admin.materiales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
