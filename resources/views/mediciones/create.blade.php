@extends('layouts.app')

@section('title', 'Nueva Medición - CareCenter')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>⚖️ Nueva Medición - {{ $paciente->name }}</h2>
        <a href="{{ route('pacientes.show', $paciente->id) }}" class="btn btn-secondary">← Volver al Paciente</a>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div style="background: #fed7d7; color: #e53e3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mediciones.store') }}" method="POST">
            @csrf

            <input type="hidden" name="id_paciente" value="{{ $paciente->id }}">

            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_medicion">Fecha de Medición *</label>
                    <input type="date" id="fecha_medicion" name="fecha_medicion" 
                           value="{{ old('fecha_medicion', date('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="tipo_medicion">Tipo de Medición *</label>
                    <select id="tipo_medicion" name="tipo_medicion" required class="form-control">
                        <option value="">Selecciona un tipo</option>
                        @foreach($tiposMedicion as $key => $value)
                            <option value="{{ $key }}" {{ old('tipo_medicion') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="id_consulta">Asociar a Consulta (Opcional)</label>
                <select id="id_consulta" name="id_consulta" class="form-control">
                    <option value="">Sin consulta asociada</option>
                    @foreach($consultas as $consulta)
                        <option value="{{ $consulta->id_consulta }}" {{ old('id_consulta') == $consulta->id_consulta ? 'selected' : '' }}>
                            {{ $consulta->fecha_consulta->format('d/m/Y') }} - {{ ucfirst($consulta->tipo_consulta) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="section-title">📊 Mediciones Corporales</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="peso">Peso (kg) *</label>
                    <input type="number" id="peso" name="peso" step="0.01" min="1" max="500"
                           value="{{ old('peso') }}" required class="form-control" placeholder="Ej: 70.5">
                </div>

                <div class="form-group">
                    <label for="altura">Altura (metros) *</label>
                    <input type="number" id="altura" name="altura" step="0.01" min="0.5" max="3"
                           value="{{ old('altura') }}" required class="form-control" placeholder="Ej: 1.75">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="masa_muscular">Masa Muscular (kg)</label>
                    <input type="number" id="masa_muscular" name="masa_muscular" step="0.01" min="0"
                           value="{{ old('masa_muscular') }}" class="form-control" placeholder="Ej: 25.5">
                </div>

                <div class="form-group">
                    <label for="masa_grasa">Masa Grasa (%)</label>
                    <input type="number" id="masa_grasa" name="masa_grasa" step="0.01" min="0" max="100"
                           value="{{ old('masa_grasa') }}" class="form-control" placeholder="Ej: 22.5">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="circunferencia_cintura">Circunferencia Cintura (cm)</label>
                    <input type="number" id="circunferencia_cintura" name="circunferencia_cintura" step="0.01" min="0"
                           value="{{ old('circunferencia_cintura') }}" class="form-control" placeholder="Ej: 85.5">
                </div>

                <div class="form-group">
                    <label style="color: #718096;">IMC Calculado</label>
                    <div id="imc-display" style="padding: 10px; background: #f7fafc; border-radius: 6px; text-align: center; font-weight: 600;">
                        Se calculará automáticamente
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="observaciones">Observaciones</label>
                <textarea id="observaciones" name="observaciones" 
                          class="form-control" rows="3" placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Guardar Medición</button>
                <a href="{{ route('pacientes.show', $paciente->id) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pesoInput = document.getElementById('peso');
    const alturaInput = document.getElementById('altura');
    const imcDisplay = document.getElementById('imc-display');

    function calcularIMC() {
        const peso = parseFloat(pesoInput.value);
        const altura = parseFloat(alturaInput.value);

        if (peso && altura && altura > 0) {
            const imc = peso / (altura * altura);
            const imcRedondeado = imc.toFixed(2);
            
            let clasificacion = '';
            let color = '';
            
            if (imc < 18.5) {
                clasificacion = 'Bajo peso';
                color = '#faf089';
            } else if (imc < 25) {
                clasificacion = 'Peso normal';
                color = '#c6f6d5';
            } else if (imc < 30) {
                clasificacion = 'Sobrepeso';
                color = '#fed7d7';
            } else {
                clasificacion = 'Obesidad';
                color = '#e53e3e';
            }
            
            imcDisplay.innerHTML = `${imcRedondeado} - ${clasificacion}`;
            imcDisplay.style.background = color;
            imcDisplay.style.color = imc < 18.5 ? '#744210' : (imc < 25 ? '#22543d' : '#742a2a');
        } else {
            imcDisplay.innerHTML = 'Se calculará automáticamente';
            imcDisplay.style.background = '#f7fafc';
            imcDisplay.style.color = '#4a5568';
        }
    }

    pesoInput.addEventListener('input', calcularIMC);
    alturaInput.addEventListener('input', calcularIMC);
});
</script>

<style>
.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2d3748;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e2e5e9;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2d3748;
    margin: 25px 0 15px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e2e8f0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection