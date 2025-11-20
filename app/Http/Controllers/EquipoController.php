<?php

namespace App\Http\Controllers;

use App\Models\LogUsuario;
use App\Models\LogEquipo;
use App\Models\User;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    /**
     * Muestra la vista principal de la Auditoría con opciones de filtrado.
     */
    public function index()
    {
        // Obtener la lista de usuarios para los filtros
        $usuarios = User::all();
        
        // Retorna la vista principal de auditoría
        // Nota: La lógica de consulta de logs se hace en las rutas showUserLogs y showEquipoLogs
        return view('auditoria.index', compact('usuarios'));
    }

    /**
     * Consulta y muestra los logs de usuario filtrados (Clase LogUsuario).
     * Esto cubre la auditoría de acciones del sistema.
     */
    public function showUserLogs(Request $request)
    {
        // Consulta base, incluye el usuario y el rol asociado al log
        $query = LogUsuario::with(['usuario', 'rol'])->orderBy('fecha_accion', 'desc');
        
        // --- Aplicar Filtros (Basado en el informe) ---
        if ($request->has('user_id') && $request->user_id) {
            $query->where('id_usuario', $request->user_id);
        }
        
        // Filtro por tipo de acción (ej: REGISTRO, UPDATE, DELETE)
        if ($request->has('accion') && $request->accion) {
            $query->where('accion', 'like', '%' . $request->accion . '%');
        }

        // Simula la paginación para evitar sobrecargar el sistema con muchos logs
        $logs = $query->paginate(50); 
        
        // Retorna una vista parcial o completa para mostrar los resultados
        return view('auditoria.logs_usuario_partial', compact('logs'));
    }

    /**
     * Consulta y muestra los logs de equipo filtrados (Clase LogEquipo).
     * Esto cubre la auditoría de cambios de estado del activo.
     */
    public function showEquipoLogs(Request $request)
    {
        // Consulta base, incluye el equipo y el usuario que realizó el cambio
        $query = LogEquipo::with(['equipo', 'usuario'])->orderBy('fecha_accion', 'desc');
        
        // --- Aplicar Filtros ---
        if ($request->has('equipo_id') && $request->equipo_id) {
            $query->where('id_equipo', $request->equipo_id);
        }
        
        // Filtro por tipo de acción (ej: CAMBIO_ESTADO, ASIGNACION, BAJA)
        if ($request->has('accion') && $request->accion) {
            $query->where('accion', 'like', '%' . $request->accion . '%');
        }

        $logs = $query->paginate(50);
        
        // Retorna una vista parcial o completa para mostrar los resultados
        return view('auditoria.logs_equipo_partial', compact('logs'));
    }
}
