<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    /**
     * Muestra la lista de proveedores (Vista de Gestión).
     */
    public function index()
    {
        $proveedores = Proveedor::all();
        // Retorna la vista con la lista y el formulario de gestión.
        return view('catalogos.proveedores', compact('proveedores'));
    }

    /**
     * Almacena un nuevo proveedor (Método GuardarProveedor del Diagrama 10).
     */
    public function store(Request $request)
    {
        $request->validate([
            'rut' => 'required|string|max:20|unique:proveedores,rut',
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            Proveedor::create($request->all());
            // Lógica futura: Integración con LogUsuario si aplica
        });

        return redirect()->route('proveedores.index')->with('success', 'Proveedor agregado con éxito.');
    }

    /**
     * Muestra el formulario para editar un proveedor.
     */
    public function edit(Proveedor $proveedor)
    {
        // En un entorno real, esto devolvería la vista de edición.
        // Aquí redirigimos al index con el proveedor para que sea visible en un modal.
        $proveedores = Proveedor::all();
        return view('catalogos.proveedores', compact('proveedores', 'proveedor'));
    }

    /**
     * Actualiza el proveedor en la base de datos (Método ActualizarProveedor del Diagrama 10).
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validate([
            'rut' => 'required|string|max:20|unique:proveedores,rut,' . $proveedor->id, // Excluye el RUT actual
            'nombre' => 'required|string|max:100',
            // ... otras validaciones
        ]);

        DB::transaction(function () use ($request, $proveedor) {
            $proveedor->update($request->all());
            // Lógica futura: Integración con LogUsuario si aplica
        });

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado con éxito.');
    }

    /**
     * Elimina el proveedor (Método Eliminar del Diagrama 10).
     */
    public function destroy(Proveedor $proveedor)
    {
        // El delete solo debería funcionar si el proveedor no tiene equipos asociados (onDelete('restrict')).
        // El ORM de Laravel maneja esto automáticamente si configuraste bien la migración.
        try {
            $proveedor->delete();
            return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado con éxito.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Manejo de error si hay FKs
            return redirect()->route('proveedores.index')->with('error', 'No se puede eliminar: El proveedor tiene equipos o insumos asociados.');
        }
    }
    
    // Los métodos show() y create() no se usan para un CRUD simple de catálogo.
    public function show(Proveedor $proveedor) { return redirect()->route('proveedores.index'); }
    public function create() { return redirect()->route('proveedores.index'); }
}
