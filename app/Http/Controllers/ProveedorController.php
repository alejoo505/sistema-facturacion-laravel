<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\TipoDocumento;
use App\Models\Ciudad;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])->get();
        $tiposDocumento = TipoDocumento::all();
        $ciudades = Ciudad::all();

        return view('proveedores.index', compact('proveedores', 'tiposDocumento', 'ciudades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'No_documento' => 'required|max:20|unique:proveedor,No_documento',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'Nombre' => 'required|max:20',
            'Apellido' => 'required|max:20',
            'Nombre_comercial' => 'required|max:20',
            'direccion' => 'required|max:20',
            'cod_ciudad' => 'required|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|max:15',
        ]);

        Proveedor::create($request->all());
        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado correctamente.');
    }
}