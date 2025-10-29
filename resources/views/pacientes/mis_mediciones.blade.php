@extends('layouts.app')

@section('title', 'Mis Mediciones - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mis Mediciones Corporales</h1>
    </div>

    @if($mediciones->count() > 0)
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #bee3f8; color: #3182ce;">⚖️</div>
                <div>
                    <h3>Peso Actual</h3>
                    <p>Última medición</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['pesoActual'] }} kg</div>
            <div style="color: #718096; font-size: 0.9rem;">
                @if($estadisticas['diferenciaPeso'] > 0)
                    <span style="color: #38a169;">↓ {{ $estadisticas['diferenciaPeso'] }} kg</span> desde el inicio
                @elseif($estadisticas['diferenciaPeso'] < 0)
                    <span style="color: #e53e3e;">↑ {{ abs($estadisticas['diferenciaPeso']) }} kg</span> desde el inicio
                @else
                    <span>Sin cambios</span>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #c6f6d5; color: #38a169;">📏</div>
                <div>
                    <h3>IMC</h3>
                    <p>Índice de Masa Corporal</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['imcActual'] ?? 'N/A' }}</div>
            <div style="color: #718096; font-size: 0.9rem;">
                @if($estadisticas['imcActual'])
                    @php
                        $imc = $estadisticas['imcActual'];
                        if ($imc < 18.5) $clase = 'Bajo peso';
                        elseif ($imc < 25) $clase = 'Normal';
                        elseif ($imc < 30) $clase = 'Sobrepeso';
                        elseif ($imc < 35) $clase = 'Obesidad I';
                        elseif ($imc < 40) $clase = 'Obesidad II';
                        else $clase = 'Obesidad III';
                    @endphp
                    {{ $clase }}
                @else
                    No disponible
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #faf089; color: #d69e2e;">📊</div>
                <div>
                    <h3>Total Mediciones</h3>
                    <p>Registros históricos</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['totalMediciones'] }}</div>
            <div style="color: #718096; font-size: 0.9rem;">
                desde {{ $mediciones->last()->fecha_medicion->format('d/m/Y') }}
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #fed7d7; color: #e53e3e;">🎯</div>
                <div>
                    <h3>Objetivo</h3>
                    <p>Peso meta sugerido</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['objetivoPeso'] }} kg</div>
            <div style="color: #718096; font-size: 0.9rem;">
                @if($estadisticas['pesoActual'])
                    @php
                        $diferenciaObjetivo = round($estadisticas['pesoActual'] - $estadisticas['objetivoPeso'], 1);
                    @endphp
                    @if($diferenciaObjetivo > 0)
                        <span style="color: #e53e3e;">{{ $diferenciaObjetivo }} kg por perder</span>
                    @else
                        <span style="color: #38a169;">¡Meta alcanzada! 🎉</span>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Gráfico de Progreso -->
    <div class="card">
        <h3 style="color: #2d3748; margin-bottom: 20px;">📈 Evolución del Peso</h3>
        <div style="background: #f7fafc; padding: 30px; border-radius: 10px;">
            @if($mediciones->count() >= 2)
                <div style="text-align: center; color: #718096;">
                    <div style="font-size: 2rem; margin-bottom: 10px;">📊</div>
                    <p>Gráfico de progreso de peso</p>
                    <p style="font-size: 0.9rem;">(Se mostrarían {{ $mediciones->count() }} mediciones en un gráfico)</p>
                    
                    <!-- Información resumida del progreso -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                        <div style="background: white; padding: 15px; border-radius: 8px;">
                            <div style="font-size: 0.9rem; color: #718096;">Peso Inicial</div>
                            <div style="font-weight: 600; color: #2d3748; font-size: 1.2rem;">
                                {{ $estadisticas['pesoInicial'] }} kg
                            </div>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 8px;">
                            <div style="font-size: 0.9rem; color: #718096;">Peso Actual</div>
                            <div style="font-weight: 600; color: #2d3748; font-size: 1.2rem;">
                                {{ $estadisticas['pesoActual'] }} kg
                            </div>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 8px;">
                            <div style="font-size: 0.9rem; color: #718096;">Cambio Total</div>
                            <div style="font-weight: 600; color: {{ $estadisticas['diferenciaPeso'] > 0 ? '#38a169' : '#e53e3e' }}; font-size: 1.2rem;">
                                {{ $estadisticas['diferenciaPeso'] > 0 ? '-' : '+' }}{{ abs($estadisticas['diferenciaPeso']) }} kg
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div style="text-align: center; padding: 20px; color: #718096;">
                    <div style="font-size: 2rem; margin-bottom: 10px;">📈</div>
                    <p>Se necesitan al menos 2 mediciones para mostrar el gráfico de progreso</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Historial de Mediciones -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">📋 Historial de Mediciones</h3>
            <span style="background: #e2e8f0; color: #4a5568; padding: 6px 12px; border-radius: 15px; font-size: 0.8rem;">
                {{ $mediciones->count() }} registros
            </span>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Peso (kg)</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Altura (m)</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">IMC</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Masa Grasa (%)</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Cintura (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mediciones as $medicion)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px;">
                            <div style="font-weight: 600; color: #2d3748;">
                                {{ $medicion->fecha_medicion->format('d/m/Y') }}
                            </div>
                            @if($medicion->consulta)
                            <div style="font-size: 0.8rem; color: #718096;">
                                Consulta: {{ $medicion->consulta->tipo_consulta }}
                            </div>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            <span style="font-weight: 600; color: #2d3748;">
                                {{ $medicion->peso }}
                            </span>
                        </td>
                        <td style="padding: 12px;">{{ $medicion->altura ?? 'N/A' }}</td>
                        <td style="padding: 12px;">
                            @if($medicion->imc)
                                <span style="font-weight: 600; color: #2d3748;">{{ $medicion->imc }}</span>
                                <div style="font-size: 0.8rem; color: #718096;">
                                    {{ $medicion->clasificacion_imc }}
                                </div>
                            @else
                                <span style="color: #718096;">N/A</span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            {{ $medicion->masa_grasa ? $medicion->masa_grasa . '%' : 'N/A' }}
                        </td>
                        <td style="padding: 12px;">
                            {{ $medicion->circunferencia_cintura ? $medicion->circunferencia_cintura . ' cm' : 'N/A' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @else
    <div class="card">
        <div style="text-align: center; padding: 40px 20px; color: #718096;">
            <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">⚖️</div>
            <p style="margin-bottom: 15px;">No tienes mediciones registradas</p>
            <p style="font-size: 0.9rem; color: #a0aec0; margin-bottom: 20px;">
                Las mediciones aparecerán aquí después de tu primera consulta con el nutricionista.
            </p>
            <a href="{{ route('paciente.citas.crear') }}" 
               style="background: #48bb78; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-block;">
                Agendar Primera Consulta
            </a>
        </div>
    </div>
    @endif
@endsection