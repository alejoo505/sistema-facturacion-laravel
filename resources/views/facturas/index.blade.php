@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Historial de Facturas Emitidas</h4>
    <a href="{{ route('facturas.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Emitir Nueva Factura
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Factura</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Cajero</th>
                    <th>Forma Pago</th>
                    <th class="text-end">IVA (18%)</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($facturas as $fac)
                    <tr>
                        <td class="fw-bold text-primary">{{ $fac->Nnm_factura }}</td>
                        <td>{{ $fac->Fecha_facturacion }}</td>
                        <td>{{ $fac->cliente->Nombres ?? '' }} {{ $fac->cliente->Apellidos ?? $fac->cod_cliente }}</td>
                        <td>{{ $fac->Nombre_empleado }}</td>
                        <td>{{ $fac->formaPago->Descripcion_formapago ?? '-' }}</td>
                        <td class="text-end">S/ {{ number_format($fac->IVA, 2) }}</td>
                        <td class="text-end fw-bold">S/ {{ number_format($fac->total_factura, 2) }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalDetalle{{ $loop->index }}">
                                <i class="bi bi-eye"></i> Ver
                            </button>

                            <!-- Modal de Detalle de Factura -->
                            <div class="modal fade text-start" id="modalDetalle{{ $loop->index }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h6 class="modal-title fw-bold">Detalle de Factura {{ $fac->Nnm_factura }}</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-1"><strong>Cliente:</strong> {{ $fac->cliente->Nombres ?? '' }} {{ $fac->cliente->Apellidos ?? $fac->cod_cliente }}</p>
                                            <p class="mb-3"><strong>Fecha:</strong> {{ $fac->Fecha_facturacion }} | <strong>Atendido por:</strong> {{ $fac->Nombre_empleado }}</p>
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Artículo</th>
                                                        <th class="text-center">Cant.</th>
                                                        <th class="text-end">Total Línea</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($fac->detalles as $det)
                                                        <tr>
                                                            <td>{{ $det->articulo->descripcion ?? 'ID '.$det->cod_articulo }}</td>
                                                            <td class="text-center">{{ $det->cantidad }}</td>
                                                            <td class="text-end">S/ {{ number_format($det->total, 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div class="text-end">
                                                <div><strong>IVA:</strong> S/ {{ number_format($fac->IVA, 2) }}</div>
                                                <div class="fs-5 fw-bold text-success">Total: S/ {{ number_format($fac->total_factura, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Aún no se han emitido facturas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection