<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\TipoDocumento;
use App\Models\Ciudad;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->when($buscar, function ($query, $buscar) {
                $query->where('Documento', 'like', "%{$buscar}%")
                      ->orWhere('Nombres', 'like', "%{$buscar}%")
                      ->orWhere('Apellidos', 'like', "%{$buscar}%");
            })
            ->get();

        $tiposDocumento = TipoDocumento::all();
        $ciudades = Ciudad::all();

        return view('clientes.index', compact('clientes', 'tiposDocumento', 'ciudades', 'buscar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Documento' => 'required|max:15|unique:cliente,Documento',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'Nombres' => 'required|max:30',
            'Apellidos' => 'required|max:30',
            'Direccion' => 'required|max:20',
            'cod_ciudad' => 'required|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'required|max:20',
        ]);

        Cliente::create($request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }
}