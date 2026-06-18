@extends('layouts.admin')
@section('titulo', 'Nuevo material')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-plus-circle text-success me-2"></i>Nuevo material
            </div>
            <div class="card-body">
                <form action="{{ route('admin.materiales.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label class="form-label fw-semibold">Puntos por kg / unidad</label>
                            <input type="number" name="puntos_por_kg" step="0.01" min="0" class="form-control @error('puntos_por_kg') is-invalid @enderror" value="{{ old('puntos_por_kg', 10) }}" required>
                        </div>
                        <div class="col">
                            <label class="form-label fw-semibold">Unidad</label>
                            <select name="unidad" class="form-select">
                                <option value="kg" {{ old('unidad')=='kg'?'selected':'' }}>kg</option>
                                <option value="litros" {{ old('unidad')=='litros'?'selected':'' }}>litros</option>
                                <option value="unidad" {{ old('unidad')=='unidad'?'selected':'' }}>unidad</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Descripción (opcional)</label>
                        <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="activo" class="form-check-input" id="activo" {{ old('activo', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">Material activo</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">Guardar</button>
                        <a href="{{ route('admin.materiales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
