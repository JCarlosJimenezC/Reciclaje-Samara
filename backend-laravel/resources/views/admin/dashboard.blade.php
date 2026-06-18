@extends('layouts.admin')
@section('titulo', 'Dashboard')

@section('contenido')
{{-- Tarjetas estadísticas --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white h-100" style="background:linear-gradient(135deg,#2e7d32,#66bb6a)">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($stats['total_kg'], 1) }}</div>
                    <div class="small opacity-75">kg reciclados</div>
                </div>
                <i class="bi bi-recycle icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white h-100" style="background:linear-gradient(135deg,#1565c0,#42a5f5)">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($stats['total_puntos']) }}</div>
                    <div class="small opacity-75">puntos entregados</div>
                </div>
                <i class="bi bi-star-fill icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white h-100" style="background:linear-gradient(135deg,#e65100,#ffa726)">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($stats['total_registros']) }}</div>
                    <div class="small opacity-75">registros</div>
                </div>
                <i class="bi bi-clipboard-data icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white h-100" style="background:linear-gradient(135deg,#6a1b9a,#ab47bc)">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($stats['total_usuarios']) }}</div>
                    <div class="small opacity-75">participantes</div>
                </div>
                <i class="bi bi-people-fill icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Gráfica por material --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 fw-semibold"><i class="bi bi-bar-chart-fill text-success me-2"></i>Kg reciclados por material</div>
            <div class="card-body"><canvas id="chartMateriales" height="220"></canvas></div>
        </div>
    </div>

    {{-- Top 5 usuarios --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 fw-semibold"><i class="bi bi-trophy-fill text-warning me-2"></i>Top 5 recicladores</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($topUsuarios as $i => $u)
                    <li class="list-group-item d-flex align-items-center gap-3 py-3">
                        <span class="fw-bold text-muted" style="width:24px">{{ $i + 1 }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $u->nombre }}</div>
                            <small class="text-muted">{{ $u->cedula }}</small>
                        </div>
                        <span class="badge rounded-pill px-3 py-2" style="background:#2e7d32">
                            {{ number_format($u->puntos_totales) }} pts
                        </span>
                    </li>
                    @endforeach
                    @if($topUsuarios->isEmpty())
                        <li class="list-group-item text-muted text-center py-4">Sin datos aún</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Registros recientes --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 fw-semibold"><i class="bi bi-clock-history text-primary me-2"></i>Registros recientes</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Fecha</th><th>Usuario</th><th>Material</th><th>Cantidad</th><th>Puntos</th><th>Estación</th>
            </tr></thead>
            <tbody>
            @foreach($registrosRecientes as $r)
            <tr>
                <td class="text-muted small">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $r->usuario->nombre }}</td>
                <td><span class="badge bg-light text-dark border">{{ $r->material->nombre }}</span></td>
                <td>{{ number_format($r->cantidad_kg, 2) }} {{ $r->material->unidad }}</td>
                <td><span class="badge" style="background:#2e7d32">+{{ $r->puntos_obtenidos }}</span></td>
                <td class="text-muted small">{{ $r->estacion->nombre }}</td>
            </tr>
            @endforeach
            @if($registrosRecientes->isEmpty())
                <tr><td colspan="6" class="text-center text-muted py-4">Sin registros aún</td></tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const labels = @json($porMaterial->pluck('nombre'));
const data   = @json($porMaterial->pluck('total_kg'));
const colors = ['#4caf50','#2196f3','#ff9800','#9c27b0','#f44336','#009688'];

new Chart(document.getElementById('chartMateriales'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'kg',
            data,
            backgroundColor: colors.slice(0, labels.length),
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: '#f0f0f0' } } }
    }
});
</script>
@endpush
