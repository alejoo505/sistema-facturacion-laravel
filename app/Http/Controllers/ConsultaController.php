<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $totalVentas = Factura::sum('total_factura');
        $totalIva = Factura::sum('IVA');
        $stockCritico = Articulo::where('stock', '<=', 5)->get();
        $totalClientes = Cliente::count();
        $totalProveedores = Proveedor::count();

        $fechaInicio = $request->input('fecha');
        $facturasFiltradas = Factura::with(['cliente', 'formaPago'])
            ->when($fechaInicio, fn($q) => $q->where('Fecha_facturacion', $fechaInicio))
            ->get();

        return view('consultas.index', compact(
            'totalVentas', 'totalIva', 'stockCritico',
            'totalClientes', 'totalProveedores', 'facturasFiltradas', 'fechaInicio'
        ));
    }
}