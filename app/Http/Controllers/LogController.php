<?php

namespace App\Http\Controllers;

use App\Models\LogUsuario;
use App\Models\LogEquipo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AuditoriaController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra la vista principal de la Auditoría con opciones de filtrado.
     */
    public function index(): View
    {
        $this->authorize('viewAny', LogUsuario::class); // Autorización general

        // Obtener la lista de usuarios para los filtros
        $usuarios = User::all();
        
        return view('auditoria.index', compact('usuarios'));
    }

    /**
     * Consulta y muestra los logs de usuario filtrados (Clase LogUsuario).
     * Auditoría de acciones del sistema.
     */
    public function showUserLogs(Request $request): View
    {
        $this->authorize('viewAny', LogUsuario::class);
        
        $query = LogUsuario::with(['usuario', 'rol'])->orderBy('fecha_accion', 'desc');
        
        if ($request->has('user_id') && $request->user_id) {
            $query->where('id_usuario', $request->user_id);
        }
        
        // Pagina los resultados para evitar sobrecargar el sistema
        $logs = $query->paginate(50); 
        
        return view('auditoria.logs_usuario_partial', compact('logs'));
    }

    /**
     * Consulta y muestra los logs de equipo filtrados (Clase LogEquipo).
     * Historial de cambios de estado del activo.
     */
    public function showEquipoLogs(Request $request): View
    {
        $this->authorize('viewAny', LogEquipo::class);

        $query = LogEquipo::with(['equipo', 'usuario'])->orderBy('fecha_accion', 'desc');
        
        if ($request->has('equipo_id') && $request->equipo_id) {
            $query->where('id_equipo', $request->equipo_id);
        }
        
        $logs = $query->paginate(50);
        
        return view('auditoria.logs_equipo_partial', compact('logs'));
    }
}
