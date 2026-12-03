@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-cart-plus me-2"></i>Emitir Nueva Factura de Venta</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('facturas.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label fw-bold">N° Factura</label>
                    <input type="text" name="Nnm_factura" class="form-control" value="{{ $correlativo }}" maxlength="20" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Cliente</label>
                    <select name="cod_cliente" class="form-select" required>
                        <option value="">-- Seleccione Cliente --</option>
                        @foreach($clientes as $c)
                            <option value="{{ $c->Documento }}">{{ $c->Documento }} - {{ $c->Nombres }} {{ $c->Apellidos }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Empleado / Cajero</label>
                    <input type="text" name="Nombre_empleado" class="form-control" maxlength="30" required placeholder="Ej: Carlos Pérez">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Fecha</label>
                    <input type="date" name="Fecha_facturacion" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Forma de Pago</label>
                    <select name="cod_formapago" class="form-select" required>
                        @foreach($formasPago as $fp)
                            <option value="{{ $fp->id_formapago }}">{{ $fp->Descripcion_formapago }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h6 class="fw-bold border-bottom pb-2">Detalle de Artículos</h6>
            <table class="table table-bordered align-middle" id="tablaDetalle">
                <thead class="table-secondary">
                    <tr>
                        <th>Artículo (Stock disponible)</th>
                        <th style="width: 150px;">Precio Unit.</th>
                        <th style="width: 130px;">Cantidad</th>
                        <th style="width: 150px;">Subtotal</th>
                        <th style="width: 60px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="articulos[]" class="form-select select-articulo" required onchange="recalcular()">
                                <option value="" data-precio="0">-- Seleccione Artículo --</option>
                                @foreach($articulos as $art)
                                    <option value="{{ $art->id_articulo }}" data-precio="{{ $art->precio_venta }}" data-stock="{{ $art->stock }}">
                                        {{ $art->descripcion }} (Stock: {{ $art->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" class="form-control precio-unit" readonly value="0"></td>
                        <td><input type="number" name="cantidades[]" class="form-control input-cantidad" min="1" value="1" required onchange="recalcular()" onkeyup="recalcular()"></td>
                        <td><input type="text" class="form-control subtotal-linea" readonly value="0"></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this)"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="btn btn-outline-secondary btn-sm mb-3" onclick="agregarFila()">
                <i class="bi bi-plus-circle me-1"></i>Agregar otro artículo
            </button>

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <table class="table table-sm">
                        <tr>
                            <th>Subtotal:</th>
                            <td class="text-end fw-bold" id="lblSubtotal">S/ 0</td>
                        </tr>
                        <tr>
                            <th>IVA (18%):</th>
                            <td class="text-end fw-bold" id="lblIva">S/ 0</td>
                        </tr>
                        <tr class="table-primary">
                            <th>TOTAL A PAGAR:</th>
                            <td class="text-end fw-bold fs-5" id="lblTotal">S/ 0</td>
                        </tr>
                    </table>
                    <button type="submit" class="btn btn-success w-100 fw-bold">
                        <i class="bi bi-check-circle me-1"></i>Registrar Venta y Emitir Factura
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function agregarFila() {
    const tbody = document.querySelector('#tablaDetalle tbody');
    const nuevaFila = tbody.rows[0].cloneNode(true);
    nuevaFila.querySelector('.select-articulo').selectedIndex = 0;
    nuevaFila.querySelector('.precio-unit').value = '0';
    nuevaFila.querySelector('.input-cantidad').value = '1';
    nuevaFila.querySelector('.subtotal-linea').value = '0';
    tbody.appendChild(nuevaFila);
}

function eliminarFila(btn) {
    const tbody = document.querySelector('#tablaDetalle tbody');
    if (tbody.rows.length > 1) {
        btn.closest('tr').remove();
        recalcular();
    }
}

function recalcular() {
    let subtotalGeneral = 0;
    document.querySelectorAll('#tablaDetalle tbody tr').forEach(fila => {
        const select = fila.querySelector('.select-articulo');
        const opcion = select.options[select.selectedIndex];
        const precio = parseFloat(opcion.getAttribute('data-precio')) || 0;
        const stockMax = parseInt(opcion.getAttribute('data-stock')) || 9999;
        const inputCant = fila.querySelector('.input-cantidad');
        inputCant.max = stockMax;

        const cantidad = parseInt(inputCant.value) || 0;
        const subtotal = precio * cantidad;

        fila.querySelector('.precio-unit').value = precio;
        fila.querySelector('.subtotal-linea').value = subtotal;
        subtotalGeneral += subtotal;
    });

    const iva = Math.round(subtotalGeneral * 0.18);
    const total = subtotalGeneral + iva;

    document.getElementById('lblSubtotal').innerText = 'S/ ' + subtotalGeneral;
    document.getElementById('lblIva').innerText = 'S/ ' + iva;
    document.getElementById('lblTotal').innerText = 'S/ ' + total;
}
</script>
@endpush