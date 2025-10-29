<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RutaEntrega extends Model
{
    use HasFactory;

    protected $table = 'rutaentrega';
    protected $primaryKey = 'id_ruta';
    
    protected $fillable = [
        'id_repartidor',
        'fecha_entrega',
        'estado',
        'hora_inicio',
        'hora_fin',
        'kilometros_recorridos',
        'observaciones'
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
        'hora_inicio' => 'datetime',
        'hora_fin' => 'datetime',
        'kilometros_recorridos' => 'decimal:2'
    ];

    // Relación con repartidor
    public function repartidor()
    {
        return $this->belongsTo(Repartidor::class, 'id_repartidor');
    }

    // Relación con detalles de ruta
    public function detalles()
    {
        return $this->hasMany(DetalleRutaEntrega::class, 'id_ruta');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'planificada' => 'Planificada',
            'en_proceso' => 'En Proceso',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada'
        ];
    }
}