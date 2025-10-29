@extends('layouts.app')

@section('title', 'Agendar Cita - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>📅 Agendar Cita</h1>
            <p style="color: #718096; margin-top: 5px;">Paciente: {{ $paciente->name }}</p>
        </div>
        <a href="{{ route('nutricionista.ver_paciente', $paciente->id) }}" 
           style="background: #a0aec0; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
            ← Volver
        </a>
    </div>
</div>

<div class="card">
    <div style="background: #f0fff4; padding: 20px; border-radius: 10px; margin-bottom: 25px;">
        <h3 style="color: #22543d;">👤 Información del Paciente</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 10px;">
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Nombre</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $paciente->name }}</div>
            </div>
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Email</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $paciente->email }}</div>
            </div>
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Teléfono</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $paciente->telefono ?? 'No especificado' }}</div>
            </div>
        </div>
    </div>

    <form action="{{ route('nutricionista.guardar_cita', $paciente->id) }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="tipo_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Tipo de Consulta *
                </label>
                <select id="tipo_consulta" name="tipo_consulta" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    <option value="">Seleccionar tipo...</option>
                    @foreach($tiposConsulta as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fecha_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Fecha *
                </label>
                <input type="date" id="fecha_consulta" name="fecha_consulta" 
                       value="{{ old('fecha_consulta', date('Y-m-d', strtotime('+1 day'))) }}"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="hora_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                Hora *
            </label>
            <select id="hora_consulta" name="hora_consulta" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                <option value="">Seleccionar hora...</option>
                @php
                    $horas = [
                        '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
                        '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00', '17:30'
                    ];
                @endphp
                @foreach($horas as $hora)
                <option value="{{ $hora }}">{{ $hora }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="antecedentes_clinicos" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                Antecedentes Clínicos
            </label>
            <textarea id="antecedentes_clinicos" name="antecedentes_clinicos" 
                      placeholder="Antecedentes clínicos relevantes del paciente..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('antecedentes_clinicos') }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="habitos_alimenticios" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                Hábitos Alimenticios
            </label>
            <textarea id="habitos_alimenticios" name="habitos_alimenticios" 
                      placeholder="Hábitos alimenticios actuales del paciente..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('habitos_alimenticios') }}</textarea>
        </div>

        <div style="margin-bottom: 25px;">
            <label for="objetivos" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                Objetivos de la Consulta
            </label>
            <textarea id="objetivos" name="objetivos" 
                      placeholder="Objetivos que el paciente desea alcanzar con esta consulta..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('objetivos') }}</textarea>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background: #48bb78; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                📅 Agendar Cita
            </button>
        </div>
    </form>
</div>

<!-- Información de Tipos de Consulta -->
<div class="card" style="margin-top: 25px;">
    <h3 style="color: #2d3748; margin-bottom: 20px;">ℹ️ Tipos de Consulta</h3>
    
    <div style="display: grid; gap: 15px;">
        <div style="padding: 15px; background: #f7fafc; border-radius: 8px;">
            <h4 style="color: #2d3748; margin-bottom: 5px;">Primera Vez</h4>
            <p style="color: #718096; margin: 0;">Evaluación inicial completa del paciente, incluye historial médico, mediciones y establecimiento de objetivos.</p>
        </div>
        
        <div style="padding: 15px; background: #f7fafc; border-radius: 8px;">
            <h4 style="color: #2d3748; margin-bottom: 5px;">Seguimiento</h4>
            <p style="color: #718096; margin: 0;">Consulta de seguimiento para evaluar progreso, ajustar plan alimentario y resolver dudas.</p>
        </div>
        
        <div style="padding: 15px; background: #f7fafc; border-radius: 8px;">
            <h4 style="color: #2d3748; margin-bottom: 5px;">Control</h4>
            <p style="color: #718096; margin: 0;">Consulta rápida para verificar progreso y realizar ajustes menores al plan.</p>
        </div>
        
        <div style="padding: 15px; background: #f7fafc; border-radius: 8px;">
            <h4 style="color: #2d3748; margin-bottom: 5px;">Emergencia</h4>
            <p style="color: #718096; margin: 0;">Consulta urgente para resolver problemas específicos o complicaciones.</p>
        </div>
    </div>
</div>
@endsection