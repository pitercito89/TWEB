@extends('layouts.app')

@section('title', 'Consultas y Mediciones - CareCenter')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>📊 Consultas y Mediciones</h2>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('consultas.create') }}" class="btn btn-success">➕ Nueva Consulta</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filtros -->
    <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h4 style="margin-bottom: 15px; color: #2d3748;">🔍 Filtros</h4>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <select class="form-control-sm" style="min-width: 200px;">
                <option>Todos los pacientes</option>
            </select>
            <select class="form-control-sm" style="min-width: 150px;">
                <option>Todos los tipos</option>
            </select>
            <input type="date" class="form-control-sm" style="min-width: 150px;">
            <button class="btn btn-primary btn-sm">Aplicar Filtros</button>
        </div>
    </div>

    <!-- Lista Unificada -->
    <div class="timeline">
        @forelse($consultas as $consulta)
        <!-- Consulta -->
        <div class="timeline-item consulta-item">
            <div class="timeline-header">
                <div class="timeline-icon">📋</div>
                <div class="timeline-info">
                    <h4>{{ $consulta->paciente->name }}</h4>
                    <p>
                        <strong>{{ $consulta->fecha_consulta->format('d/m/Y') }}</strong> • 
                        {{ ucfirst($consulta->tipo_consulta) }} • 
                        Por: {{ $consulta->nutricionista->name }}
                    </p>
                </div>
                <div class="timeline-actions">
                    <a href="{{ route('consultas.show', $consulta->id_consulta) }}" class="btn btn-primary btn-sm">👁️ Ver</a>
                    <a href="{{ route('consultas.edit', $consulta->id_consulta) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                    <a href="{{ route('mediciones.create', $consulta->id_paciente) }}?consulta_id={{ $consulta->id_consulta }}" 
                       class="btn btn-info btn-sm">⚖️ Medición</a>
                </div>
            </div>
            
            @if($consulta->diagnostico)
            <div class="timeline-content">
                <strong>Diagnóstico:</strong> {{ Str::limit($consulta->diagnostico, 100) }}
            </div>
            @endif

            <!-- Mediciones de esta consulta -->
            @if($consulta->mediciones->count() > 0)
            <div class="mediciones-list">
                <h5>📊 Mediciones:</h5>
                @foreach($consulta->mediciones as $medicion)
                <div class="medicion-item">
                    <span><strong>Peso:</strong> {{ $medicion->peso }}kg</span>
                    <span><strong>Altura:</strong> {{ $medicion->altura }}m</span>
                    <span><strong>IMC:</strong> 
                        <span class="badge {{ $medicion->imc < 18.5 ? 'badge-warning' : ($medicion->imc < 25 ? 'badge-success' : 'badge-danger') }}">
                            {{ $medicion->imc }}
                        </span>
                    </span>
                    <span><strong>Fecha:</strong> {{ $medicion->fecha_medicion->format('d/m/Y') }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @empty
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>No hay consultas registradas</h3>
            <p>Comienza creando la primera consulta para un paciente</p>
            <a href="{{ route('consultas.create') }}" class="btn btn-success">Crear Primera Consulta</a>
        </div>
        @endforelse
    </div>

    <div style="margin-top: 20px;">
        {{ $consultas->links() }}
    </div>
</div>

<style>
.timeline {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.timeline-item {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    transition: all 0.3s ease;
}

.timeline-item:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.timeline-icon {
    font-size: 1.5rem;
    margin-right: 15px;
}

.timeline-info {
    flex: 1;
}

.timeline-info h4 {
    margin: 0 0 5px 0;
    color: #2d3748;
}

.timeline-info p {
    margin: 0;
    color: #718096;
    font-size: 0.9rem;
}

.timeline-actions {
    display: flex;
    gap: 8px;
}

.timeline-content {
    background: #f7fafc;
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    color: #4a5568;
}

.mediciones-list {
    background: #f0fff4;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #48bb78;
}

.mediciones-list h5 {
    margin: 0 0 10px 0;
    color: #22543d;
}

.medicion-item {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #c6f6d5;
}

.medicion-item:last-child {
    border-bottom: none;
}

.medicion-item span {
    font-size: 0.85rem;
    color: #2d3748;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #718096;
}

.empty-state .icon {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #4a5568;
}

.btn {
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    font-weight: 600;
}

.btn-primary { background: #667eea; color: white; }
.btn-success { background: #48bb78; color: white; }
.btn-warning { background: #ed8936; color: white; }
.btn-info { background: #4299e1; color: white; }
.btn-danger { background: #e53e3e; color: white; }

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

.badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-warning { background: #faf089; color: #744210; }
.badge-success { background: #c6f6d5; color: #22543d; }
.badge-danger { background: #fed7d7; color: #742a2a; }

.form-control-sm {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
}
</style>
@endsection