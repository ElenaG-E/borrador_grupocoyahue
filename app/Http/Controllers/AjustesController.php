<?php

namespace App\Http\Controllers;

use App\Models\TipoEquipo;
use App\Models\EstadoEquipo;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AjustesController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra la vista principal de Ajustes, listando todos los catálogos.
     */
    public function index(): View
    {
        $this->authorize('viewAny', TipoEquipo::class); // Autoriza con cualquier modelo de catálogo

        $tipos = TipoEquipo::all();
        $estados = EstadoEquipo::all();
        $roles = Rol::all();

        return view('ajustes.index', compact('tipos', 'estados', 'roles'));
    }

    // --- CRUD DE TIPO EQUIPO ---

    public function storeTipo(Request $request): RedirectResponse
    {
        $this->authorize('create', TipoEquipo::class);

        $request->validate(['nombre' => 'required|string|unique:tipos_equipo,nombre']);
        TipoEquipo::create($request->all());

        return back()->with('success', 'Tipo de Equipo agregado.');
    }

    public function updateTipo(Request $request, TipoEquipo $tipo): RedirectResponse
    {
        $this->authorize('update', $tipo);

        $request->validate(['nombre' => 'required|string|unique:tipos_equipo,nombre,' . $tipo->id]);
        $tipo->update($request->all());

        return back()->with('success', 'Tipo de Equipo actualizado.');
    }

    public function destroyTipo(TipoEquipo $tipo): RedirectResponse
    {
        $this->authorize('delete', $tipo);

        try {
            $tipo->delete();
            return back()->with('success', 'Tipo de Equipo eliminado.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar: Hay equipos asociados a este tipo.');
        }
    }

    // --- CRUD DE ESTADO EQUIPO ---

    public function storeEstado(Request $request): RedirectResponse
    {
        $this->authorize('create', EstadoEquipo::class);

        $request->validate(['nombre' => 'required|string|unique:estados_equipo,nombre']);
        EstadoEquipo::create($request->all());

        return back()->with('success', 'Estado de Equipo agregado.');
    }

    public function updateEstado(Request $request, EstadoEquipo $estado): RedirectResponse
    {
        $this->authorize('update', $estado);

        $request->validate(['nombre' => 'required|string|unique:estados_equipo,nombre,' . $estado->id]);
        $estado->update($request->all());

        return back()->with('success', 'Estado de Equipo actualizado.');
    }

    public function destroyEstado(EstadoEquipo $estado): RedirectResponse
    {
        $this->authorize('delete', $estado);

        try {
            $estado->delete();
            return back()->with('error', 'No se puede eliminar: Hay equipos o asignaciones asociadas a este estado.');
        } catch (\Exception $e) {
            return back()->with('error', 'No se puede eliminar: Hay equipos asociados a este estado.');
        }
    }
}
