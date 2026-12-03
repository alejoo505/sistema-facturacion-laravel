<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\TipoArticulo;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index()
    {
        $articulos = Articulo::with(['tipoArticulo', 'proveedor'])->get();
        $tiposArticulo = TipoArticulo::all();
        $proveedores = Proveedor::all();

        return view('articulos.index', compact('articulos', 'tiposArticulo', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|max:30',
            'precio_venta' => 'required|integer|min:1',
            'precio_costo' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'cod_tipo_articulo' => 'required|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|exists:proveedor,No_documento',
            'fecha_ingreso' => 'required|max:15',
        ]);

        Articulo::create($request->all());
        return redirect()->route('articulos.index')->with('success', 'Artículo registrado en inventario.');
    }

    public function actualizarStock(Request $request, $id)
    {
        $request->validate([
            'cantidad_ingreso' => 'required|integer|min:1',
        ]);

        $articulo = Articulo::findOrFail($id);
        $articulo->stock += $request->cantidad_ingreso;
        $articulo->save();

        return redirect()->route('articulos.index')
            ->with('success', "Stock actualizado para {$articulo->descripcion}. Nuevo stock: {$articulo->stock}");
    }
}