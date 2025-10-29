<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenProduccion extends Model
{
    use HasFactory;
    protected $table = 'ordenproduccion'; // Nombre exacto de tu tabla
    public $timestamps = false;
    protected $primaryKey = 'id_orden';
    
    protected $fillable = [
        'fecha_produccion',
        'fecha_entrega',
        'id_encargado_cocina',
        'estado'
    ];

    protected $casts = [
        'fecha_produccion' => 'date',
        'fecha_entrega' => 'date',
    ];

    // Relación con el encargado de cocina
    public function encargado()
    {
        return $this->belongsTo(User::class, 'id_encargado_cocina');
    }

    // Relación con los detalles de la orden
    public function detalles()
    {
        return $this->hasMany(DetalleOrdenProduccion::class, 'id_orden');
    }

    // Relación con paquetes
    public function paquetes()
    {
        return $this->hasMany(Paquete::class, 'id_orden');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'Pendiente' => 'Pendiente',
            'En Proceso' => 'En Proceso',
            'Completada' => 'Completada',
            'Cancelada' => 'Cancelada'
        ];
    }
}