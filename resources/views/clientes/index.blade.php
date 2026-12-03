@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-people me-2 text-primary"></i>Gestión de Clientes</h4>

<div class="row g-4">
    <!-- Formulario de Registro -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-person-plus me-2"></i>Registrar Nuevo Cliente
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tipo de Documento</label>
                        <select name="cod_tipo_documento" class="form-select form-select-sm" required>
                            @foreach($tiposDocumento as $td)
                                <option value="{{ $td->id_tipo_documento }}">{{ $td->Descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">N° Documento</label>
                        <input type="text" name="Documento" class="form-control form-control-sm" maxlength="15" required placeholder="Ej: 71234567">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Nombres</label>
                        <input type="text" name="Nombres" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Apellidos</label>
                        <input type="text" name="Apellidos" class="form-control form-control-sm" maxlength="30" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Dirección (máx. 20 car.)</label>
                        <input type="text" name="Direccion" class="form-control form-control-sm" maxlength="20" required>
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
                        <input type="text" name="Telefono" class="form-control form-control-sm" maxlength="20" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                        <i class="bi bi-save me-1"></i>Guardar Cliente
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Buscador y Listado -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Listado de Clientes</h6>
                <form action="{{ route('clientes.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="buscar" class="form-control form-control-sm" placeholder="Buscar DNI o nombre..." value="{{ $buscar ?? '' }}">
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
                    @if(!empty($buscar))
                        <a href="{{ route('clientes.index') }}" class="btn btn-sm btn-outline-secondary">Todos</a>
                    @endif
                </form>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Documento</th>
                            <th>Nombres y Apellidos</th>
                            <th>Dirección</th>
                            <th>Ciudad</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $cli)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $cli->tipoDocumento->Descripcion ?? '' }}</span>
                                    <strong>{{ $cli->Documento }}</strong>
                                </td>
                                <td>{{ $cli->Nombres }} {{ $cli->Apellidos }}</td>
                                <td>{{ $cli->Direccion }}</td>
                                <td>{{ $cli->ciudad->Nombre_ciudad ?? '-' }}</td>
                                <td>{{ $cli->Telefono }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No hay clientes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection