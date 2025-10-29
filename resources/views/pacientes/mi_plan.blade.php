@extends('layouts.app')

@section('title', 'Mi Plan Alimentario - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mi Plan Alimentario</h1>
    </div>

    @if($planActivo)
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #c6f6d5; color: #38a169;">🍎</div>
                <div>
                    <h3>Plan Actual</h3>
                    <p>{{ $planActivo->nombre_plan }}</p>
                </div>
            </div>
            <div class="card-stats">{{ $planActivo->dias_semana }} días</div>
            <div style="color: #718096; font-size: 0.9rem;">
                {{ $planActivo->descripcion }}
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #bee3f8; color: #3182ce;">🔥</div>
                <div>
                    <h3>Calorías Diarias</h3>
                    <p>Objetivo calórico</p>
                </div>
            </div>
            <div class="card-stats">{{ $planActivo->calorias_diarias }}</div>
            <div style="color: #718096; font-size: 0.9rem;">
                kcal por día
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #faf089; color: #d69e2e;">⏱️</div>
                <div>
                    <h3>Duración</h3>
                    <p>Tiempo del plan</p>
                </div>
            </div>
            <div class="card-stats">{{ $planActivo->duracion_semanas }}</div>
            <div style="color: #718096; font-size: 0.9rem;">
                semanas
            </div>
        </div>
    </div>

    <!-- Planificación Semanal -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px;">📅 Planificación Semanal</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            @foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $dia)
            <div style="background: #f7fafc; padding: 15px; border-radius: 10px;">
                <h4 style="color: #4a5568; margin-bottom: 15px;">{{ $dia }}</h4>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">🍳 Desayuno</div>
                    <div style="color: #718096; font-size: 0.9rem;">
                        {{ $planActivo->desayuno_descripcion ?? 'Omelette de claras con vegetales' }}
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">🥗 Almuerzo</div>
                    <div style="color: #718096; font-size: 0.9rem;">
                        {{ $planActivo->almuerzo_descripcion ?? 'Pechuga de pollo con ensalada verde' }}
                    </div>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">🍎 Merienda</div>
                    <div style="color: #718096; font-size: 0.9rem;">
                        {{ $planActivo->merienda_descripcion ?? 'Yogur griego con frutos secos' }}
                    </div>
                </div>
                
                <div>
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">🍗 Cena</div>
                    <div style="color: #718096; font-size: 0.9rem;">
                        {{ $planActivo->cena_descripcion ?? 'Salmón al horno con espárragos' }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recomendaciones -->
    <div class="card" style="background: #f0fff4; border: 1px solid #9ae6b4;">
        <h4 style="color: #22543d; margin-bottom: 15px;">💡 Recomendaciones de tu Nutricionista</h4>
        <div style="color: #22543d;">
            <ul style="margin: 0; padding-left: 20px;">
                <li>Mantén una hidratación constante durante el día</li>
                <li>Realiza 5 comidas al día en horarios establecidos</li>
                <li>Combina el plan con actividad física regular</li>
                <li>Reporta cualquier molestia o síntoma inusual</li>
            </ul>
        </div>
    </div>

    @else
    <div class="card">
        <div style="text-align: center; padding: 40px 20px; color: #718096;">
            <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">🍎</div>
            <p style="margin-bottom: 15px;">No tienes un plan alimentario activo</p>
            <p style="font-size: 0.9rem; color: #a0aec0; margin-bottom: 20px;">
                Consulta con tu nutricionista para obtener un plan personalizado según tus objetivos.
            </p>
            <a href="{{ route('paciente.citas.crear') }}" 
               style="background: #48bb78; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-block;">
                Agendar Consulta
            </a>
        </div>
    </div>
    @endif
@endsection