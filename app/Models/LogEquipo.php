<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogEquipo extends Model
{
    use HasFactory;

    protected $table = 'logs_equipo';

    // Deshabilitamos el timestamp por defecto de Laravel, ya que 'fecha_acción' es el log
    public $timestamps = false; 

    // Atributos clave: id_usuario, id_equipo, acción, fecha_acción
    protected $fillable = [
        'id_usuario',
        'id_equipo',
        'accion',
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
     * Relación N:1: El log afecta a un equipo.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'id_equipo');
    }
}
