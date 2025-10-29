<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email', 
        'password',
        'rol',
        'telefono',
        'fecha_nacimiento',
        'direccion', // Agregar estos campos
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Métodos para verificar roles
    public function isAdmin()
    {
        return $this->rol === 'admin';
    }

    public function isNutricionista()
    {
        return $this->rol === 'nutricionista';
    }

    public function isPaciente()
    {
        return $this->rol === 'paciente';
    }

    public function isEncargadoCocina()
    {
        return $this->rol === 'encargado_cocina';
    }

    public function isRepartidor()
    {
        return $this->rol === 'repartidor';
    }
    public function consultasComoPaciente()
    {
    return $this->hasMany(Consulta::class, 'id_paciente', 'id');
    }
    public function consultasComoNutricionista()
    {
    return $this->hasMany(Consulta::class, 'id_nutricionista', 'id');
    }

    public function mediciones()
    {
        return $this->hasMany(Medicion::class, 'id_paciente', 'id');
    }

    public function scopePacientes($query)
    {
        return $query->where('rol', 'paciente');
    }

    public function scopeNutricionistas($query)
    {
        return $query->where('rol', 'nutricionista');
    }

    // Relación con contratos como paciente
    public function contratosComoPaciente()
    {
        return $this->hasMany(ContratoServicio::class, 'id_paciente');
    }

    // Relación con contratos como nutricionista
    public function contratosComoNutricionista()
    {
        return $this->hasMany(ContratoServicio::class, 'id_nutricionista');
    }

    // Relación como repartidor
    public function repartidor()
    {
        return $this->hasOne(Repartidor::class, 'id_usuario');
    }

    // Relación como encargado de cocina (en órdenes de producción)
    public function ordenesProduccion()
    {
        return $this->hasMany(OrdenProduccion::class, 'id_encargado_cocina');
    }
    // En app/Models/User.php, agrega estas relaciones:

    public function contratosActivos()
    {
        return $this->hasMany(ContratoServicio::class, 'id_paciente')
            ->where('estado', 'Activo');
    }

    public function proximasCitas()
    {
        return $this->hasMany(Consulta::class, 'id_paciente')
            ->where('fecha_consulta', '>=', now()->format('Y-m-d'))
            ->orderBy('fecha_consulta')
            ->orderBy('hora_consulta');
    }
    
}