<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'roles';

    // Atributos clave definidos en la Vista Lógica (pág. 8)
    protected $fillable = ['nombre'];

    /**
     * Relación 1:N: Un rol agrupa muchos usuarios (RBAC).
     */
    public function users(): HasMany
    {
        // Se conecta a la tabla 'users' a través de la clave foránea 'rol_id'
        return $this->hasMany(User::class, 'rol_id');
    }

    /**
     * Relación 1:N: El rol se almacena en la tabla LogUsuario al momento de la acción (Auditoría).
     */
    public function logsUsuario(): HasMany
    {
        // Se conecta a la tabla 'logs_usuario' a través de la clave foránea 'id_roles'
        return $this->hasMany(LogUsuario::class, 'id_roles');
    }
}
