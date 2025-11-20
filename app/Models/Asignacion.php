<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    use HasFactory;

    protected $table = 'asignaciones';

    // Atributos clave: equipo_id, usuario_asignado_id, fecha_asignación, motivo, fecha_fin, rol_id
    protected $fillable = [
        'equipo_id',
        'usuario_asignado_id',
        'fecha_asignacion',
        'motivo',
        'fecha_fin',
        'rol_id', // Rol al momento de la asignación (Auditoría)
    ];
    
    // Las fechas deben ser tratadas como objetos de Carbon para facilitar su manipulación
    protected $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    /**
     * Relación N:1: La asignación pertenece a un Equipo específico.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    /**
     * Relación N:1: El equipo está asignado a un Usuario.
     */
    public function usuario(): BelongsTo
    {
        // Se conecta a la tabla 'users' a través de la clave foránea 'usuario_asignado_id'
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    /**
     * Relación N:1: Permite saber con qué Rol se asignó el equipo.
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }
}
