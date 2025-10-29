@extends('layouts.app')

@section('title', 'Dashboard - CareCenter')

@section('content')
    <!-- Estadísticas Rápidas -->
    <div class="dashboard-cards">
        @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
        <!-- Card de Recetas (Nueva) -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #c6f6d5; color: #38a169;">🍽️</div>
                <div>
                    <h3>Total Recetas</h3>
                    <p>Recetas en el sistema</p>
                </div>
            </div>
            <div class="card-stats">{{ \App\Models\Receta::count() }}</div>
            <a href="{{ route('recetas.index') }}" class="card-link">Gestionar recetas →</a>
        </div>

        <!-- Card de Recetas Activas -->
        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #bee3f8; color: #3182ce;">✅</div>
                <div>
                    <h3>Recetas Activas</h3>
                    <p>Recetas disponibles</p>
                </div>
            </div>
            <div class="card-stats">{{ \App\Models\Receta::where('activa', true)->count() }}</div>
            <a href="{{ route('recetas.index') }}?activa=1" class="card-link">Ver activas →</a>
        </div>
        @endif

        @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-patients">👥</div>
                <div>
                    <h3>Pacientes Activos</h3>
                    <p>Total de pacientes en el sistema</p>
                </div>
            </div>
            <div class="card-stats">{{ \App\Models\User::where('rol', 'paciente')->count() }}</div>
            <a href="{{ route('pacientes.index') }}" class="card-link">Ver todos →</a>
        </div>
        @endif

        @if(auth()->user()->isNutricionista() || auth()->user()->isAdmin())
        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-nutrition">📋</div>
                <div>
                    <h3>Consultas del Día</h3>
                    <p>Consultas programadas para hoy</p>
                </div>
            </div>
            <div class="card-stats">0</div>
            <a href="/consultas" class="card-link">Ver consultas →</a>
        </div>
        @endif

        @if(auth()->user()->isEncargadoCocina() || auth()->user()->isAdmin())
        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-orders">👨‍🍳</div>
                <div>
                    <h3>Órdenes Pendientes</h3>
                    <p>Órdenes de producción por preparar</p>
                </div>
            </div>
            <div class="card-stats">{{ \App\Models\OrdenProduccion::where('estado', 'Pendiente')->count() }}</div>
            <a href="{{ route('ordenes-produccion.index') }}" class="card-link">Ver órdenes →</a>
        </div>
        @endif

        @if(auth()->user()->isRepartidor() || auth()->user()->isAdmin())
        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-delivery">🚚</div>
                <div>
                    <h3>Entregas Hoy</h3>
                    <p>Paquetes programados para hoy</p>
                </div>
            </div>
            <div class="card-stats">{{ \App\Models\DetalleRutaEntrega::whereHas('ruta', function($query) {
                $query->whereDate('fecha_entrega', today());
            })->where('estado_entrega', 'Pendiente')->count() }}</div>
            <a href="{{ route('rutas-entrega.index') }}?fecha={{ today()->format('Y-m-d') }}" class="card-link">Ver rutas →</a>
        </div>
        @endif

        @if(auth()->user()->isPaciente())
        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-nutrition">📝</div>
                <div>
                    <h3>Mi Plan Activo</h3>
                    <p>Plan de alimentación actual</p>
                </div>
            </div>
            <div class="card-stats" style="font-size: 1.2rem; color: #38a169;">
                Activo
            </div>
            <a href="/mi-plan" class="card-link">Ver mi plan →</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon icon-patients">⚖️</div>
                <div>
                    <h3>Mi Progreso</h3>
                    <p>Última medición registrada</p>
                </div>
            </div>
            <div class="card-stats" style="font-size: 1.2rem; color: #3182ce;">
                75.5 kg
            </div>
            <a href="/mis-mediciones" class="card-link">Ver progreso →</a>
        </div>
        @endif
    </div>

    <!-- Sección de Recetas Recientes para Nutricionista -->
    @if(auth()->user()->isNutricionista() || auth()->user()->isAdmin())
    <div class="card" style="margin-top: 25px;">
        <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
            📋 Recetas Recientes
        </h3>
        
        @php
            $recetasRecientes = \App\Models\Receta::latest()->take(3)->get();
        @endphp
        
        @if($recetasRecientes->count() > 0)
            <div style="display: grid; gap: 15px;">
                @foreach($recetasRecientes as $receta)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f7fafc; border-radius: 10px;">
                    <div>
                        <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                            {{ $receta->nombre_receta }}
                        </div>
                        <div style="display: flex; gap: 15px; font-size: 0.85rem; color: #718096;">
                            <span>🔥 {{ $receta->calorias }} cal</span>
                            <span>⏱️ {{ $receta->tiempo_preparacion }} min</span>
                            <span style="text-transform: capitalize;">{{ $receta->tipo_comida }}</span>
                        </div>
                    </div>
                    <a href="{{ route('recetas.show', $receta->id_receta) }}" 
                       style="background: #667eea; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.85rem;">
                        Ver
                    </a>
                </div>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('recetas.index') }}" class="card-link">Ver todas las recetas →</a>
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: #718096;">
                <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">🍽️</div>
                <p style="margin-bottom: 15px;">No hay recetas registradas</p>
                <a href="{{ route('recetas.create') }}" 
                   style="background: #48bb78; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-block;">
                    Crear Primera Receta
                </a>
            </div>
        @endif
    </div>
    @endif

    <!-- Acciones Rápidas -->
    <div class="quick-actions">
        <h3>Acciones Rápidas</h3>
        <div class="action-buttons">
            @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
            <a href="{{ route('recetas.create') }}" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">🍽️</div>
                <strong>Nueva Receta</strong>
            </a>
            @endif

            @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
            <a href="{{ route('pacientes.create') }}" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">➕</div>
                <strong>Nuevo Paciente</strong>
            </a>
            @endif

            @if(auth()->user()->isNutricionista() || auth()->user()->isAdmin())
            <a href="/consultas/create" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">📅</div>
                <strong>Nueva Consulta</strong>
            </a>
            @endif

            @if(auth()->user()->isPaciente())
            <a href="/mis-mediciones/create" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">📊</div>
                <strong>Registrar Medición</strong>
            </a>
            @endif

            @if(auth()->user()->isEncargadoCocina() || auth()->user()->isAdmin())
            <a href="/ordenes/create" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">🍽️</div>
                <strong>Nueva Orden</strong>
            </a>
            @endif

            @if(auth()->user()->isRepartidor() || auth()->user()->isAdmin())
            <a href="/rutas/create" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">🗺️</div>
                <strong>Nueva Ruta</strong>
            </a>
            @endif

            <a href="{{ route('paciente.perfil') }}" class="action-btn">
                <div style="font-size: 2rem; margin-bottom: 10px;">👤</div>
                <strong>Mi Perfil</strong>
            </a>
            
        </div>
    </div>

    <!-- Mensaje de Bienvenida -->
    <div class="card" style="margin-top: 30px; text-align: center; background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
        <h2 style="margin-bottom: 10px;">¡Bienvenido a CareCenter Nutrición!</h2>
        <p style="opacity: 0.9;">Sistema integral de gestión nutricional y seguimiento de pacientes</p>
    </div>
@endsection