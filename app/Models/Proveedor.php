<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    // Atributos clave definidos en la Vista Lógica (pág. 8)
    protected $fillable = [
        'rut',
        'nombre',
        'telefono',
        'correo',
        'direccion'
    ];

    /**
     * Relación 1:N: Un proveedor suministra muchos equipos.
     */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class, 'proveedor_id');
    }

    /**
     * Relación 1:N: Un proveedor suministra muchos insumos (stock consumible).
     */
    public function insumos(): HasMany
    {
        return $this->hasMany(Insumo::class, 'proveedor_id');
    }
}
