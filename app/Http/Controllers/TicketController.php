<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra la vista de gestión de Tickets y Alertas.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Ticket::class);

        // Obtiene tickets y alertas activas, incluyendo el equipo relacionado
        $tickets = Ticket::with('equipo', 'usuarioReporta')
                         ->whereNotIn('estado', ['Cerrado'])
                         ->orderBy('prioridad', 'desc')
                         ->get();
        $equipos = Equipo::all(['id', 'numero_serie']);

        return view('soporte.tickets_y_alertas', compact('tickets', 'equipos'));
    }

    /**
     * Registra un nuevo Ticket o Alerta.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Ticket::class);

        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'descripcion' => 'required|string',
            'prioridad' => 'required|in:Baja,Media,Alta,Critica',
            'tipo_alerta' => 'required|in:SOPORTE,VENCIMIENTO_GARANTIA,STOCK_MINIMO',
            'fecha_vencimiento' => 'nullable|date',
        ]);
        
        DB::transaction(function () use ($request) {
            $ticket = Ticket::create([
                'equipo_id' => $request->equipo_id,
                'descripcion' => $request->descripcion,
                'estado' => 'Abierto', // Estado inicial
                'prioridad' => $request->prioridad,
                'usuario_reporta_id' => Auth::id(),
                'fecha_ticket' => now(),
                'tipo_alerta' => $request->tipo_alerta,
                'fecha_vencimiento' => $request->fecha_vencimiento,
                'es_notificacion' => ($request->tipo_alerta !== 'SOPORTE'),
            ]);
            
            // ✅ Auditoría
            LogUsuario::create([
                'id_usuario' => Auth::id(),
                'accion' => 'CREACION_TICKET',
                'tabla_afectada' => 'tickets',
                'registro_afectado' => $ticket->id,
                'fecha_accion' => now(),
            ]);
        });

        return redirect()->route('tickets.index')->with('success', 'Ticket/Alerta registrada correctamente.');
    }
    
    /**
     * Marca un Ticket o Alerta como Cerrado.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        $request->validate(['estado' => 'required|in:Cerrado,En Proceso']);

        DB::transaction(function () use ($request, $ticket) {
            $ticket->update(['estado' => $request->estado]);
            
            // ✅ Auditoría
            LogUsuario::create([
                'id_usuario' => Auth::id(),
                'accion' => 'ACTUALIZACION_TICKET',
                'tabla_afectada' => 'tickets',
                'registro_afectado' => $ticket->id,
                'fecha_accion' => now(),
            ]);
        });

        return redirect()->route('tickets.index')->with('success', 'Ticket/Alerta marcado como ' . $request->estado . '.');
    }
}
