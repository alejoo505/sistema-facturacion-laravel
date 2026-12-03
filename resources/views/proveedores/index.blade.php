@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-truck me-2 text-primary"></i>Gestión de Proveedores</h4>

<div class="row g-4">
    <!-- Formulario de Registro -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-building-add me-2"></i>Registrar Proveedor
            </div>
            <div class="card-body">
                <form action="{{ route('proveedores.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tipo de Documento</label>
                        <select name="cod_tipo_documento" class="form-select form-select-sm" required>
                            @foreach($tiposDocumento as $td)
                                <option value="{{ $td->id_tipo_documento }}" {{ $td->Descripcion == 'RUC' ? 'selected' : '' }}>
                                    {{ $td->Descripcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">N° Documento (RUC/DNI)</label>
                        <input type="text" name="No_documento" class="form-control form-control-sm" maxlength="20" required placeholder="Ej: 20456789012">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nombre Comercial (máx. 20)</label>
                        <input type="text" name="Nombre_comercial" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Nombre Contacto</label>
                            <input type="text" name="Nombre" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Apellido Contacto</label>
                            <input type="text" name="Apellido" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Dirección (máx. 20 car.)</label>
                        <input type="text" name="direccion" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Ciudad</label>
                        <select name="cod_ciudad" class="form-select form-select-sm" required>
                            @foreach($ciudades as $c)
                                <option value="{{ $c->Codigo_ciudad }}">{{ $c->Nombre_ciudad }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Teléfono</label>
                        <input type="text" name="Telefono" class="form-control form-control-sm" maxlength="15" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Proveedor
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de Proveedores -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Listado de Proveedores Registrados</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Documento</th>
                            <th>Nombre Comercial</th>
                            <th>Contacto</th>
                            <th>Ciudad</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proveedores as $prov)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $prov->tipoDocumento->Descripcion ?? '' }}</span>
                                    <strong>{{ $prov->No_documento }}</strong>
                                </td>
                                <td class="fw-bold text-primary">{{ $prov->Nombre_comercial }}</td>
                                <td>{{ $prov->Nombre }} {{ $prov->Apellido }}</td>
                                <td>{{ $prov->ciudad->Nombre_ciudad ?? '-' }}</td>
                                <td>{{ $prov->Telefono }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No hay proveedores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection