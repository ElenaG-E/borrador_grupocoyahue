<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Proveedor;
use App\Models\TipoEquipo;
use App\Models\EstadoEquipo;
use App\Models\LogEquipo; // Para futura integración de Auditoría
use App\Models\LogUsuario; // Para futura integración de Auditoría
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para transacciones seguras
use Illuminate\Support\Facades\Auth; // Para obtener el usuario autenticado

class EquipoController extends Controller
{
    /**
     * Muestra la lista de equipos (Vista Inventario) e incluye catálogos para filtros.
     * Corresponde a la operación consultarEquipo() de la Vista Lógica.
     */
    public function index()
    {
        // Obtener todos los equipos con sus relaciones (eager loading)
        $equipos = Equipo::with(['proveedor', 'tipoEquipo', 'estadoEquipo'])->get();

        // Obtener catálogos para los selects del formulario/filtros
        $proveedores = Proveedor::all();
        $tiposEquipo = TipoEquipo::all();
        $estadosEquipo = EstadoEquipo::all();

        // Retorna la vista con los datos necesarios (resources/views/equipos/index.blade.php)
        return view('equipos.index', compact('equipos', 'proveedores', 'tiposEquipo', 'estadosEquipo'));
    }

    /**
     * Muestra el formulario para crear un nuevo equipo.
     * En este diseño, se usa la vista index.blade.php con un formulario flotante.
     */
    public function create()
    {
        // Simplemente redirigimos al index para que el formulario se muestre
        return $this->index(); 
    }

    /**
     * Almacena un nuevo equipo en la base de datos (Método registrarEquipo()).
     */
    public function store(Request $request)
    {
        // 1. Validar la entrada de datos (Seguridad - OWASP)
        $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'numero_serie' => 'required|unique:equipos,numero_serie|string|max:100',
            'fecha_compra' => 'required|date',
            'proveedor_id' => 'required|exists:proveedores,id',
            'tipo_equipo_id' => 'required|exists:tipos_equipo,id',
            'estado_equipo_id' => 'required|exists:estados_equipo,id',
            'precio' => 'nullable|numeric|min:0',
            'sucursal_ubicacion' => 'nullable|string|max:150',
        ]);

        // 2. Transacción Segura (Si algo falla, no se guarda nada)
        DB::transaction(function () use ($request) {
            
            // Lógica de registrarEquipo()
            $equipo = Equipo::create($request->all());

            // --- FUTURA INTEGRACIÓN: LOG DE AUDITORÍA ---
            /*
            LogUsuario::create([
                'id_usuario' => Auth::id(), 
                'accion' => 'REGISTRO',
                'tabla_afectada' => 'equipos',
                'registro_afectado' => $equipo->id,
                'fecha_accion' => now(),
            ]);
            */
            // --- FIN INTEGRACIÓN LOG ---
        });

        return redirect()->route('equipos.index')->with('success', 'Equipo registrado con éxito.');
    }
    
    /**
     * Muestra los detalles de un equipo (Método consultarEquipo()).
     * Usado por la ruta GET /equipos/{equipo}
     */
    public function show(Equipo $equipo)
    {
        // Retorna la vista de detalles del equipo
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Muestra el formulario para editar un equipo.
     * Usado por la ruta GET /equipos/{equipo}/edit
     */
    public function edit(Equipo $equipo)
    {
        // Obtener catálogos para el formulario de edición
        $proveedores = Proveedor::all();
        $tiposEquipo = TipoEquipo::all();
        $estadosEquipo = EstadoEquipo::all();

        return view('equipos.edit', compact('equipo', 'proveedores', 'tiposEquipo', 'estadosEquipo'));
    }

    /**
     * Actualiza el equipo en la base de datos (Método actualizarEquipo()).
     * Usado por la ruta PUT/PATCH /equipos/{equipo}
     */
    public function update(Request $request, Equipo $equipo)
    {
        // 1. Validar la entrada de datos (Asegura que el serial no se repita con OTRO equipo)
        $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'numero_serie' => 'required|unique:equipos,numero_serie,' . $equipo->id . '|max:100',
            'precio' => 'nullable|numeric|min:0',
            // ... otras validaciones
        ]);

        DB::transaction(function () use ($request, $equipo) {
            // Lógica de actualizarEquipo()
            $equipo->update($request->all());

            // Lógica futura: Aquí se registraría el log de la acción (LogEquipo/LogUsuario)
        });

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado con éxito.');
    }

    /**
     * Elimina el equipo o lo marca como De Baja (Método darDeBaja()).
     * Usado por la ruta DELETE /equipos/{equipo}
     */
    public function destroy(Equipo $equipo)
    {
        // El informe sugiere dar de baja o marcar como obsoleto, no borrar permanentemente.
        
        $estadoDeBaja = EstadoEquipo::where('nombre', 'De Baja')->first();

        if ($estadoDeBaja) {
            // Actualizamos el estado a 'De Baja'
            $equipo->estado_equipo_id = $estadoDeBaja->id;
            $equipo->save();
            $message = 'Equipo marcado como "De Baja" correctamente.';
        } else {
            // Fallback: Si no existe el estado, se borra permanentemente (no recomendado para auditoría)
            $equipo->delete();
            $message = 'Equipo eliminado permanentemente.';
        }
        
        // Lógica futura: Aquí se registraría el log de la acción (LogEquipo/LogUsuario)

        return redirect()->route('equipos.index')->with('success', $message);
    }
}
