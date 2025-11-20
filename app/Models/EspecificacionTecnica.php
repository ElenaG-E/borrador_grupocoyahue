<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    // Atributos clave: equipo_id, nombre_archivo, ruta_archivo, tipo, fecha_subida
    protected $fillable = [
        'equipo_id',
        'usuario_id', // El usuario que subió el documento
        'nombre_archivo',
        'ruta_archivo', // Almacenado en Amazon S3 según el diagrama de despliegue
        'tipo',
        'fecha_subida',
    ];

    /**
     * Relación N:1: El documento está asociado a un equipo.
     */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }

    /**
     * Relación N:1: El documento fue subido por un usuario.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
