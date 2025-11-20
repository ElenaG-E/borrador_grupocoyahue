<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Proveedor;
use App\Models\LogUsuario; // Para auditoría
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InsumoController extends Controller
{
    use AuthorizesRequests;

    /**
     * Muestra la lista de insumos (Vista de Stock) con filtros.
     */
    public function index(): View
    {
        // 🛡️ Autorización
        $this->authorize('viewAny', Insumo::class);

        // Obtiene todos los insumos con su proveedor, ordenados por stock
        $insumos = Insumo::with('proveedor')->orderBy('stock_actual', 'asc')->paginate(15);
        $proveedores = Proveedor::all();

        return view('stock.insumos', compact('insumos', 'proveedores'));
    }

    /**
     * Almacena un nuevo insumo y su stock inicial.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Insumo::class);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'sku' => 'required|string|max:50|unique:insumos,sku',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'proveedor_id' => 'nullable|exists:proveedores,id',
        ]);

        DB::transaction(function () use ($request) {
            $insumo = Insumo::create($request->all());
            
            // ✅ Auditoría
            LogUsuario::create([
                'id_usuario' => Auth::id(),
                'accion' => 'REGISTRO_INSUMO',
                'tabla_afectada' => 'insumos',
                'registro_afectado' => $insumo->id,
                'fecha_accion' => now(),
            ]);
        });

        return redirect()->route('insumos.index')->with('success', 'Insumo registrado con stock inicial.');
    }
    
    /**
     * Proceso para aumentar o reducir stock (ENTRADA / SALIDA).
     * Esta es la lógica operativa clave del inventario de insumos.
     */
    public function updateStock(Request $request, Insumo $insumo): RedirectResponse
    {
        $this->authorize('update', $insumo);

        $request->validate([
            'cantidad' => 'required|integer|min:1',
            'operacion' => 'required|in:entrada,salida',
        ]);
        
        DB::transaction(function () use ($request, $insumo) {
            $cantidad = $request->cantidad;
            $accion = '';
            
            if ($request->operacion === 'entrada') {
                $insumo->stock_actual += $cantidad;
                $accion = 'ENTRADA_STOCK';
            } else { // Salida
                if ($insumo->stock_actual < $cantidad) {
                     // No se usa alert() en el backend, se lanza una excepción
                     throw new \Exception('Stock insuficiente para registrar la salida.'); 
                }
                $insumo->stock_actual -= $cantidad;
                $accion = 'SALIDA_STOCK';
            }
            
            $insumo->save();
            
            // ✅ Auditoría
            LogUsuario::create([
                'id_usuario' => Auth::id(),
                'accion' => $accion,
                'tabla_afectada' => 'insumos',
                'registro_afectado' => $insumo->id,
                'fecha_accion' => now(),
            ]);
        });
        
        return back()->with('success', 'Operación de stock completada.');
    }

    // Los métodos update (metadatos) y destroy (eliminar) se dejan como en la versión anterior.
}
