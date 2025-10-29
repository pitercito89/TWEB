<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoServicio extends Model
{
    use HasFactory;

    protected $table = 'contratoservicio';
    protected $primaryKey = 'id_contrato';
    
    protected $fillable = [
        'id_paciente',
        'id_nutricionista',
        'id_servicio',
        'id_plan',
        'fecha_inicio',
        'fecha_fin',
        'estado'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];

    // Relación con paciente
    public function paciente()
    {
        return $this->belongsTo(User::class, 'id_paciente');
    }

    // Relación con nutricionista
    public function nutricionista()
    {
        return $this->belongsTo(User::class, 'id_nutricionista');
    }

    // Relación con servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio');
    }

    // Relación con plan alimentario
    public function plan()
    {
        return $this->belongsTo(PlanAlimentario::class, 'id_plan');
    }

    // Relación con calendario de entregas
    public function calendarioEntregas()
    {
        return $this->hasMany(CalendarioEntrega::class, 'id_contrato');
    }

    // Relación con facturas
    public function facturas()
    {
        return $this->hasMany(Factura::class, 'id_contrato');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'activo' => 'Activo',
            'completado' => 'Completado',
            'cancelado' => 'Cancelado',
            'suspendido' => 'Suspendido'
        ];
    }

    // Verificar si el contrato está activo
    public function estaActivo()
    {
        return $this->estado === 'activo' && $this->fecha_fin >= now();
    }

    // Calcular días restantes
    public function diasRestantes()
    {
        return now()->diffInDays($this->fecha_fin, false);
    }
}