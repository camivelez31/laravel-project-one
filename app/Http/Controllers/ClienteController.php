<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Mostrar lista de clientes
    public function index()
{
    $clientes = \App\Models\Cliente::orderBy('id','desc')->paginate(10);
    return view('clientes.index', compact('clientes'));
}


    // Mostrar formulario de nuevo cliente
    public function create()
    {
        return view('clientes.create');
    }

    // Guardar cliente nuevo
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'   => ['required', 'max:100'],
            'telefono' => ['nullable', 'max:20'],
            'email'    => ['nullable', 'email', 'max:150'],
            'direccion'=> ['nullable', 'max:200'],
        ]);

        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('message', ['title' => 'Cliente creado con éxito', 'type' => 'success']);
    }

    // Mostrar formulario de edición
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    // Actualizar cliente
    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre'   => ['required', 'max:100'],
            'telefono' => ['nullable', 'max:20'],
            'email'    => ['nullable', 'email', 'max:150'],
            'direccion'=> ['nullable', 'max:200'],
        ]);

        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('message', ['title' => 'Cliente actualizado', 'type' => 'success']);
    }

    // Eliminar cliente
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('message', ['title' => 'Cliente eliminado', 'type' => 'success']);
    }



}
