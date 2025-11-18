<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Cliente;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    public function __construct()
    {
        // Estos middlewares son opcionales, si aún no quieres usar permisos puedes comentarlos
        // $this->middleware('permission:mascotas.index')->only('index');
        // $this->middleware('permission:mascotas.create')->only(['create', 'store']);
        // $this->middleware('permission:mascotas.edit')->only(['edit', 'update']);
        // $this->middleware('permission:mascotas.delete')->only('destroy');
    }

    /**
     * Listar mascotas
     */
    public function index()
    {
        // Trae las mascotas con su cliente (dueño)
        $mascotas = Mascota::with('cliente')->paginate(10);

        return view('mascotas.index', compact('mascotas'));
    }

    /**
     * Mostrar formulario de crear
     */
    public function create()
    {
        // 👉 AQUÍ cargamos los clientes para el <select>
        $clientes = Cliente::orderBy('nombre')->get();

        return view('mascotas.create', compact('clientes'));
    }

    /**
     * Guardar una nueva mascota
     */
    public function store(Request $request)
    {
        // Validar datos
        $data = $request->validate([
            'cliente_id'       => 'required|exists:clientes,id',
            'nombre'           => 'required|string|max:255',
            'especie'          => 'required|string|max:255',
            'raza'             => 'nullable|string|max:255',
            'sexo'             => 'nullable|string|max:1',
            'fecha_nacimiento' => 'nullable|date',
            'notas'            => 'nullable|string',
        ]);

        // Crear mascota
        Mascota::create($data);

        return redirect()
            ->route('mascotas.index')
            ->with('success', 'Mascota creada correctamente');
    }

    /**
     * Ver detalle de una mascota
     */
    public function show(Mascota $mascota)
    {
        return view('mascotas.show', compact('mascota'));
    }

    /**
     * Formulario de edición
     */
    public function edit(Mascota $mascota)
    {
        $clientes = Cliente::orderBy('nombre')->get();

        return view('mascotas.edit', compact('mascota', 'clientes'));
    }

    /**
     * Actualizar mascota
     */
    public function update(Request $request, Mascota $mascota)
    {
        $data = $request->validate([
            'cliente_id'       => 'required|exists:clientes,id',
            'nombre'           => 'required|string|max:255',
            'especie'          => 'required|string|max:255',
            'raza'             => 'nullable|string|max:255',
            'sexo'             => 'nullable|string|max:1',
            'fecha_nacimiento' => 'nullable|date',
            'notas'            => 'nullable|string',
        ]);

        $mascota->update($data);

        return redirect()
            ->route('mascotas.index')
            ->with('success', 'Mascota actualizada correctamente');
    }

    /**
     * Eliminar mascota
     */
    public function destroy(Mascota $mascota)
    {
        $mascota->delete();

        return redirect()
            ->route('mascotas.index')
            ->with('success', 'Mascota eliminada correctamente');
    }
}
