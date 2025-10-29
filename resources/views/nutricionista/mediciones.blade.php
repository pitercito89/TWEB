@extends('layouts.app')

@section('title', 'Mediciones - ' . $paciente->name)

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>📊 Mediciones de {{ $paciente->name }}</h1>
            <p style="color: #718096; margin-top: 5px;">Seguimiento del progreso del paciente</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('nutricionista.ver_paciente', $paciente->id) }}" 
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

<!-- Estadísticas Rápidas -->
<div class="dashboard-cards" style="margin-bottom: 30px;">
    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #bee3f8; color: #3182ce;">⚖️</div>
            <div>
                <h3>Peso Inicial</h3>
                <p>Primera medición</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['pesoInicial'] ? number_format($estadisticas['pesoInicial'], 1) . ' kg' : 'N/A' }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #c6f6d5; color: #38a169;">📏</div>
            <div>
                <h3>Peso Actual</h3>
                <p>Última medición</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['pesoActual'] ? number_format($estadisticas['pesoActual'], 1) . ' kg' : 'N/A' }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #faf089; color: #d69e2e;">📈</div>
            <div>
                <h3>Cambio</h3>
                <p>Diferencia de peso</p>
            </div>
        </div>
        <div class="card-stats" style="color: {{ $estadisticas['diferenciaPeso'] > 0 ? '#38a169' : '#e53e3e' }};">
            {{ $estadisticas['diferenciaPeso'] > 0 ? '-' : '+' }}{{ abs($estadisticas['diferenciaPeso']) }} kg
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-icon" style="background: #fed7d7; color: #e53e3e;">📋</div>
            <div>
                <h3>Total Mediciones</h3>
                <p>Registros históricos</p>
            </div>
        </div>
        <div class="card-stats">{{ $estadisticas['totalMediciones'] }}</div>
    </div>
</div>

<!-- Formulario para Nueva Medición -->
<div class="card" style="margin-bottom: 25px;">
    <h3 style="color: #2d3748; margin-bottom: 20px;">➕ Nueva Medición</h3>
    
    <form action="{{ route('nutricionista.agregar_medicion', $paciente->id) }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
            <div>
                <label for="fecha_medicion" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Fecha *
                </label>
                <input type="date" id="fecha_medicion" name="fecha_medicion" 
                       value="{{ date('Y-m-d') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>

            <div>
                <label for="tipo_medicion" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Tipo *
                </label>
                <select id="tipo_medicion" name="tipo_medicion" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    <option value="inicial">Inicial</option>
                    <option value="seguimiento" selected>Seguimiento</option>
                    <option value="control">Control</option>
                    <option value="final">Final</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
            <div>
                <label for="peso" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Peso (kg) *
                </label>
                <input type="number" id="peso" name="peso" step="0.1" min="1" max="500"
                       placeholder="Ej: 72.5"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>

            <div>
                <label for="altura" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Altura (m) *
                </label>
                <input type="number" id="altura" name="altura" step="0.01" min="0.5" max="2.5"
                       placeholder="Ej: 1.75"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>

            <div>
                <label for="circunferencia_cintura" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Cintura (cm)
                </label>
                <input type="number" id="circunferencia_cintura" name="circunferencia_cintura" step="0.1" min="1"
                       placeholder="Ej: 85.0"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
            <div>
                <label for="masa_grasa" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Masa Grasa (%)
                </label>
                <input type="number" id="masa_grasa" name="masa_grasa" step="0.1" min="1" max="100"
                       placeholder="Ej: 25.5"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>

            <div>
                <label for="masa_muscular" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Masa Muscular (kg)
                </label>
                <input type="number" id="masa_muscular" name="masa_muscular" step="0.1" min="1"
                       placeholder="Ej: 55.0"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="observaciones" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                Observaciones
            </label>
            <textarea id="observaciones" name="observaciones" 
                      placeholder="Observaciones sobre la medición..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;"></textarea>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background: #48bb78; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                💾 Guardar Medición
            </button>
        </div>
    </form>
</div>

<!-- Historial de Mediciones -->
<div class="card">
    <h3 style="color: #2d3748; margin-bottom: 20px;">📋 Historial de Mediciones</h3>
    
    @if($mediciones->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Tipo</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Peso</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Altura</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">IMC</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Masa Grasa</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Cintura</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mediciones as $medicion)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #2d3748;">
                                {{ \Carbon\Carbon::parse($medicion->fecha_medicion)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td style="padding: 12px;">
                            <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; text-transform: capitalize;">
                                {{ $medicion->tipo_medicion }}
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <span style="font-weight: 600; color: #2d3748;">
                                {{ $medicion->peso_formateado }}
                            </span>
                        </td>
                        <td style="padding: 12px;">{{ $medicion->altura_formateada }}</td>
                        <td style="padding: 12px;">
                            @if($medicion->imc)
                                <span style="font-weight: 600; color: #2d3748;">{{ $medicion->imc_formateado }}</span>
                                <div style="font-size: 0.8rem; color: #718096;">
                                    {{ $medicion->clasificacion_imc }}
                                </div>
                            @else
                                <span style="color: #718096;">N/A</span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            {{ $medicion->masa_grasa_formateada }}
                        </td>
                        <td style="padding: 12px;">
                            {{ $medicion->cintura_formateada }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $mediciones->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px 20px; color: #718096;">
            <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">📊</div>
            <p style="margin-bottom: 15px;">No hay mediciones registradas</p>
            <p style="font-size: 0.9rem; color: #a0aec0;">
                Registra la primera medición usando el formulario superior.
            </p>
        </div>
    @endif
</div>
@endsection