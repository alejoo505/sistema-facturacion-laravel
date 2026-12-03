@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Panel de Consultas e Indicadores</h4>
    <a href="{{ route('facturas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Nueva Venta
    </a>
</div>

<!-- Tarjetas Resumen -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">Ventas Totales</div>
                <h3 class="fw-bold mb-0">S/ {{ number_format($totalVentas, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">IVA Recaudado (18%)</div>
                <h3 class="fw-bold mb-0">S/ {{ number_format($totalIva, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-dark text-white">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">Clientes Registrados</div>
                <h3 class="fw-bold mb-0">{{ $totalClientes }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-secondary text-white">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">Proveedores Activos</div>
                <h3 class="fw-bold mb-0">{{ $totalProveedores }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Consulta de Facturas por Fecha -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-search me-2"></i>Consulta de Facturas Emitidas</h6>
                <form action="{{ route('consultas.index') }}" method="GET" class="d-flex gap-2">
                    <input type="date" name="fecha" class="form-control form-control-sm" value="{{ $fechaInicio }}">
                    <button type="submit" class="btn btn-sm btn-primary">Filtrar</button>
                    @if($fechaInicio)
                        <a href="{{ route('consultas.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
                    @endif
                </form>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>N° Factura</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Forma Pago</th>
                            <th class="text-end">IVA</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($facturasFiltradas as $fac)
                            <tr>
                                <td class="fw-bold">{{ $fac->Nnm_factura }}</td>
                                <td>{{ $fac->Fecha_facturacion }}</td>
                                <td>{{ $fac->cliente->Nombres ?? '' }} {{ $fac->cliente->Apellidos ?? $fac->cod_cliente }}</td>
                                <td>{{ $fac->formaPago->Descripcion_formapago ?? '-' }}</td>
                                <td class="text-end">S/ {{ number_format($fac->IVA, 2) }}</td>
                                <td class="text-end fw-bold text-success">S/ {{ number_format($fac->total_factura, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No se encontraron facturas para la consulta.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alerta de Stock Crítico -->
    <div class="col-md-4">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="bi bi-exclamation-circle me-2"></i>Artículos con Stock Crítico (&le; 5)
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($stockCritico as $art)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $art->descripcion }}</span>
                            <span class="badge bg-danger rounded-pill">{{ $art->stock }} unid.</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Todos los artículos tienen stock óptimo.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection