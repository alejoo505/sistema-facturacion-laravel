@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-boxes me-2 text-primary"></i>Control de Artículos e Inventario</h4>

<div class="row g-4">
    <!-- Registro de Nuevo Artículo -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-plus-square me-2"></i>Registrar Artículo
            </div>
            <div class="card-body">
                <form action="{{ route('articulos.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Descripción (máx. 30 car.)</label>
                        <input type="text" name="descripcion" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Categoría / Tipo Artículo</label>
                        <select name="cod_tipo_articulo" class="form-select form-select-sm" required>
                            @foreach($tiposArticulo as $ta)
                                <option value="{{ $ta->id_tipoarticulo }}">{{ $ta->descripcion_articulo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Proveedor</label>
                        <select name="cod_proveedor" class="form-select form-select-sm" required>
                            <option value="">-- Seleccione Proveedor --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->No_documento }}">{{ $prov->Nombre_comercial }} ({{ $prov->No_documento }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Precio Costo (S/)</label>
                            <input type="number" name="precio_costo" class="form-control form-control-sm" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Precio Venta (S/)</label>
                            <input type="number" name="precio_venta" class="form-control form-control-sm" min="1" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Stock Inicial</label>
                            <input type="number" name="stock" class="form-control form-control-sm" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Fecha Ingreso</label>
                            <input type="date" name="fecha_ingreso" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Artículo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de Artículos y Actualización de Stock -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Inventario Actual en Almacén</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Artículo</th>
                            <th>Categoría</th>
                            <th>P. Venta</th>
                            <th>Stock Actual</th>
                            <th style="width: 190px;">Ingresar Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articulos as $art)
                            <tr>
                                <td>{{ $art->id_articulo }}</td>
                                <td>
                                    <strong>{{ $art->descripcion }}</strong><br>
                                    <small class="text-muted">Prov: {{ $art->proveedor->Nombre_comercial ?? $art->cod_proveedor }}</small>
                                </td>
                                <td>{{ $art->tipoArticulo->descripcion_articulo ?? '-' }}</td>
                                <td>S/ {{ number_format($art->precio_venta, 2) }}</td>
                                <td>
                                    <span class="badge {{ $art->stock <= 5 ? 'bg-danger' : 'bg-success' }} fs-6">
                                        {{ $art->stock }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('articulos.stock', $art->id_articulo) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <input type="number" name="cantidad_ingreso" class="form-control form-control-sm" min="1" placeholder="+Cant." required>
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Sumar al inventario">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Aún no hay artículos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection