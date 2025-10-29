@extends('layouts.app')

@section('title', 'Consulta - ' . $consulta->paciente->name)

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>📋 Consulta con {{ $consulta->paciente->name }}</h1>
            <p style="color: #718096; margin-top: 5px;">
                {{ \Carbon\Carbon::parse($consulta->fecha_consulta)->format('d/m/Y') }} a las {{ $consulta->hora_consulta }}
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('nutricionista.historial_consultas') }}" 
               style="background: #a0aec0; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                ← Volver
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
    <!-- Información Principal -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px;">📝 Información de la Consulta</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
            <div>
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Paciente</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $consulta->paciente->name }}</div>
            </div>
            
            <div>
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Fecha</div>
                <div style="font-weight: 600; color: #2d3748;">
                    {{ \Carbon\Carbon::parse($consulta->fecha_consulta)->format('d/m/Y') }}
                </div>
            </div>
            
            <div>
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Hora</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $consulta->hora_consulta }}</div>
            </div>
            
            <div>
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Tipo</div>
                <div>
                    <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                        {{ ucfirst(str_replace('_', ' ', $consulta->tipo_consulta)) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Antecedentes Clínicos -->
        @if($consulta->antecedentes_clinicos)
        <div style="margin-bottom: 25px;">
            <h4 style="color: #2d3748; margin-bottom: 10px;">🏥 Antecedentes Clínicos</h4>
            <div style="background: #f7fafc; padding: 15px; border-radius: 8px;">
                <p style="color: #4a5568; margin: 0; line-height: 1.6;">{{ $consulta->antecedentes_clinicos }}</p>
            </div>
        </div>
        @endif

        <!-- Hábitos Alimenticios -->
        @if($consulta->habitos_alimenticios)
        <div style="margin-bottom: 25px;">
            <h4 style="color: #2d3748; margin-bottom: 10px;">🍽️ Hábitos Alimenticios</h4>
            <div style="background: #f7fafc; padding: 15px; border-radius: 8px;">
                <p style="color: #4a5568; margin: 0; line-height: 1.6;">{{ $consulta->habitos_alimenticios }}</p>
            </div>
        </div>
        @endif

        <!-- Objetivos -->
        @if($consulta->objetivos)
        <div style="margin-bottom: 25px;">
            <h4 style="color: #2d3748; margin-bottom: 10px;">🎯 Objetivos</h4>
            <div style="background: #f7fafc; padding: 15px; border-radius: 8px;">
                <p style="color: #4a5568; margin: 0; line-height: 1.6;">{{ $consulta->objetivos }}</p>
            </div>
        </div>
        @endif

        <!-- Formulario de Diagnóstico y Recomendaciones -->
        <form action="{{ route('nutricionista.actualizar_consulta', $consulta->id_consulta) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 20px;">
                <label for="diagnostico" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    📊 Diagnóstico
                </label>
                <textarea id="diagnostico" name="diagnostico" 
                          placeholder="Diagnóstico y evaluación del paciente..."
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 120px;">{{ old('diagnostico', $consulta->diagnostico) }}</textarea>
            </div>

            <div style="margin-bottom: 25px;">
                <label for="recomendaciones" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    💡 Recomendaciones
                </label>
                <textarea id="recomendaciones" name="recomendaciones" 
                          placeholder="Recomendaciones específicas para el paciente..."
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 120px;">{{ old('recomendaciones', $consulta->recomendaciones) }}</textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" style="background: #48bb78; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                    💾 Guardar Cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Información del Paciente y Acciones -->
    <div>
        <!-- Información del Paciente -->
        <div class="card" style="margin-bottom: 25px;">
            <h3 style="color: #2d3748; margin-bottom: 15px;">👤 Información del Paciente</h3>
            
            <div style="margin-bottom: 15px;">
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Nombre</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $consulta->paciente->name }}</div>
            </div>
            
            <div style="margin-bottom: 15px;">
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Email</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $consulta->paciente->email }}</div>
            </div>
            
            <div style="margin-bottom: 15px;">
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Teléfono</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $consulta->paciente->telefono ?? 'No especificado' }}</div>
            </div>
            
            <div>
                <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Edad</div>
                <div style="font-weight: 600; color: #2d3748;">
                    {{ $consulta->paciente->fecha_nacimiento ? \Carbon\Carbon::parse($consulta->paciente->fecha_nacimiento)->age . ' años' : 'No especificada' }}
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 15px;">⚡ Acciones Rápidas</h3>
            
            <div style="display: grid; gap: 10px;">
                <a href="{{ route('nutricionista.ver_paciente', $consulta->id_paciente) }}" 
                   style="background: #667eea; color: white; padding: 12px 15px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600;">
                    👁️ Ver Perfil del Paciente
                </a>
                
                <a href="{{ route('nutricionista.ver_mediciones', $consulta->id_paciente) }}" 
                   style="background: #faf089; color: #744210; padding: 12px 15px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600;">
                    📊 Ver Mediciones
                </a>
                
                <a href="{{ route('nutricionista.agendar_cita', $consulta->id_paciente) }}" 
                   style="background: #48bb78; color: white; padding: 12px 15px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600;">
                    📅 Nueva Cita
                </a>
            </div>
        </div>

        <!-- Mediciones Relacionadas -->
        @if($consulta->mediciones->count() > 0)
        <div class="card" style="margin-top: 25px;">
            <h3 style="color: #2d3748; margin-bottom: 15px;">📈 Mediciones de esta Consulta</h3>
            
            <div style="display: grid; gap: 10px;">
                @foreach($consulta->mediciones as $medicion)
                <div style="padding: 10px; background: #f7fafc; border-radius: 6px;">
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                        {{ $medicion->peso_formateado }}
                    </div>
                    <div style="font-size: 0.8rem; color: #718096;">
                        IMC: {{ $medicion->imc_formateado }} • Grasa: {{ $medicion->masa_grasa_formateada }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection