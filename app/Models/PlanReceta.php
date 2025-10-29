<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanReceta extends Model
{
    use HasFactory;

    protected $table = 'planreceta';
    protected $primaryKey = 'id_plan_receta';
    
    // Agrega esto para deshabilitar los timestamps automáticos
    public $timestamps = false;
    
    protected $fillable = [
        'id_plan',
        'id_receta',
        'tiempo_comida',
        'dia_semana',
        'porciones'
    ];

    protected $casts = [
        'dia_semana' => 'integer',
        'porciones' => 'integer'
    ];

    // Relación con el plan
    public function plan()
    {
        return $this->belongsTo(PlanAlimentario::class, 'id_plan');
    }

    // Relación con la receta
    public function receta()
    {
        return $this->belongsTo(Receta::class, 'id_receta');
    }

    // Tiempos de comida disponibles
    public static function getTiemposComida()
    {
        return [
            'desayuno' => 'Desayuno',
            'media_manana' => 'Media Mañana',
            'almuerzo' => 'Almuerzo',
            'merienda' => 'Merienda',
            'cena' => 'Cena',
            'post_cena' => 'Post Cena'
        ];
    }

    // Días de la semana
    public static function getDiasSemana()
    {
        return [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sábado',
            7 => 'Domingo'
        ];
    }
}