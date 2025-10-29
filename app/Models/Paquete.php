<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paquete extends Model
{
    use HasFactory;

    protected $table = 'paquete';
    protected $primaryKey = 'id_paquete';
    
    protected $fillable = [
        'id_orden',
        'id_calendario',
        'numero_identificacion',
        'estado',
        'observaciones'
    ];

    // Relación con orden
    public function orden()
    {
        return $this->belongsTo(OrdenProduccion::class, 'id_orden');
    }

    // Relación con calendario de entrega
    public function calendarioEntrega()
    {
        return $this->belongsTo(CalendarioEntrega::class, 'id_calendario');
    }

    // Relación con detalles de ruta
    public function detallesRuta()
    {
        return $this->hasMany(DetalleRutaEntrega::class, 'id_paquete');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'preparado' => 'Preparado',
            'en_ruta' => 'En Ruta',
            'entregado' => 'Entregado',
            'devuelto' => 'Devuelto'
        ];
    }
}