<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\DetalleFactura;
use App\Models\Articulo;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::with('articulo')->get();
        $facturas = Factura::with('detalles.articulo')->get();

        return view('devoluciones.index', compact('devoluciones', 'facturas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cod_detallefactura' => 'required|exists:factura,Nnm_factura',
            'cod_detallearticulo' => 'required|exists:articulo,id_articulo',
            'Motivo' => 'required|max:15',
            'Fecha_devolucion' => 'required|max:10',
            'cantidad' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $detalle = DetalleFactura::where('cod_factura', $request->cod_detallefactura)
                    ->where('cod_articulo', $request->cod_detallearticulo)
                    ->first();

                if (!$detalle) {
                    throw new \Exception('El artículo seleccionado no pertenece a la factura indicada.');
                }

                $yaDevuelto = Devolucion::where('cod_detallefactura', $request->cod_detallefactura)
                    ->where('cod_detallearticulo', $request->cod_detallearticulo)
                    ->sum('cantidad');

                if (($yaDevuelto + $request->cantidad) > $detalle->cantidad) {
                    throw new \Exception("La cantidad a devolver supera lo facturado (Facturado: {$detalle->cantidad}, Ya devuelto: {$yaDevuelto}).");
                }

                Devolucion::create($request->all());

                Articulo::where('id_articulo', $request->cod_detallearticulo)
                    ->increment('stock', $request->cantidad);
            });

            return redirect()->route('devoluciones.index')
                ->with('success', 'Devolución registrada y unidades reingresadas al stock.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}