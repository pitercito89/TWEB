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
        <div style="font-size: 5rem; margin-bottom: 20px; opacity: 0.5;">✏️</div>
        <h2 style="color: #2d3748; margin-bottom: 15px;">Edición No Disponible</h2>
        <p style="color: #718096; margin-bottom: 25px; font-size: 1.1rem;">
            Los repartidores no pueden editar rutas de entrega.<br>
            Solo pueden trabajar con las rutas asignadas por el administrador.
        </p>
        <div style="background: #f7fafc; padding: 20px; border-radius: 10px; display: inline-block;">
            <p style="margin: 0; color: #4a5568; font-weight: 600;">Acciones disponibles:</p>
            <ul style="text-align: left; margin: 15px 0 0 0; padding-left: 20px; color: #718096;">
                <li>Ver detalles de la ruta</li>
                <li>Iniciar la ruta cuando esté planificada</li>
                <li>Actualizar estado de cada entrega</li>
                <li>Registrar observaciones de entregas fallidas</li>
                <li>Completar la ruta con información del recorrido</li>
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