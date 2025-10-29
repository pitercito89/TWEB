@extends('layouts.app')

@section('title', $receta->nombre_receta . ' - CareCenter Cocina')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <div>
            <h1>{{ $receta->nombre_receta }}</h1>
            <div style="display: flex; gap: 10px; margin-top: 10px;">
                <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; text-transform: capitalize;">
                    {{ $receta->tipo_comida }}
                </span>
                @if($receta->activa)
                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                        ✅ Activa
                    </span>
                @else
                    <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                        ❌ Inactiva
                    </span>
                @endif
            </div>
        </div>
        <a href="{{ route('recetas.index') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            ← Volver a Recetas
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Columna Izquierda: Información e Ingredientes -->
        <div>
            <!-- Información Nutricional -->
            <div class="card" style="margin-bottom: 25px;">
                <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
                    📊 Información Nutricional
                </h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                    <div style="text-align: center; padding: 15px; background: #fff5f5; border-radius: 8px;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #e53e3e;">🔥</div>
                        <div style="font-size: 1.2rem; font-weight: bold; color: #2d3748;">{{ $receta->calorias }}</div>
                        <div style="font-size: 0.8rem; color: #718096;">Calorías</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #ebf8ff; border-radius: 8px;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #3182ce;">💪</div>
                        <div style="font-size: 1.2rem; font-weight: bold; color: #2d3748;">{{ $receta->proteinas }}g</div>
                        <div style="font-size: 0.8rem; color: #718096;">Proteínas</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #f0fff4; border-radius: 8px;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #38a169;">🌾</div>
                        <div style="font-size: 1.2rem; font-weight: bold; color: #2d3748;">{{ $receta->carbohidratos }}g</div>
                        <div style="font-size: 0.8rem; color: #718096;">Carbohidratos</div>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #fffaf0; border-radius: 8px;">
                        <div style="font-size: 1.5rem; font-weight: bold; color: #d69e2e;">⏱️</div>
                        <div style="font-size: 1.2rem; font-weight: bold; color: #2d3748;">{{ $receta->tiempo_preparacion }}</div>
                        <div style="font-size: 0.8rem; color: #718096;">Minutos</div>
                    </div>
                </div>
            </div>

            <!-- Ingredientes -->
            <div class="card">
                <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
                    🛒 Ingredientes
                </h3>
                <div style="background: #f7fafc; padding: 20px; border-radius: 8px;">
                    <div style="white-space: pre-line; line-height: 1.6; font-size: 1rem;">
                        {{ $receta->ingredientes }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Descripción y Preparación -->
        <div>
            <!-- Descripción -->
            @if($receta->descripcion)
            <div class="card" style="margin-bottom: 25px;">
                <h3 style="color: #2d3748; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0;">
                    📝 Descripción
                </h3>
                <p style="color: #4a5568; line-height: 1.6;">{{ $receta->descripcion }}</p>
            </div>
            @endif

            <!-- Preparación -->
            @if($receta->preparacion)
            <div class="card">
                <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
                    👨‍🍳 Preparación
                </h3>
                <div style="background: #f7fafc; padding: 20px; border-radius: 8px;">
                    <div style="white-space: pre-line; line-height: 1.6; font-size: 1rem;">
                        {{ $receta->preparacion }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Información Adicional -->
    <div class="card" style="margin-top: 30px;">
        <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
            ℹ️ Información Adicional
        </h3>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
            <div>
                <strong style="color: #4a5568;">Tipo de Comida:</strong>
                <p style="color: #2d3748; margin-top: 5px; text-transform: capitalize;">{{ $receta->tipo_comida }}</p>
            </div>
            <div>
                <strong style="color: #4a5568;">Tiempo Preparación:</strong>
                <p style="color: #2d3748; margin-top: 5px;">{{ $receta->tiempo_preparacion }} minutos</p>
            </div>
            <div>
                <strong style="color: #4a5568;">Grasas:</strong>
                <p style="color: #2d3748; margin-top: 5px;">{{ $receta->grasas }}g</p>
            </div>
        </div>
    </div>
@endsection