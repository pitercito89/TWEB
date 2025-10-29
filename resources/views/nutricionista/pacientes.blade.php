@extends('layouts.app')

@section('title', 'Mis Pacientes - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <h1>👥 Mis Pacientes</h1>
</div>

@if(session('success'))
    <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: #2d3748;">Lista de Pacientes</h3>
        <div style="display: flex; gap: 10px;">
            <input type="text" id="searchPacientes" placeholder="🔍 Buscar paciente..." 
                   style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; width: 250px;">
        </div>
    </div>

    @if($pacientes->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Paciente</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Contacto</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Contrato Activo</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Próxima Cita</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pacientes as $paciente)
                    @php
                        $contratoActivo = $paciente->contratosActivos->first();
                        $proximaCita = $paciente->proximasCitas->first();
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;" class="paciente-row">
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #2d3748;">
                                {{ $paciente->name }}
                            </div>
                            <div style="font-size: 0.85rem; color: #718096;">
                                Edad: {{ $paciente->fecha_nacimiento ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->age . ' años' : 'No especificada' }}
                            </div>
                        </td>
                        <td style="padding: 12px;">
                            <div style="color: #2d3748;">{{ $paciente->email }}</div>
                            <div style="font-size: 0.85rem; color: #718096;">
                                {{ $paciente->telefono ?? 'Sin teléfono' }}
                            </div>
                        </td>
                        <td style="padding: 12px;">
                            @if($contratoActivo)
                                <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    ✅ Activo
                                </span>
                                <div style="font-size: 0.8rem; color: #718096; margin-top: 5px;">
                                    Hasta {{ \Carbon\Carbon::parse($contratoActivo->fecha_fin)->format('d/m/Y') }}
                                </div>
                            @else
                                <span style="background: #fed7d7; color: #c53030; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    ❌ Inactivo
                                </span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            @if($proximaCita)
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ \Carbon\Carbon::parse($proximaCita->fecha_consulta)->format('d/m/Y') }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    {{ $proximaCita->hora_consulta }}
                                </div>
                            @else
                                <span style="color: #718096; font-size: 0.9rem;">Sin citas programadas</span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                @if($contratoActivo)
                                    <a href="{{ route('nutricionista.asignar_plan', $paciente->id) }}" 
                                       style="background: #48bb78; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                        📋 Ver/Editar Plan
                                    </a>
                                @else
                                    <a href="{{ route('nutricionista.asignar_plan', $paciente->id) }}" 
                                       style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                        💼 Asignar Plan
                                    </a>
                                @endif
                                
                                <a href="{{ route('nutricionista.ver_mediciones', $paciente->id) }}" 
                                   style="background: #faf089; color: #744210; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                    📊 Ver Mediciones
                                </a>
                                
                                <a href="{{ route('nutricionista.agendar_cita', $paciente->id) }}" 
                                   style="background: #bee3f8; color: #1a365d; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                    📅 Agendar Cita
                                </a>
                                <a href="{{ route('nutricionista.crear_consulta', $paciente->id) }}"
                                    style="background: #bee3f8; color: #1a365d; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                     Consulta
                                 </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $pacientes->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px 20px; color: #718096;">
            <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">👥</div>
            <p style="margin-bottom: 15px;">No tienes pacientes asignados</p>
            <p style="font-size: 0.9rem; color: #a0aec0;">
                Los pacientes aparecerán aquí cuando te asignen consultas o contratos.
            </p>
        </div>
    @endif
</div>

<!-- Estadísticas Rápidas -->
<div class="dashboard-cards" style="margin-top: 30px;">
    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #bee3f8; color: #3182ce;">👥</div>
            <div>
                <h3>Total Pacientes</h3>
                <p>Pacientes asignados</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['totalPacientes'] ?? 0 }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #c6f6d5; color: #38a169;">✅</div>
            <div>
                <h3>Activos</h3>
                <p>Con contrato activo</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['pacientesActivos'] ?? 0 }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #faf089; color: #d69e2e;">📅</div>
            <div>
                <h3>Citas Hoy</h3>
                <p>Citas programadas</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['citasHoy'] ?? 0 }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #fed7d7; color: #e53e3e;">🔄</div>
            <div>
                <h3>Por Evaluar</h3>
                <p>Sin mediciones recientes</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['porEvaluar'] ?? 0 }}</div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchPacientes');
    const pacienteRows = document.querySelectorAll('.paciente-row');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        pacienteRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>
@endsection