<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarioEntrega extends Model
{
    use HasFactory;

    protected $table = 'calendarioentrega';
    protected $primaryKey = 'id_calendario';
    
    protected $fillable = [
        'id_contrato',
        'fecha_entrega',
        'direccion_entrega',
        'latitud',
        'longitud',
        'estado',
        'recibido'
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'recibido' => 'boolean'
    ];

    // Relación con contrato
    public function contrato()
    {
        return $this->belongsTo(ContratoServicio::class, 'id_contrato');
    }

    // Relación con paquetes
    public function paquete()
    {
        return $this->hasOne(Paquete::class, 'id_calendario');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'programada' => 'Programada',
            'en_ruta' => 'En Ruta',
            'entregada' => 'Entregada',
            'cancelada' => 'Cancelada'
        ];
    }
    // En app/Models/CalendarioEntrega.php
    public function scopeDelPaciente($query, $pacienteId)
    {
        return $query->whereHas('contrato', function($q) use ($pacienteId) {
            $q->where('id_paciente', $pacienteId);
        });
    }
}