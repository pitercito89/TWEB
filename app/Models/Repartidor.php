<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repartidor extends Model
{
    use HasFactory;

    protected $table = 'repartidor';
    protected $primaryKey = 'id_repartidor';
    
    protected $fillable = [
        'id_usuario',
        'vehiculo',
        'telefono_contacto',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    // Relación con usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Relación con rutas
    public function rutas()
    {
        return $this->hasMany(RutaEntrega::class, 'id_repartidor');
    }

    // Scope para repartidores activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}