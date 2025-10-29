<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Consulta extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'consulta';
    protected $primaryKey = 'id_consulta';
    
    protected $fillable = [
        'id_paciente',
        'id_nutricionista',
        'tipo_consulta',
        'fecha_consulta',
        'hora_consulta',
        'diagnostico',
        'recomendaciones',
        'antecedentes_clinicos',
        'habitos_alimenticios',
        'objetivos'
    ];
    protected $casts = [
        'fecha_consulta' => 'datetime', // convierte automáticamente a Carbon
    ];

    public function getFechaHoraAttribute()
    {
         // Concatenar solo si hora_consulta existe
        if ($this->hora_consulta) {
            return Carbon::parse($this->fecha_consulta->format('Y-m-d') . ' ' . $this->hora_consulta);
        }
        return $this->fecha_consulta;
    }

    // Relación con el paciente
    public function paciente()
    {
        return $this->belongsTo(User::class, 'id_paciente', 'id');
    }

    // Relación con el nutricionista
    public function nutricionista()
    {
        return $this->belongsTo(User::class, 'id_nutricionista', 'id');
    }

    // Relación con mediciones
    public function mediciones()
    {
        return $this->hasMany(Medicion::class, 'id_consulta');
    }

    // Tipos de consulta disponibles
    public static function getTiposConsulta()
    {
        return [
            'inicial' => 'Consulta Inicial',
            'seguimiento' => 'Consulta de Seguimiento',
            'control' => 'Control de Progreso',
            'emergencia' => 'Consulta de Emergencia'
        ];
    }
}