@extends('layouts.app')

@section('title', 'Historial de Consultas - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <h1>📋 Historial de Consultas</h1>
    <p style="color: #718096; margin-top: 5px;">Todas las consultas realizadas</p>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom: 25px;">
    <h3 style="color: #2d3748; margin-bottom: 20px;">🔍 Filtros de Búsqueda</h3>
    
    <form method="GET" action="{{ route('nutricionista.historial_consultas') }}">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
            <div>
                <label for="paciente" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Paciente
                </label>
                <select id="paciente" name="paciente" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todos los pacientes</option>
                    @foreach($pacientes as $paciente)
                    <option value="{{ $paciente->id }}" {{ request('paciente') == $paciente->id ? 'selected' : '' }}>
                        {{ $paciente->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tipo_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Tipo de Consulta
                </label>
                <select id="tipo_consulta" name="tipo_consulta" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todos los tipos</option>
                    @foreach($tiposConsulta as $key => $value)
                    <option value="{{ $key }}" {{ request('tipo_consulta') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fecha_desde" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Fecha Desde
                </label>
                <input type="date" id="fecha_desde" name="fecha_desde" 
                       value="{{ request('fecha_desde') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>

            <div>
                <label for="fecha_hasta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Fecha Hasta
                </label>
                <input type="date" id="fecha_hasta" name="fecha_hasta" 
                       value="{{ request('fecha_hasta') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 0.9rem; margin-right: 10px;">
                🔍 Aplicar Filtros
            </button>
            <a href="{{ route('nutricionista.historial_consultas') }}" 
               style="background: #a0aec0; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
                🗑️ Limpiar
            </a>
        </div>
    </form>
</div>

<!-- Lista de Consultas -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="color: #2d3748;">Lista de Consultas</h3>
        <span style="background: #e2e8f0; color: #4a5568; padding: 6px 12px; border-radius: 15px; font-size: 0.8rem;">
            {{ $consultas->total() }} consultas encontradas
        </span>
    </div>
    
    @if($consultas->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha y Hora</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Paciente</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Tipo</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($consultas as $consulta)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #2d3748;">
                                {{ \Carbon\Carbon::parse($consulta->fecha_consulta)->format('d/m/Y') }}
                            </div>
                            <div style="font-size: 0.85rem; color: #718096;">
                                {{ $consulta->hora_consulta }}
                            </div>
                        </td>
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #2d3748;">
                                {{ $consulta->paciente->name }}
                            </div>
                            <div style="font-size: 0.85rem; color: #718096;">
                                {{ $consulta->paciente->email }}
                            </div>
                        </td>
                        <td style="padding: 12px;">
                            <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                {{ ucfirst(str_replace('_', ' ', $consulta->tipo_consulta)) }}
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            @if($consulta->fecha_consulta < now()->format('Y-m-d') || ($consulta->fecha_consulta == now()->format('Y-m-d') && $consulta->hora_consulta < now()->format('H:i:s')))
                                <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    ✅ Realizada
                                </span>
                            @else
                                <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    ⏱️ Pendiente
                                </span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 5px;">
                                <a href="{{ route('nutricionista.ver_consulta', $consulta->id_consulta) }}" 
                                   style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                    👁️ Ver
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $consultas->appends(request()->query())->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px 20px; color: #718096;">
            <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">📋</div>
            <p style="margin-bottom: 15px;">No se encontraron consultas</p>
            <p style="font-size: 0.9rem; color: #a0aec0;">
                @if(request()->anyFilled(['paciente', 'tipo_consulta', 'fecha_desde', 'fecha_hasta']))
                    Intenta ajustar los filtros de búsqueda
                @else
                    Aún no has realizado consultas
                @endif
            </p>
        </div>
    @endif
</div>
@endsection