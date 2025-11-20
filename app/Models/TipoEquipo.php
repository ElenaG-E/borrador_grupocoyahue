<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEquipo extends Model
{
    use HasFactory;

    protected $table = 'tipos_equipo';

    // Atributos clave definidos en la Vista Lógica (pág. 8)
    protected $fillable = ['nombre', 'categoria'];

    /**
     * Relación 1:N: Un tipo de equipo agrupa muchos equipos físicos.
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'tipo_equipo_id');
    }
}
