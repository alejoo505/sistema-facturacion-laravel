<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\DetalleFactura;
use App\Models\Cliente;
use App\Models\Articulo;
use App\Models\FormaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::with(['cliente', 'formaPago', 'detalles.articulo'])
            ->orderBy('Fecha_facturacion', 'desc')
            ->get();

        return view('facturas.index', compact('facturas'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $formasPago = FormaPago::all();
        $articulos = Articulo::where('stock', '>', 0)->get();
        $correlativo = 'FAC-' . str_pad(Factura::count() + 1, 5, '0', STR_PAD_LEFT);

        return view('facturas.create', compact('clientes', 'formasPago', 'articulos', 'correlativo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nnm_factura' => 'required|max:20|unique:factura,Nnm_factura',
            'cod_cliente' => 'required|exists:cliente,Documento',
            'Nombre_empleado' => 'required|max:30',
            'Fecha_facturacion' => 'required|max:15',
            'cod_formapago' => 'required|exists:forma_de_pago,id_formapago',
            'articulos' => 'required|array|min:1',
            'cantidades' => 'required|array|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $subtotalGeneral = 0;
                $itemsProcesados = [];

                foreach ($request->articulos as $index => $idArticulo) {
                    $cantidad = (int) $request->cantidades[$index];
                    if ($cantidad <= 0) continue;

                    $articulo = Articulo::lockForUpdate()->findOrFail($idArticulo);

                    if ($articulo->stock < $cantidad) {
                        throw new \Exception("Stock insuficiente para el artículo: {$articulo->descripcion} (Disponible: {$articulo->stock}).");
                    }

                    $totalLinea = $articulo->precio_venta * $cantidad;
                    $subtotalGeneral += $totalLinea;

                    $itemsProcesados[] = [
                        'articulo' => $articulo,
                        'cantidad' => $cantidad,
                        'total' => $totalLinea,
                    ];
                }

                if (empty($itemsProcesados)) {
                    throw new \Exception("Debe agregar al menos un artículo válido a la factura.");
                }

                $iva = round($subtotalGeneral * 0.18);
                $totalFactura = $subtotalGeneral + $iva;

                $factura = Factura::create([
                    'Nnm_factura' => $request->Nnm_factura,
                    'cod_cliente' => $request->cod_cliente,
                    'Nombre_empleado' => $request->Nombre_empleado,
                    'Fecha_facturacion' => $request->Fecha_facturacion,
                    'cod_formapago' => $request->cod_formapago,
                    'total_factura' => $totalFactura,
                    'IVA' => $iva,
                ]);

                foreach ($itemsProcesados as $item) {
                    DetalleFactura::create([
                        'cod_factura' => $factura->Nnm_factura,
                        'cod_articulo' => $item['articulo']->id_articulo,
                        'cantidad' => $item['cantidad'],
                        'total' => $item['total'],
                    ]);

                    $item['articulo']->decrement('stock', $item['cantidad']);
                }
            });

            return redirect()->route('facturas.index')
                ->with('success', 'Factura generada exitosamente y stock actualizado.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}