<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanAlimentario extends Model
{
    use HasFactory;

    protected $table = 'planalimentario';
    protected $primaryKey = 'id_plan';
    
    // Agrega esto para deshabilitar los timestamps automáticos
    public $timestamps = false;
    
    protected $fillable = [
        'nombre_plan',
        'descripcion',
        'duracion_dias',
        'tiempos_comida_dia',
        'costo',
        'calorias_totales',
        'activo',
        'fecha_creacion' // Agrega esta columna
    ];

    protected $casts = [
        'costo' => 'decimal:2',
        'calorias_totales' => 'integer',
        'duracion_dias' => 'integer',
        'tiempos_comida_dia' => 'integer',
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime'
    ];

    // Relación con recetas a través de PlanReceta
    public function recetas()
    {
        return $this->hasMany(PlanReceta::class, 'id_plan');
    }

    // Relación con contratos
    public function contratos()
    {
        return $this->hasMany(ContratoServicio::class, 'id_plan');
    }

    // Tipos de duración disponibles
    public static function getDuraciones()
    {
        return [
            15 => '15 días',
            30 => '30 días'
        ];
    }

    // Tiempos de comida disponibles
    public static function getTiemposComida()
    {
        return [
            3 => '3 tiempos (Desayuno, Almuerzo, Cena)',
            4 => '4 tiempos (Desayuno, Almuerzo, Merienda, Cena)',
            5 => '5 tiempos (Desayuno, Media Mañana, Almuerzo, Merienda, Cena)',
            6 => '6 tiempos (Desayuno, Media Mañana, Almuerzo, Merienda, Cena, Post Cena)'
        ];
    }

    // Scope para planes activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Calcular total de calorías del plan
    public function calcularCaloriasTotales()
    {
        return $this->recetas->sum(function($planReceta) {
            return $planReceta->receta->calorias * $planReceta->porciones;
        });
    }

    // Devuelve los días de la semana para generarlos en formularios
    public static function getDiasSemana()
    {
        return [
            'Lunes',
            'Martes',
            'Miércoles',
            'Jueves',
            'Viernes',
            'Sábado',
            'Domingo'
        ];
    }
}