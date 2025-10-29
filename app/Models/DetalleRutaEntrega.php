<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleRutaEntrega extends Model
{
    use HasFactory;

    protected $table = 'detallerutaentrega';
    protected $primaryKey = 'id_detalle_ruta';
    
    protected $fillable = [
        'id_ruta',
        'id_paquete',
        'orden_entrega',
        'estado_entrega',
        'hora_entrega',
        'firma_recipiente',
        'evidencia_entrega',
        'observaciones'
    ];

    protected $casts = [
        'orden_entrega' => 'integer',
        'hora_entrega' => 'datetime'
    ];

    // Relación con ruta
    public function ruta()
    {
        return $this->belongsTo(RutaEntrega::class, 'id_ruta');
    }

    // Relación con paquete
    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'id_paquete');
    }

    // Estados de entrega disponibles
    public static function getEstadosEntrega()
    {
        return [
            'pendiente' => 'Pendiente',
            'entregado' => 'Entregado',
            'fallido' => 'Fallido',
            'reprogramado' => 'Reprogramado'
        ];
    }
}