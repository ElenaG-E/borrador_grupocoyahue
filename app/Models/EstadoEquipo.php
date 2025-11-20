<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoEquipo extends Model
{
    use HasFactory;

    protected $table = 'estados_equipo';

    // Atributos clave definidos en la Vista Lógica (pág. 8)
    protected $fillable = ['nombre'];

    /**
     * Relación 1:N: Un estado puede estar presente en muchos equipos.
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'estado_equipo_id');
    }
}
