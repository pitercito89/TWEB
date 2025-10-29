<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    protected $table = 'receta';
    protected $primaryKey = 'id_receta';
    
    // Deshabilitar timestamps
    public $timestamps = true;
    
    protected $fillable = [
        'nombre_receta',
        'descripcion',
        'ingredientes',
        'preparacion',
        'calorias',
        'proteinas',
        'carbohidratos',
        'grasas',
        'tipo_comida',
        'tiempo_preparacion',
        'activa'
    ];

    protected $casts = [
        'calorias' => 'integer',
        'proteinas' => 'decimal:2',
        'carbohidratos' => 'decimal:2',
        'grasas' => 'decimal:2',
        'tiempo_preparacion' => 'integer',
        'activa' => 'boolean'
    ];

    // Scope para recetas activas
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }

    // Tipos de comida disponibles
    public static function getTiposComida()
    {
        return [
            'desayuno' => 'Desayuno',
            'almuerzo' => 'Almuerzo',
            'cena' => 'Cena',
            'merienda' => 'Merienda',
            'snack' => 'Snack',
            'postre' => 'Postre'
        ];
    }
    // Agregar al modelo Receta existente
    public function planes()
    {
        return $this->hasMany(PlanReceta::class, 'id_receta');
    }
}