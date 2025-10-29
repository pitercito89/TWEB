@extends('layouts.app')

@section('title', $paciente->name . ' - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>👤 {{ $paciente->name }}</h1>
            <p style="color: #718096; margin-top: 5px;">Perfil detallado del paciente</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('nutricionista.pacientes') }}" 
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

<!-- Información Personal -->
<div class="card">
    <h3 style="color: #2d3748; margin-bottom: 20px;">📋 Información Personal</h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Nombre Completo</div>
            <div style="font-weight: 600; color: #2d3748;">{{ $paciente->name }}</div>
        </div>
        
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Email</div>
            <div style="font-weight: 600; color: #2d3748;">{{ $paciente->email }}</div>
        </div>
        
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Teléfono</div>
            <div style="font-weight: 600; color: #2d3748;">{{ $paciente->telefono ?? 'No especificado' }}</div>
        </div>
        
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Fecha de Nacimiento</div>
            <div style="font-weight: 600; color: #2d3748;">
                {{ $paciente->fecha_nacimiento ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y') : 'No especificada' }}
            </div>
        </div>
        
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Edad</div>
            <div style="font-weight: 600; color: #2d3748;">
                {{ $paciente->fecha_nacimiento ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->age . ' años' : 'No especificada' }}
            </div>
        </div>
        
        <div>
            <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">Dirección</div>
            <div style="font-weight: 600; color: #2d3748;">{{ $paciente->direccion ?? 'No especificada' }}</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 25px;">
    <!-- Contratos Activos -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">💼 Contratos Activos</h3>
            <a href="{{ route('nutricionista.asignar_plan', $paciente->id) }}" 
               style="background: #48bb78; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
                + Nuevo Plan
            </a>
        </div>
        
        @if($contratos->count() > 0)
            <div style="display: grid; gap: 15px;">
                @foreach($contratos as $contrato)
                <div style="padding: 15px; background: #f7fafc; border-radius: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                        <div>
                            <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                                {{ $contrato->plan->nombre_plan ?? 'Plan no especificado' }}
                            </div>
                            <div style="font-size: 0.85rem; color: #718096;">
                                {{ $contrato->servicio->nombre_servicio ?? 'Servicio no especificado' }}
                            </div>
                        </div>
                        <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                            {{ $contrato->estado }}
                        </span>
                    </div>
                    
                    <div style="display: flex; gap: 15px; font-size: 0.8rem; color: #718096;">
                        <span>📅 Inicio: {{ \Carbon\Carbon::parse($contrato->fecha_inicio)->format('d/m/Y') }}</span>
                        <span>🎯 Fin: {{ \Carbon\Carbon::parse($contrato->fecha_fin)->format('d/m/Y') }}</span>
                    </div>
                    
                    <div style="margin-top: 10px;">
                        <a href="{{ route('nutricionista.editar_plan', $contrato->id_contrato) }}" 
                           style="background: #667eea; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                            Editar Plan
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 30px 20px; color: #718096;">
                <div style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5;">💼</div>
                <p>No hay contratos activos</p>
                <a href="{{ route('nutricionista.asignar_plan', $paciente->id) }}" 
                   style="background: #48bb78; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; margin-top: 10px;">
                    Asignar Primer Plan
                </a>
            </div>
        @endif
    </div>

    <!-- Próximas Citas -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">📅 Próximas Citas</h3>
            <a href="{{ route('nutricionista.agendar_cita', $paciente->id) }}" 
               style="background: #667eea; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
                + Nueva Cita
            </a>
        </div>
        
        @if($citas->count() > 0)
            <div style="display: grid; gap: 15px;">
                @foreach($citas as $cita)
                <div style="padding: 15px; background: #f7fafc; border-radius: 10px;">
                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                        {{ ucfirst(str_replace('_', ' ', $cita->tipo_consulta)) }}
                    </div>
                    <div style="display: flex; gap: 15px; font-size: 0.85rem; color: #718096;">
                        <span>📅 {{ \Carbon\Carbon::parse($cita->fecha_consulta)->format('d/m/Y') }}</span>
                        <span>⏰ {{ $cita->hora_consulta }}</span>
                    </div>
                    @if($cita->objetivos)
                    <div style="font-size: 0.8rem; color: #4a5568; margin-top: 8px;">
                        {{ Str::limit($cita->objetivos, 50) }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            
            <div style="text-align: center; margin-top: 15px;">
                <a href="{{ route('nutricionista.historial_consultas', ['paciente' => $paciente->id]) }}" 
                   class="card-link">Ver historial completo →</a>
            </div>
        @else
            <div style="text-align: center; padding: 30px 20px; color: #718096;">
                <div style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5;">📅</div>
                <p>No hay citas programadas</p>
                <a href="{{ route('nutricionista.agendar_cita', $paciente->id) }}" 
                   style="background: #667eea; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; margin-top: 10px;">
                    Agendar Primera Cita
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Últimas Mediciones -->
<div class="card" style="margin-top: 25px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: #2d3748;">📊 Últimas Mediciones</h3>
        <a href="{{ route('nutricionista.ver_mediciones', $paciente->id) }}" 
           style="background: #faf089; color: #744210; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
            Ver Todas
        </a>
    </div>
    
    @if($mediciones->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Peso</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Altura</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">IMC</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Masa Grasa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mediciones->take(5) as $medicion)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px;">
                            {{ \Carbon\Carbon::parse($medicion->fecha_medicion)->format('d/m/Y') }}
                        </td>
                        <td style="padding: 10px;">
                            <span style="font-weight: 600; color: #2d3748;">
                                {{ $medicion->peso_formateado }}
                            </span>
                        </td>
                        <td style="padding: 10px;">{{ $medicion->altura_formateada }}</td>
                        <td style="padding: 10px;">
                            @if($medicion->imc)
                                <span style="font-weight: 600; color: #2d3748;">{{ $medicion->imc_formateado }}</span>
                            @else
                                <span style="color: #718096;">N/A</span>
                            @endif
                        </td>
                        <td style="padding: 10px;">
                            {{ $medicion->masa_grasa_formateada }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 30px 20px; color: #718096;">
            <div style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5;">📊</div>
            <p>No hay mediciones registradas</p>
            <a href="{{ route('nutricionista.ver_mediciones', $paciente->id) }}" 
               style="background: #faf089; color: #744210; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block; margin-top: 10px;">
                Registrar Primera Medición
            </a>
        </div>
    @endif
</div>

<!-- Próximas Entregas -->
<div class="card" style="margin-top: 25px;">
    <h3 style="color: #2d3748; margin-bottom: 20px;">🚚 Próximas Entregas</h3>
    
    @if($entregas->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Plan</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Dirección</th>
                        <th style="padding: 10px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entregas->take(5) as $entrega)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px;">
                            {{ \Carbon\Carbon::parse($entrega->fecha_entrega)->format('d/m/Y') }}
                        </td>
                        <td style="padding: 10px;">
                            {{ $entrega->contrato->plan->nombre_plan ?? 'N/A' }}
                        </td>
                        <td style="padding: 10px;">
                            {{ Str::limit($entrega->direccion_entrega, 30) }}
                        </td>
                        <td style="padding: 10px;">
                            @if($entrega->estado == 'Programada')
                                <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem;">
                                    {{ $entrega->estado }}
                                </span>
                            @elseif($entrega->estado == 'Entregada')
                                <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem;">
                                    {{ $entrega->estado }}
                                </span>
                            @else
                                <span style="background: #fed7d7; color: #c53030; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem;">
                                    {{ $entrega->estado }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($entregas->count() > 5)
        <div style="text-align: center; margin-top: 15px;">
            <a href="#" class="card-link">Ver todas las entregas →</a>
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 30px 20px; color: #718096;">
            <div style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5;">🚚</div>
            <p>No hay entregas programadas</p>
        </div>
    @endif
</div>
@endsection