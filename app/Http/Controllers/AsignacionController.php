<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Equipo;
use App\Models\User;
use App\Models\EstadoEquipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AsignacionController extends Controller
{
    /**
     * Muestra la vista de gestión de asignaciones.
     * Corresponde a la operación Gestionar asignaciones del Diagrama 7.
     */
    public function index()
    {
        // Obtener todas las asignaciones activas (sin fecha_fin)
        $asignaciones = Asignacion::with(['equipo.estadoEquipo', 'usuario'])
                                ->whereNull('fecha_fin')
                                ->get();
        
        // Datos para el formulario de asignación
        $equiposDisponibles = Equipo::whereHas('estadoEquipo', function($query) {
            $query->where('nombre', 'Disponible');
        })->get();
        $usuarios = User::where('estado', 'Activo')->get();

        return view('logistica.asignaciones', compact('asignaciones', 'equiposDisponibles', 'usuarios'));
    }

    /**
     * Registra una nueva asignación de equipo (Método asignarEquipo()).
     */
    public function store(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id|unique:asignaciones,equipo_id,NULL,id,fecha_fin,NULL', // Asegura que no esté ya asignado
            'usuario_asignado_id' => 'required|exists:users,id',
            'motivo' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            
            // 1. Crear el registro de asignación
            $asignacion = Asignacion::create([
                'equipo_id' => $request->equipo_id,
                'usuario_asignado_id' => $request->usuario_asignado_id,
                'fecha_asignacion' => now(),
                'motivo' => $request->motivo,
                // rol_id se podría obtener del usuario autenticado si fuera necesario
            ]);

            // 2. Actualizar el estado del equipo a "Asignado"
            $equipo = Equipo::find($request->equipo_id);
            $estadoAsignado = EstadoEquipo::where('nombre', 'Asignado')->first();

            if ($equipo && $estadoAsignado) {
                $equipo->estado_equipo_id = $estadoAsignado->id;
                $equipo->save();
            }
            
            // 3. Lógica futura: Registrar Movimiento
        });

        return redirect()->route('asignaciones.index')->with('success', 'Equipo asignado con éxito.');
    }

    /**
     * Finaliza la asignación y devuelve el equipo (Método finalizarAsignación()).
     */
    public function destroy(Asignacion $asignacion)
    {
        DB::transaction(function () use ($asignacion) {
            
            // 1. Marcar la asignación como finalizada
            $asignacion->fecha_fin = now();
            $asignacion->save();

            // 2. Actualizar el estado del equipo a "Disponible"
            $equipo = $asignacion->equipo;
            $estadoDisponible = EstadoEquipo::where('nombre', 'Disponible')->first();

            if ($equipo && $estadoDisponible) {
                $equipo->estado_equipo_id = $estadoDisponible->id;
                $equipo->save();
            }
            
            // 3. Lógica futura: Registrar Movimiento
        });

        return redirect()->route('asignaciones.index')->with('success', 'Asignación finalizada. Equipo devuelto a inventario.');
    }
}
