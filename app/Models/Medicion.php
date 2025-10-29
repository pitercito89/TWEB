<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicion extends Model
{
    use HasFactory;

    protected $table = 'medicion';
    protected $primaryKey = 'id_medicion';
    
    // Deshabilitar timestamps de Laravel ya que usas fecha_creacion
    public $timestamps = false;
    
    protected $fillable = [
        'id_paciente',
        'id_consulta',
        'fecha_medicion',
        'peso',
        'altura',
        'imc',
        'masa_muscular',
        'masa_grasa',
        'circunferencia_cintura',
        'observaciones',
        'tipo_medicion',
        'fecha_creacion'
    ];

    protected $casts = [
        'fecha_medicion' => 'date',
        'fecha_creacion' => 'datetime',
        'peso' => 'decimal:2',
        'altura' => 'decimal:2',
        'imc' => 'decimal:2',
        'masa_muscular' => 'decimal:2',
        'masa_grasa' => 'decimal:2',
        'circunferencia_cintura' => 'decimal:2'
    ];

    // Relación con el paciente
    public function paciente()
    {
        return $this->belongsTo(User::class, 'id_paciente');
    }

    // Relación con la consulta
    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta');
    }

    // Calcular IMC automáticamente
    public function calcularIMC()
    {
        if ($this->peso && $this->altura && $this->altura > 0) {
            return round($this->peso / ($this->altura * $this->altura), 2);
        }
        return null;
    }

    // Obtener clasificación del IMC
    public function getClasificacionIMCAttribute()
    {
        if (!$this->imc) return null;

        if ($this->imc < 18.5) return 'Bajo peso';
        if ($this->imc < 25) return 'Normal';
        if ($this->imc < 30) return 'Sobrepeso';
        if ($this->imc < 35) return 'Obesidad grado I';
        if ($this->imc < 40) return 'Obesidad grado II';
        return 'Obesidad grado III';
    }

    // Accessor para formatear la altura en metros - CORREGIDO
    public function getAlturaFormateadaAttribute()
    {
        return $this->altura && $this->altura > 0 ? 
            number_format((float) $this->altura, 2) . ' m' : 'N/A';
    }

    // Accessor para formatear el peso - CORREGIDO
    public function getPesoFormateadoAttribute()
    {
        return $this->peso && $this->peso > 0 ? 
            number_format((float) $this->peso, 1) . ' kg' : 'N/A';
    }

    // Accessor para formatear masa grasa
    public function getMasaGrasaFormateadaAttribute()
    {
        return $this->masa_grasa && $this->masa_grasa > 0 ? 
            number_format((float) $this->masa_grasa, 1) . '%' : 'N/A';
    }

    // Accessor para formatear circunferencia cintura
    public function getCinturaFormateadaAttribute()
    {
        return $this->circunferencia_cintura && $this->circunferencia_cintura > 0 ? 
            number_format((float) $this->circunferencia_cintura, 1) . ' cm' : 'N/A';
    }

    // Accessor para formatear masa muscular
    public function getMasaMuscularFormateadaAttribute()
    {
        return $this->masa_muscular && $this->masa_muscular > 0 ? 
            number_format((float) $this->masa_muscular, 1) . ' kg' : 'N/A';
    }
    // Tipos de mediciones disponibles en el sistema
    public static function getTiposMedicion()
    {
        return [
            'Peso',
            'Altura',
            'IMC',
            'Masa Muscular',
            'Masa Grasa',
            'Circunferencia de Cintura',
            'Presión Arterial'
        ];
    }

}