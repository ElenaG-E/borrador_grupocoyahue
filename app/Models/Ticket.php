<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    // Atributos clave: equipo_id, fecha_ticket, descripción, estado, prioridad, usuario_reporta
    protected $fillable = [
        'equipo_id',
        'fecha_ticket',
        'descripcion',
        'estado',
        'prioridad',
        'usuario_reporta_id', // Asumo que es una FK a la tabla users
        
        // --- ADICIÓN PARA NOTIFICACIONES / ALERTAS ---
        'tipo_alerta',        // NUEVO: Ej: 'SOPORTE', 'VENCIMIENTO_GARANTIA', 'STOCK_MINIMO'
        'fecha_vencimiento',  // NUEVO: Fecha importante a alertar
        'es_notificacion',    // NUEVO: Booleano para diferenciar un ticket de una alerta
    ];

    /**
     * Relación N:1: El ticket está asociado a un equipo.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    /**
     * Relación N:1: El ticket fue reportado por un usuario (opcional).
     */
    public function reporta(): BelongsTo
    {
        // Asume la columna 'usuario_reporta_id' en la migración
        return $this->belongsTo(User::class, 'usuario_reporta_id');
    }
}
