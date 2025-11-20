<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogUsuario extends Model
{
    use HasFactory;

    protected $table = 'logs_usuario';

    // Deshabilitamos el timestamp por defecto de Laravel, ya que 'fecha_accion' es el log
    public $timestamps = false;

    // Atributos clave: id_usuario, acción, tabla_afectada, registro_afectado, fecha_accion
    protected $fillable = [
        'id_usuario',
        'id_roles', // Rol del usuario al momento de la acción (para auditoría)
        'accion',
        'tabla_afectada',
        'registro_afectado', // ID del registro afectado (ej: ID del equipo)
        'fecha_accion',
    ];

    /**
     * Relación N:1: El log fue generado por un usuario.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }
    
    /**
     * Relación N:1: Permite ver el rol que tenía el usuario al momento de la acción.
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_roles');
    }
}
