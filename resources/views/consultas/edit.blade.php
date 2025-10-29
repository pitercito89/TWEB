@extends('layouts.app')

@section('title', 'Editar Consulta - CareCenter')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>✏️ Editar Consulta - {{ $consulta->paciente->name }}</h2>
        <a href="{{ route('consultas.show', $consulta->id_consulta) }}" class="btn btn-secondary">← Volver</a>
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

        <form action="{{ route('consultas.update', $consulta->id_consulta) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Información de la Consulta -->
            <div class="section-title">📝 Información de la Consulta</div>

            <div class="form-row">
                <div class="form-group">
                    <label>Paciente</label>
                    <input type="text" class="form-control" value="{{ $consulta->paciente->name }}" disabled>
                    <small style="color: #718096;">No se puede cambiar el paciente de una consulta existente</small>
                </div>

                <div class="form-group">
                    <label for="tipo_consulta">Tipo de Consulta *</label>
                    <select id="tipo_consulta" name="tipo_consulta" required class="form-control">
                        <option value="">Selecciona un tipo</option>
                        @foreach($tiposConsulta as $key => $value)
                            <option value="{{ $key }}" {{ old('tipo_consulta', $consulta->tipo_consulta) == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_consulta">Fecha de Consulta *</label>
                    <input type="date" id="fecha_consulta" name="fecha_consulta" 
                           value="{{ old('fecha_consulta', $consulta->fecha_consulta->format('Y-m-d')) }}" 
                           required class="form-control">
                </div>
                <div class="form-group">
                    <label style="color: #718096;">Nutricionista</label>
                    <input type="text" class="form-control" value="{{ $consulta->nutricionista->name }}" disabled>
                </div>
            </div>

            <!-- Diagnóstico y Evaluación -->
            <div class="section-title">🔍 Diagnóstico y Evaluación</div>

            <div class="form-group">
                <label for="antecedentes_clinicos">Antecedentes Clínicos</label>
                <textarea id="antecedentes_clinicos" name="antecedentes_clinicos" 
                          class="form-control" rows="3">{{ old('antecedentes_clinicos', $consulta->antecedentes_clinicos) }}</textarea>
            </div>

            <div class="form-group">
                <label for="habitos_alimenticios">Hábitos Alimenticios</label>
                <textarea id="habitos_alimenticios" name="habitos_alimenticios" 
                          class="form-control" rows="3">{{ old('habitos_alimenticios', $consulta->habitos_alimenticios) }}</textarea>
            </div>

            <div class="form-group">
                <label for="diagnostico">Diagnóstico</label>
                <textarea id="diagnostico" name="diagnostico" 
                          class="form-control" rows="4">{{ old('diagnostico', $consulta->diagnostico) }}</textarea>
            </div>

            <!-- Planificación del Tratamiento -->
            <div class="section-title">🎯 Planificación del Tratamiento</div>

            <div class="form-group">
                <label for="objetivos">Objetivos del Tratamiento</label>
                <textarea id="objetivos" name="objetivos" 
                          class="form-control" rows="3">{{ old('objetivos', $consulta->objetivos) }}</textarea>
            </div>

            <div class="form-group">
                <label for="recomendaciones">Recomendaciones</label>
                <textarea id="recomendaciones" name="recomendaciones" 
                          class="form-control" rows="4">{{ old('recomendaciones', $consulta->recomendaciones) }}</textarea>
            </div>

            <!-- Mediciones -->
            <div class="section-title">⚖️ Mediciones de la Consulta</div>
            
            <div id="mediciones-section">
                @if($consulta->mediciones->count() > 0)
                    @foreach($consulta->mediciones as $index => $medicion)
                    <div class="medicion-form" data-index="{{ $index }}">
                        <div class="medicion-header">
                            <h4>Medición {{ $index + 1 }}</h4>
                            <button type="button" class="btn btn-danger btn-sm remove-medicion" 
                                    onclick="removeMedicion({{ $index }})">🗑️ Eliminar</button>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Fecha de Medición *</label>
                                <input type="date" name="mediciones[{{ $index }}][fecha_medicion]" 
                                       value="{{ $medicion->fecha_medicion->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Tipo de Medición *</label>
                                <select name="mediciones[{{ $index }}][tipo_medicion]" class="form-control" required>
                                    @foreach($tiposMedicion as $key => $value)
                                        <option value="{{ $key }}" {{ $medicion->tipo_medicion == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Peso (kg) *</label>
                                <input type="number" name="mediciones[{{ $index }}][peso]" step="0.01" min="1" max="500"
                                       value="{{ $medicion->peso }}" class="form-control" required placeholder="Ej: 70.5" oninput="calcularIMC(this)">
                            </div>
                            <div class="form-group">
                                <label>Altura (metros) *</label>
                                <input type="number" name="mediciones[{{ $index }}][altura]" step="0.01" min="0.5" max="3"
                                       value="{{ $medicion->altura }}" class="form-control" required placeholder="Ej: 1.75" oninput="calcularIMC(this)">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Masa Muscular (kg)</label>
                                <input type="number" name="mediciones[{{ $index }}][masa_muscular]" step="0.01" min="0"
                                       value="{{ $medicion->masa_muscular }}" class="form-control" placeholder="Ej: 25.5">
                            </div>
                            <div class="form-group">
                                <label>Masa Grasa (%)</label>
                                <input type="number" name="mediciones[{{ $index }}][masa_grasa]" step="0.01" min="0" max="100"
                                       value="{{ $medicion->masa_grasa }}" class="form-control" placeholder="Ej: 22.5">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Circunferencia Cintura (cm)</label>
                                <input type="number" name="mediciones[{{ $index }}][circunferencia_cintura]" step="0.01" min="0"
                                       value="{{ $medicion->circunferencia_cintura }}" class="form-control" placeholder="Ej: 85.5">
                            </div>
                            <div class="form-group">
                                <label>IMC Calculado</label>
                                <div class="imc-display" style="padding: 10px; background: #f7fafc; border-radius: 6px; text-align: center; font-weight: 600;">
                                    {{ $medicion->imc }}
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Observaciones</label>
                            <textarea name="mediciones[{{ $index }}][observaciones]" class="form-control" rows="2">{{ $medicion->observaciones }}</textarea>
                        </div>

                        <input type="hidden" name="mediciones[{{ $index }}][id_medicion]" value="{{ $medicion->id_medicion }}">
                    </div>
                    @endforeach
                @else
                    <div class="empty-mediciones">
                        <div class="icon">⚖️</div>
                        <p>No hay mediciones registradas para esta consulta</p>
                    </div>
                @endif
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-info" onclick="addMedicion()">➕ Agregar Medición</button>
            </div>

            <!-- Acciones Principales -->
            <div class="form-actions main-actions">
                <button type="submit" class="btn btn-success">💾 Actualizar Consulta y Mediciones</button>
                <a href="{{ route('consultas.show', $consulta->id_consulta) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
let medicionIndex = {{ $consulta->mediciones->count() }};

function addMedicion() {
    const template = `
        <div class="medicion-form" data-index="${medicionIndex}">
            <div class="medicion-header">
                <h4>Nueva Medición</h4>
                <button type="button" class="btn btn-danger btn-sm remove-medicion" 
                        onclick="removeMedicion(${medicionIndex})">🗑️ Eliminar</button>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Fecha de Medición *</label>
                    <input type="date" name="mediciones[${medicionIndex}][fecha_medicion]" 
                           value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tipo de Medición *</label>
                    <select name="mediciones[${medicionIndex}][tipo_medicion]" class="form-control" required>
                        <option value="">Selecciona un tipo</option>
                        @foreach($tiposMedicion as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Peso (kg) *</label>
                    <input type="number" name="mediciones[${medicionIndex}][peso]" step="0.01" min="1" max="500"
                           class="form-control" required placeholder="Ej: 70.5" oninput="calcularIMC(this)">
                </div>
                <div class="form-group">
                    <label>Altura (metros) *</label>
                    <input type="number" name="mediciones[${medicionIndex}][altura]" step="0.01" min="0.5" max="3"
                           class="form-control" required placeholder="Ej: 1.75" oninput="calcularIMC(this)">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Masa Muscular (kg)</label>
                    <input type="number" name="mediciones[${medicionIndex}][masa_muscular]" step="0.01" min="0"
                           class="form-control" placeholder="Ej: 25.5">
                </div>
                <div class="form-group">
                    <label>Masa Grasa (%)</label>
                    <input type="number" name="mediciones[${medicionIndex}][masa_grasa]" step="0.01" min="0" max="100"
                           class="form-control" placeholder="Ej: 22.5">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Circunferencia Cintura (cm)</label>
                    <input type="number" name="mediciones[${medicionIndex}][circunferencia_cintura]" step="0.01" min="0"
                           class="form-control" placeholder="Ej: 85.5">
                </div>
                <div class="form-group">
                    <label>IMC Calculado</label>
                    <div class="imc-display" style="padding: 10px; background: #f7fafc; border-radius: 6px; text-align: center; font-weight: 600;">
                        Se calculará automáticamente
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Observaciones</label>
                <textarea name="mediciones[${medicionIndex}][observaciones]" class="form-control" rows="2"
                          placeholder="Observaciones adicionales..."></textarea>
            </div>
        </div>
    `;
    
    document.getElementById('mediciones-section').insertAdjacentHTML('beforeend', template);
    medicionIndex++;
}

function removeMedicion(index) {
    const element = document.querySelector(`.medicion-form[data-index="${index}"]`);
    if (element) {
        element.remove();
    }
}

function calcularIMC(input) {
    const medicionForm = input.closest('.medicion-form');
    const pesoInput = medicionForm.querySelector('input[name*="[peso]"]');
    const alturaInput = medicionForm.querySelector('input[name*="[altura]"]');
    const imcDisplay = medicionForm.querySelector('.imc-display');
    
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
</script>

<style>
/* Los mismos estilos que en create.blade.php más los adicionales para mediciones */
.medicion-form {
    background: #f7fafc;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid #4299e1;
}

.medicion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.medicion-header h4 {
    margin: 0;
    color: #2d3748;
}

.btn-info { background: #4299e1; color: white; }
.btn-danger { background: #e53e3e; color: white; }

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

.main-actions {
    border-top: 2px solid #e2e8f0;
    margin-top: 30px;
}
</style>
@endsection