<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimiento extends Model
{
    use HasFactory;

    protected $table = 'movimientos';

    // Atributos clave: equipo_id, usuario_id, tipo_movimiento, fecha_movimiento, comentario
    protected $fillable = [
        'equipo_id',
        'usuario_id',
        'tipo_movimiento', // Ej: 'TRASLADO', 'REPARACIÓN', 'BAJA'
        'ubicacion_anterior', // Campo para historial (Sucursal anterior)
        'ubicacion_nueva',    // Campo para historial (Sucursal actual)
        'fecha_movimiento',
        'comentario',
    ];
    
    // Las fechas deben ser tratadas como objetos de Carbon para facilitar su manipulación
    protected $casts = [
        'fecha_movimiento' => 'datetime',
    ];

    /**
     * Relación N:1: El movimiento afecta a un equipo.
     */
    public function equipo(): BelongsTo
    {
        // Se conecta al Equipo que fue movido
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    /**
     * Relación N:1: El usuario que realiza el registro del movimiento.
     */
    public function usuario(): BelongsTo
    {
        // Se conecta al Usuario que realizó o registró la acción
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
