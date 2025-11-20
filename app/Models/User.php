<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    // El modelo Usuario en el informe usa 'nombre' y añade FK rol_id y estado [cite: 118]
    protected $fillable = [
        'rol_id', // Necesario para RBAC 
        'nombre', // Columna real en DB [cite: 118]
        'email',
        'password',
        'estado', // Estado del usuario (Activo/Inactivo) [cite: 118]
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // --- RELACIONES PARA EL SISTEMA COYAHUE (Vista Lógica pág. 7-9) ---

    /**
     * Relación N:1: Un usuario pertenece a un rol (RBAC) [cite: 756]
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /**
     * Relación 1:N: Un usuario puede realizar múltiples asignaciones [cite: 759]
     */
    public function asignaciones(): HasMany
    {
        // Nota: Asignación tiene usuario_asignado_id y rol_id
        return $this->hasMany(Asignacion::class, 'usuario_asignado_id');
    }

    /**
     * Relación 1:N: Un usuario puede realizar múltiples movimientos [cite: 758]
     */
    public function movimientos(): HasMany
    {
        return $this->hasMany(Movimiento::class, 'usuario_id');
    }

    /**
     * Relación 1:N: Un usuario puede subir múltiples documentos [cite: 757]
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'usuario_id');
    }

    /**
     * Relación 1:N: Un usuario genera múltiples logs de usuario (Auditoría) [cite: 761]
     */
    public function logsUsuario(): HasMany
    {
        return $this->hasMany(LogUsuario::class, 'id_usuario');
    }
    
    /**
     * Relación 1:N: Un usuario genera múltiples logs de equipo (Auditoría) [cite: 760]
     */
    public function logsEquipo(): HasMany
    {
        return $this->hasMany(LogEquipo::class, 'id_usuario');
    }
}
