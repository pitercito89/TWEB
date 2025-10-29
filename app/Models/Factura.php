<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $table = 'factura';
    protected $primaryKey = 'id_factura';
    
    protected $fillable = [
        'id_contrato',
        'numero_factura',
        'fecha_emision',
        'monto_total',
        'estado',
        'metodo_pago',
        'fecha_pago'
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_pago' => 'date',
        'monto_total' => 'decimal:2'
    ];

    // Relación con contrato
    public function contrato()
    {
        return $this->belongsTo(ContratoServicio::class, 'id_contrato');
    }

    // Estados disponibles
    public static function getEstados()
    {
        return [
            'pendiente' => 'Pendiente',
            'pagada' => 'Pagada',
            'cancelada' => 'Cancelada',
            'vencida' => 'Vencida'
        ];
    }

    // Métodos de pago disponibles
    public static function getMetodosPago()
    {
        return [
            'efectivo' => 'Efectivo',
            'tarjeta_credito' => 'Tarjeta de Crédito',
            'tarjeta_debito' => 'Tarjeta de Débito',
            'transferencia' => 'Transferencia Bancaria',
            'paypal' => 'PayPal'
        ];
    }
}