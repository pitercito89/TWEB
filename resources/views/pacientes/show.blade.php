@extends('layouts.app')

@section('title', $paciente->name . ' - CareCenter')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>👤 Paciente: {{ $paciente->name }}</h2>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('consultas.create') }}?paciente_id={{ $paciente->id }}" 
               class="btn btn-success">📋 Nueva Consulta</a>
            <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">← Volver</a>
        </div>
    </div>

    <!-- Información del Paciente -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
        <div class="info-section">
            <h3>📝 Información Personal</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Email:</strong> {{ $paciente->email }}
                </div>
                <div class="info-item">
                    <strong>Teléfono:</strong> {{ $paciente->telefono ?? 'No registrado' }}
                </div>
                <div class="info-item">
                    <strong>Fecha Nacimiento:</strong> 
                    {{ $paciente->fecha_nacimiento ? $paciente->fecha_nacimiento->format('d/m/Y') : 'No registrada' }}
                </div>
                <div class="info-item">
                    <strong>Dirección:</strong> {{ $paciente->direccion ?? 'No registrada' }}
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>📊 Estadísticas</h3>
            <div class="info-grid">
                <div class="info-item">
                    <strong>Total Consultas:</strong> {{ $consultas->count() }}
                </div>
                <div class="info-item">
                    <strong>Última Consulta:</strong> 
                    {{ $consultas->first() ? $consultas->first()->fecha_consulta->format('d/m/Y') : 'Sin consultas' }}
                </div>
                <div class="info-item">
                    <strong>Total Mediciones:</strong> {{ $mediciones->count() }}
                </div>
                <div class="info-item">
                    <strong>Registro:</strong> {{ $paciente->created_at->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Consultas del Paciente -->
    <div class="section">
        <h3>📋 Historial de Consultas</h3>
        @if($consultas->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Nutricionista</th>
                            <th>Diagnóstico</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultas as $consulta)
                        <tr>
                            <td>{{ $consulta->fecha_consulta->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge" style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px;">
                                    {{ ucfirst($consulta->tipo_consulta) }}
                                </span>
                            </td>
                            <td>{{ $consulta->nutricionista->name }}</td>
                            <td>
                                @if($consulta->diagnostico)
                                    {{ Str::limit($consulta->diagnostico, 50) }}
                                @else
                                    <span style="color: #a0aec0;">Sin diagnóstico</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('consultas.show', $consulta->id_consulta) }}" 
                                   class="btn btn-primary btn-sm">Ver</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="icon">📋</div>
                <p>No hay consultas registradas para este paciente</p>
                <a href="{{ route('consultas.create') }}?paciente_id={{ $paciente->id }}" class="btn btn-success">
                    Crear Primera Consulta
                </a>
            </div>
        @endif
    </div>

    <!-- Mediciones del Paciente -->
    <div class="section">
        <h3>⚖️ Historial de Mediciones</h3>
        @if($mediciones->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Peso (kg)</th>
                            <th>Altura (m)</th>
                            <th>IMC</th>
                            <th>Masa Grasa (%)</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mediciones as $medicion)
                        <tr>
                            <td>{{ $medicion->fecha_medicion->format('d/m/Y') }}</td>
                            <td>{{ $medicion->peso }}</td>
                            <td>{{ $medicion->altura }}</td>
                            <td>
                                <span class="badge {{ $medicion->imc < 18.5 ? 'badge-warning' : ($medicion->imc < 25 ? 'badge-success' : 'badge-danger') }}">
                                    {{ $medicion->imc }}
                                </span>
                            </td>
                            <td>{{ $medicion->masa_grasa ?? 'N/A' }}</td>
                            <td>{{ ucfirst($medicion->tipo_medicion) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="icon">⚖️</div>
                <p>No hay mediciones registradas para este paciente</p>
            </div>
        @endif
    </div>
</div>

<style>
.info-section {
    background: #f7fafc;
    padding: 20px;
    border-radius: 10px;
}

.info-section h3 {
    color: #2d3748;
    margin-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 10px;
}

.info-grid {
    display: grid;
    gap: 10px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #e2e8f0;
}

.section {
    margin-top: 30px;
}

.section h3 {
    color: #2d3748;
    margin-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 10px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #718096;
}

.empty-state .icon {
    font-size: 3rem;
    margin-bottom: 15px;
    opacity: 0.5;
}

.badge-warning { background: #faf089; color: #744210; }
.badge-success { background: #c6f6d5; color: #22543d; }
.badge-danger { background: #fed7d7; color: #742a2a; }
</style>
@endsection