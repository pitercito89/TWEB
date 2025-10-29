@extends('layouts.app')

@section('title', 'Registrar Consulta y Mediciones - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Registrar Consulta y Mediciones de {{ $paciente->name }}</h1>
        <a href="{{ route('nutricionista.ver_paciente', $paciente->id) }}" 
           class="btn" style="background: #a0aec0; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none;">
            ← Volver
        </a>
    </div>
</div>

{{-- Mensajes de error --}}
@if($errors->any())
    <div style="background: #fed7d7; color: #e53e3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px;">

    {{-- Formulario Registrar Consulta --}}
    <div class="card">
        <h2 style="margin-bottom: 20px;">➕ Registrar Consulta</h2>
        <form action="{{ route('nutricionista.guardar_consulta', $paciente->id) }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="tipo_consulta">Tipo de Consulta *</label>
                    <select id="tipo_consulta" name="tipo_consulta" required style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                        <option value="">Seleccionar tipo</option>
                        @foreach($tiposConsulta as $key => $value)
                            <option value="{{ $key }}" {{ old('tipo_consulta') == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="fecha_consulta">Fecha *</label>
                    <input type="date" id="fecha_consulta" name="fecha_consulta" 
                           value="{{ old('fecha_consulta', now()->format('Y-m-d')) }}" 
                           required style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="hora_consulta">Hora *</label>
                <input type="time" id="hora_consulta" name="hora_consulta" 
                       value="{{ old('hora_consulta', '09:00') }}" 
                       required style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
            </div>

            <div style="margin-bottom: 20px;">
                <label for="antecedentes_clinicos">Antecedentes Clínicos</label>
                <textarea id="antecedentes_clinicos" name="antecedentes_clinicos" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('antecedentes_clinicos') }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="habitos_alimenticios">Hábitos Alimenticios</label>
                <textarea id="habitos_alimenticios" name="habitos_alimenticios" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('habitos_alimenticios') }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="diagnostico">Diagnóstico</label>
                <textarea id="diagnostico" name="diagnostico" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('diagnostico') }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="objetivos">Objetivos</label>
                <textarea id="objetivos" name="objetivos" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('objetivos') }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="recomendaciones">Recomendaciones</label>
                <textarea id="recomendaciones" name="recomendaciones" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('recomendaciones') }}</textarea>
            </div>

            <div style="text-align:center;">
                <button type="submit" style="background:#667eea; color:white; padding:12px 30px; border-radius:8px; border:none; cursor:pointer;">Guardar Consulta</button>
            </div>
        </form>
    </div>

    {{-- Formulario Registrar Medición --}}
    <div class="card">
        <h2 style="margin-bottom: 20px;">➕ Registrar Medición</h2>
        <form action="{{ route('nutricionista.agregar_medicion', $paciente->id) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:15px; margin-bottom:20px;">
                <div>
                    <label for="fecha_medicion">Fecha *</label>
                    <input type="date" id="fecha_medicion" name="fecha_medicion" 
                           value="{{ old('fecha_medicion', date('Y-m-d')) }}" 
                           required style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>

                <div>
                    <label for="tipo_medicion">Tipo *</label>
                    <select id="tipo_medicion" name="tipo_medicion" required style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                        <option value="inicial" {{ old('tipo_medicion') == 'inicial' ? 'selected' : '' }}>Inicial</option>
                        <option value="seguimiento" {{ old('tipo_medicion', 'seguimiento') == 'seguimiento' ? 'selected' : '' }}>Seguimiento</option>
                        <option value="control" {{ old('tipo_medicion') == 'control' ? 'selected' : '' }}>Control</option>
                        <option value="final" {{ old('tipo_medicion') == 'final' ? 'selected' : '' }}>Final</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:15px; margin-bottom:20px;">
                <div>
                    <label for="peso">Peso (kg) *</label>
                    <input type="number" id="peso" name="peso" step="0.1" min="1" max="500" 
                           value="{{ old('peso') }}" required 
                           style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
                <div>
                    <label for="altura">Altura (m) *</label>
                    <input type="number" id="altura" name="altura" step="0.01" min="0.5" max="2.5" 
                           value="{{ old('altura') }}" required 
                           style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
                <div>
                    <label for="circunferencia_cintura">Cintura (cm)</label>
                    <input type="number" id="circunferencia_cintura" name="circunferencia_cintura" step="0.1" 
                           value="{{ old('circunferencia_cintura') }}" 
                           style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:15px; margin-bottom:20px;">
                <div>
                    <label for="masa_grasa">Masa Grasa (%)</label>
                    <input type="number" id="masa_grasa" name="masa_grasa" step="0.1" min="1" max="100" 
                           value="{{ old('masa_grasa') }}" 
                           style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
                <div>
                    <label for="masa_muscular">Masa Muscular (kg)</label>
                    <input type="number" id="masa_muscular" name="masa_muscular" step="0.1" min="1" 
                           value="{{ old('masa_muscular') }}" 
                           style="width:100%; padding:10px; border-radius:6px; border: 1px solid #e2e8f0;">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="observaciones">Observaciones</label>
                <textarea id="observaciones" name="observaciones" 
                          style="width:100%; padding:10px; border-radius:6px; min-height:80px; border: 1px solid #e2e8f0;">{{ old('observaciones') }}</textarea>
            </div>

            <div style="text-align:center;">
                <button type="submit" style="background:#48bb78; color:white; padding:12px 30px; border-radius:8px; border:none; cursor:pointer;">Guardar Medición</button>
            </div>
        </form>
    </div>

</div>

{{-- Historial de Consultas --}}
<div class="card" style="margin-bottom: 30px; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 20px;">📋 Consultas Registradas</h2>
    @if($consultas->count() > 0)
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f7fafc;">
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Fecha</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Hora</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Tipo</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultas as $consulta)
                @php 
                    $fechaConsulta = \Carbon\Carbon::parse($consulta->fecha_consulta); 
                    $esPasada = $fechaConsulta->isPast(); 
                @endphp
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $fechaConsulta->format('d/m/Y') }}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $consulta->hora_consulta }}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $tiposConsulta[$consulta->tipo_consulta] ?? ucfirst($consulta->tipo_consulta) }}</td>
                    <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">
                        @if($esPasada)
                            <span style="color:#e53e3e; font-weight:500;">Pasada</span>
                        @else
                            <span style="color:#38a169; font-weight:500;">Pendiente</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p style="text-align:center; color:#718096; padding: 20px;">No hay consultas registradas.</p>
    @endif
</div>

{{-- Historial de Mediciones --}}
<div class="card" style="padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 20px;">📊 Historial de Mediciones</h2>
    @if($mediciones->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f7fafc;">
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Fecha</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Tipo</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Peso</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Altura</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">IMC</th>
                        <th style="padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0;">Masa Grasa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mediciones as $medicion)
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ \Carbon\Carbon::parse($medicion->fecha_medicion)->format('d/m/Y') }}</td>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ ucfirst($medicion->tipo_medicion) }}</td>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $medicion->peso ?? 'N/A' }} kg</td>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $medicion->altura ?? 'N/A' }} m</td>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $medicion->imc ?? 'N/A' }}</td>
                        <td style="padding: 12px; border-bottom: 1px solid #e2e8f0;">{{ $medicion->masa_grasa ?? 'N/A' }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:20px;">{{ $mediciones->links() }}</div>
    @else
        <p style="text-align:center; color:#718096; padding: 20px;">No hay mediciones registradas.</p>
    @endif
</div>

<style>
.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2d3748;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calcular IMC automáticamente
    const pesoInput = document.getElementById('peso');
    const alturaInput = document.getElementById('altura');
    
    function calcularIMC() {
        const peso = parseFloat(pesoInput.value);
        const altura = parseFloat(alturaInput.value);
        
        if (peso && altura && altura > 0) {
            const imc = peso / (altura * altura);
            // Puedes mostrar el IMC en un campo o alerta si quieres
            console.log('IMC calculado:', imc.toFixed(2));
        }
    }
    
    if (pesoInput && alturaInput) {
        pesoInput.addEventListener('input', calcularIMC);
        alturaInput.addEventListener('input', calcularIMC);
    }
});
</script>
@endsection