<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // NECESARIO para gestión de archivos (AWS S3)
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Asumo que ya instalaste la librería para el QR

class DocumentoController extends Controller
{
    /**
     * Almacena un nuevo documento (factura/garantía) y lo asocia a un equipo.
     * Implementa la subida segura a la Capa de Almacenamiento (AWS S3).
     */
    public function store(Request $request)
    {
        // 1. Validación de entradas (Seguridad y Estándares de Codificación Segura)
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'tipo' => 'required|in:Factura,Garantia,Otro', 
            'fecha_documento' => 'required|date',
            // Restricciones de archivo (mimes y max size) para seguridad (TS005)
            'archivo' => 'required|file|mimes:pdf,jpg,png,docx|max:10240', 
            'es_garantia' => 'boolean',
            'fecha_vencimiento_garantia' => 'nullable|date',
            'nombre_archivo' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            
            // 1. Subir el archivo al disco configurado (asume 's3' para AWS)
            $path = $request->file('archivo')->store('documentos', 's3');
            
            // 2. Crear el registro en la base de datos
            Documento::create([
                'equipo_id' => $request->equipo_id,
                'usuario_id' => Auth::id(), // ID del usuario autenticado que sube el archivo
                'nombre_archivo' => $request->nombre_archivo,
                'ruta_archivo' => $path, // Clave de acceso en S3
                'tipo' => $request->tipo,
                'fecha_subida' => now(),
                'cantidad_stock_documento' => $request->cantidad_stock_documento ?? 1,
                'fecha_documento' => $request->fecha_documento,
                'es_garantia' => $request->es_garantia ?? false,
                'fecha_vencimiento_garantia' => $request->fecha_vencimiento_garantia,
            ]);
            
            // Lógica futura: Integrar LogUsuario para la auditoría
        });

        return back()->with('success', 'Documento asociado y subido correctamente.');
    }

    /**
     * Muestra o descarga el documento desde AWS S3.
     */
    public function show(Documento $documento)
    {
        // Se implementaría la validación de acceso (RBAC) antes de la descarga
        
        // Retorna la descarga directa desde el almacenamiento en S3
        return Storage::disk('s3')->download($documento->ruta_archivo, $documento->nombre_archivo);
    }

    /**
     * Elimina el registro del documento y el archivo de S3.
     */
    public function destroy(Documento $documento)
    {
        DB::transaction(function () use ($documento) {
            
            // 1. Eliminar el archivo de AWS S3 (si existe)
            // Se usa el disco 's3' configurado en Laravel (Vista de Despliegue)
            Storage::disk('s3')->delete($documento->ruta_archivo);
            
            // 2. Eliminar el registro de la base de datos
            $documento->delete();
        });
        
        return back()->with('success', 'Documento eliminado correctamente.');
    }
}
