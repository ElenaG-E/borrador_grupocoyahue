<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EstadoEquipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Muestra el resumen operativo del sistema (Diagrama 6).
     */
    public function index()
    {
        // 1. Obtener los IDs de Estados Requeridos (Si no existen, se asume 0)
        $estadoDisponible = EstadoEquipo::where('nombre', 'Disponible')->first();
        $estadoMantenimiento = EstadoEquipo::where('nombre', 'En Mantención')->first();
        $estadoDeBaja = EstadoEquipo::where('nombre', 'De Baja')->first();

        $idDisponible = $estadoDisponible ? $estadoDisponible->id : 0;
        $idMantenimiento = $estadoMantenimiento ? $estadoMantenimiento->id : 0;
        $idDeBaja = $estadoDeBaja ? $estadoDeBaja->id : 0;

        // 2. Cálculo de Métricas Clave (Tarjetas de la Imagen 3)
        $totalEquipos = Equipo::count();
        $equiposDisponibles = Equipo::where('estado_equipo_id', $idDisponible)->count();
        $equiposEnMantenimiento = Equipo::where('estado_equipo_id', $idMantenimiento)->count();
        $equiposDeBaja = Equipo::where('estado_equipo_id', $idDeBaja)->count();

        // 3. Cálculo de la Distribución por Tipo de Equipo (Gráfico Circular)
        $distribucionPorTipo = DB::table('equipos')
            ->select('tipos_equipo.nombre', DB::raw('count(*) as count'))
            ->join('tipos_equipo', 'equipos.tipo_equipo_id', '=', 'tipos_equipo.id')
            ->groupBy('tipos_equipo.nombre')
            ->get();
            
        // 4. Equipos Recientemente Agregados (Lista de la Imagen 3)
        $equiposRecientes = Equipo::orderBy('created_at', 'desc')->take(5)->get();

        // 5. Retorna la vista con todas las métricas
        return view('dashboard.index', compact(
            'totalEquipos',
            'equiposDisponibles',
            'equiposEnMantenimiento',
            'equiposDeBaja',
            'distribucionPorTipo',
            'equiposRecientes'
        ));
    }
}
