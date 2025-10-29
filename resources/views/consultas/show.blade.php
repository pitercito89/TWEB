@extends('layouts.app')

@section('title', 'Consulta - CareCenter')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>📋 Consulta - {{ $consulta->paciente->name }}</h2>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('mediciones.create', $consulta->id_paciente) }}?consulta_id={{ $consulta->id_consulta }}" 
               class="btn btn-info">⚖️ Nueva Medición</a>
            <a href="{{ route('consultas.edit', $consulta->id_consulta) }}" class="btn btn-warning">✏️ Editar</a>
            <a href="{{ route('consultas.index') }}" class="btn btn-secondary">← Volver</a>
        </div>
    </div>

    <div class="consultation-detail">
        <!-- Información Principal -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon">👤</div>
                <div class="info-content">
                    <h4>Paciente</h4>
                    <p>{{ $consulta->paciente->name }}</p>
                    <small>{{ $consulta->paciente->email }}</small>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">👨‍⚕️</div>
                <div class="info-content">
                    <h4>Nutricionista</h4>
                    <p>{{ $consulta->nutricionista->name }}</p>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">📅</div>
                <div class="info-content">
                    <h4>Fecha</h4>
                    <p>{{ $consulta->fecha_consulta->format('d/m/Y') }}</p>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">📝</div>
                <div class="info-content">
                    <h4>Tipo</h4>
                    <p><span class="badge" style="background: #667eea; color: white; padding: 4px 8px; border-radius: 12px;">
                        {{ ucfirst($consulta->tipo_consulta) }}
                    </span></p>
                </div>
            </div>
        </div>

        <!-- Contenido de la Consulta -->
        <div class="content-sections">
            @if($consulta->antecedentes_clinicos)
            <div class="content-section">
                <h3>🏥 Antecedentes Clínicos</h3>
                <div class="content-text">{{ $consulta->antecedentes_clinicos }}</div>
            </div>
            @endif

            @if($consulta->habitos_alimenticios)
            <div class="content-section">
                <h3>🍎 Hábitos Alimenticios</h3>
                <div class="content-text">{{ $consulta->habitos_alimenticios }}</div>
            </div>
            @endif

            @if($consulta->diagnostico)
            <div class="content-section">
                <h3>🔍 Diagnóstico</h3>
                <div class="content-text">{{ $consulta->diagnostico }}</div>
            </div>
            @endif

            @if($consulta->objetivos)
            <div class="content-section">
                <h3>🎯 Objetivos</h3>
                <div class="content-text">{{ $consulta->objetivos }}</div>
            </div>
            @endif

            @if($consulta->recomendaciones)
            <div class="content-section">
                <h3>💡 Recomendaciones</h3>
                <div class="content-text">{{ $consulta->recomendaciones }}</div>
            </div>
            @endif
        </div>

        <!-- Mediciones -->
        <div class="mediciones-section">
            <div class="section-header">
                <h3>⚖️ Mediciones</h3>
                <a href="{{ route('mediciones.create', $consulta->id_paciente) }}?consulta_id={{ $consulta->id_consulta }}" 
                   class="btn btn-success btn-sm">➕ Nueva Medición</a>
            </div>
            
            @if($consulta->mediciones->count() > 0)
                <div class="mediciones-grid">
                    @foreach($consulta->mediciones as $medicion)
                    <div class="medicion-card">
                        <div class="medicion-header">
                            <h4>{{ $medicion->fecha_medicion->format('d/m/Y') }}</h4>
                            <span class="badge" style="background: #e2e8f0; color: #4a5568; padding: 2px 6px; border-radius: 8px; font-size: 0.7rem;">
                                {{ ucfirst($medicion->tipo_medicion) }}
                            </span>
                        </div>
                        <div class="medicion-body">
                            <div class="medicion-item">
                                <span>Peso:</span>
                                <strong>{{ $medicion->peso }} kg</strong>
                            </div>
                            <div class="medicion-item">
                                <span>Altura:</span>
                                <strong>{{ $medicion->altura }} m</strong>
                            </div>
                            <div class="medicion-item">
                                <span>IMC:</span>
                                <strong class="badge {{ $medicion->imc < 18.5 ? 'badge-warning' : ($medicion->imc < 25 ? 'badge-success' : 'badge-danger') }}">
                                    {{ $medicion->imc }}
                                </strong>
                            </div>
                            @if($medicion->masa_grasa)
                            <div class="medicion-item">
                                <span>Masa Grasa:</span>
                                <strong>{{ $medicion->masa_grasa }}%</strong>
                            </div>
                            @endif
                            @if($medicion->masa_muscular)
                            <div class="medicion-item">
                                <span>Masa Muscular:</span>
                                <strong>{{ $medicion->masa_muscular }} kg</strong>
                            </div>
                            @endif
                        </div>
                        @if($medicion->observaciones)
                        <div class="medicion-observations">
                            <strong>Observaciones:</strong> {{ $medicion->observaciones }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state-small">
                    <div class="icon">⚖️</div>
                    <p>No hay mediciones registradas para esta consulta</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.consultation-detail {
    padding: 0;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.info-card {
    background: #f7fafc;
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.info-icon {
    font-size: 2rem;
    opacity: 0.7;
}

.info-content h4 {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-size: 0.9rem;
}

.info-content p {
    margin: 0;
    color: #4a5568;
    font-weight: 600;
}

.info-content small {
    color: #718096;
}

.content-sections {
    display: flex;
    flex-direction: column;
    gap: 25px;
    margin-bottom: 30px;
}

.content-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}

.content-section h3 {
    color: #2d3748;
    margin-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 10px;
}

.content-text {
    line-height: 1.6;
    color: #4a5568;
    white-space: pre-line;
}

.mediciones-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-header h3 {
    color: #2d3748;
    margin: 0;
}

.mediciones-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.medicion-card {
    background: #f0fff4;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #48bb78;
}

.medicion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.medicion-header h4 {
    margin: 0;
    color: #22543d;
    font-size: 1rem;
}

.medicion-body {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.medicion-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    border-bottom: 1px solid #c6f6d5;
}

.medicion-item:last-child {
    border-bottom: none;
}

.medicion-observations {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #c6f6d5;
    font-size: 0.85rem;
    color: #4a5568;
}

.empty-state-small {
    text-align: center;
    padding: 40px 20px;
    color: #718096;
}

.empty-state-small .icon {
    font-size: 2rem;
    margin-bottom: 10px;
    opacity: 0.5;
}
</style>
@endsection