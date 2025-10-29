<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    
    protected $fillable = [
        'nombre_servicio',
        'descripcion',
        'costo',
        'duracion_dias',
        'activo'
    ];

    protected $casts = [
        'costo' => 'decimal:2',
        'duracion_dias' => 'integer',
        'activo' => 'boolean'
    ];

    // Relación con contratos
    public function contratos()
    {
        return $this->hasMany(ContratoServicio::class, 'id_servicio');
    }

    // Scope para servicios activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}