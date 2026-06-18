@extends('layouts.admin')
@section('titulo', 'Estaciones')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold"><i class="bi bi-geo-alt text-success me-2"></i>Estaciones de reciclaje</h5>
    <a href="{{ route('admin.estaciones.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Nueva estación</a>
</div>
<div class="row g-3">
    @foreach($estaciones as $e)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">{{ $e->nombre }}</h6>
                    @if($e->activa)
                        <span class="badge bg-success">Activa</span>
                    @else
                        <span class="badge bg-secondary">Inactiva</span>
                    @endif
                </div>
                <p class="text-muted small mb-3"><i class="bi bi-pin-map me-1"></i>{{ $e->ubicacion }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.estaciones.edit', $e) }}" class="btn btn-sm btn-outline-primary flex-grow-1"><i class="bi bi-pencil me-1"></i>Editar</a>
                    <form action="{{ route('admin.estaciones.destroy', $e) }}" method="POST" onsubmit="return confirm('¿Eliminar estación?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @if($estaciones->isEmpty())
        <div class="col-12 text-center text-muted py-5">Sin estaciones registradas</div>
    @endif
</div>
@endsection
