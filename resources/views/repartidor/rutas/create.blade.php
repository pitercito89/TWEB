@extends('layouts.app')

@section('title', 'No Disponible - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Función No Disponible</h1>
        <a href="{{ route('rutas-entrega.index') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            ← Volver
        </a>
    </div>

    <div class="card" style="text-align: center; padding: 60px 20px;">
        <div style="font-size: 5rem; margin-bottom: 20px; opacity: 0.5;">🚫</div>
        <h2 style="color: #2d3748; margin-bottom: 15px;">Función No Disponible</h2>
        <p style="color: #718096; margin-bottom: 25px; font-size: 1.1rem;">
            Los repartidores no pueden crear rutas de entrega.<br>
            Las rutas son asignadas por el administrador del sistema.
        </p>
        <div style="background: #f7fafc; padding: 20px; border-radius: 10px; display: inline-block;">
            <p style="margin: 0; color: #4a5568; font-weight: 600;">¿Qué puedes hacer?</p>
            <ul style="text-align: left; margin: 15px 0 0 0; padding-left: 20px; color: #718096;">
                <li>Ver tus rutas asignadas</li>
                <li>Iniciar rutas planificadas</li>
                <li>Marcar entregas como completadas</li>
                <li>Registrar entregas fallidas con motivo</li>
                <li>Completar rutas con kilometraje</li>
            </ul>
        </div>
        <div style="margin-top: 30px;">
            <a href="{{ route('rutas-entrega.index') }}" 
               style="background: #667eea; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: 600;">
                Ver Mis Rutas
            </a>
        </div>
    </div>
@endsection