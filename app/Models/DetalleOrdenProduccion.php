<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleOrdenProduccion extends Model
{
    use HasFactory;

    protected $table = 'detalleordenproduccion';
    public $timestamps = false;
    protected $primaryKey = 'id_detalle_orden';
    
    protected $fillable = [
        'id_orden',
        'id_receta',
        'cantidad',
        'completado'
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'completado' => 'boolean'
    ];

    // Relación con orden
    public function orden()
    {
        return $this->belongsTo(OrdenProduccion::class, 'id_orden');
    }

    // Relación con receta
    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }
}