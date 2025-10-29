@extends('layouts.app')

@section('title', 'Nueva Consulta - CareCenter')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>➕ Nueva Consulta con Mediciones</h2>
        <a href="{{ route('consultas.index') }}" class="btn btn-secondary">← Volver</a>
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

        <form action="{{ route('consultas.store') }}" method="POST">
            @csrf

            <!-- Información de la Consulta -->
            <div class="section-title">📝 Información de la Consulta</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_paciente">Paciente *</label>
                    <select id="id_paciente" name="id_paciente" required class="form-control">
                        <option value="">Selecciona un paciente</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}" 
                                {{ old('id_paciente', request('paciente_id')) == $paciente->id ? 'selected' : '' }}>
                                {{ $paciente->name }} - {{ $paciente->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tipo_consulta">Tipo de Consulta *</label>
                    <select id="tipo_consulta" name="tipo_consulta" required class="form-control">
                        <option value="">Selecciona un tipo</option>
                        @foreach($tiposConsulta as $key => $value)
                            <option value="{{ $key }}" {{ old('tipo_consulta') == $key ? 'selected' : '' }}>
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
                           value="{{ old('fecha_consulta', date('Y-m-d')) }}" required class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="hora_consulta">Hora de Consulta *</label>
                    <input type="time" id="hora_consulta" name="hora_consulta" 
                           value="{{ old('hora_consulta', date('H:i')) }}" required class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label style="color: #718096;">Nutricionista</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                </div>
                <div class="form-group">
                    <!-- Espacio vacío para mantener el layout -->
                </div>
            </div>

            <!-- Diagnóstico y Evaluación -->
            <div class="section-title">🔍 Diagnóstico y Evaluación</div>

            <div class="form-group">
                <label for="antecedentes_clinicos">Antecedentes Clínicos</label>
                <textarea id="antecedentes_clinicos" name="antecedentes_clinicos" 
                          class="form-control" rows="3" 
                          placeholder="Antecedentes médicos relevantes del paciente...">{{ old('antecedentes_clinicos') }}</textarea>
            </div>

            <div class="form-group">
                <label for="habitos_alimenticios">Hábitos Alimenticios</label>
                <textarea id="habitos_alimenticios" name="habitos_alimenticios" 
                          class="form-control" rows="3" 
                          placeholder="Descripción de hábitos alimenticios actuales...">{{ old('habitos_alimenticios') }}</textarea>
            </div>

            <div class="form-group">
                <label for="diagnostico">Diagnóstico</label>
                <textarea id="diagnostico" name="diagnostico" 
                          class="form-control" rows="4" 
                          placeholder="Diagnóstico nutricional y observaciones...">{{ old('diagnostico') }}</textarea>
            </div>

            <!-- Planificación del Tratamiento -->
            <div class="section-title">🎯 Planificación del Tratamiento</div>

            <div class="form-group">
                <label for="objetivos">Objetivos del Tratamiento</label>
                <textarea id="objetivos" name="objetivos" 
                          class="form-control" rows="3" 
                          placeholder="Objetivos específicos a alcanzar...">{{ old('objetivos') }}</textarea>
            </div>

            <div class="form-group">
                <label for="recomendaciones">Recomendaciones</label>
                <textarea id="recomendaciones" name="recomendaciones" 
                          class="form-control" rows="4" 
                          placeholder="Recomendaciones nutricionales y plan de acción...">{{ old('recomendaciones') }}</textarea>
            </div>

            <!-- Mediciones -->
            <div class="section-title">⚖️ Mediciones 
                <button type="button" class="btn btn-info btn-sm" onclick="addMedicion()" style="margin-left: 10px;">➕ Agregar Medición</button>
            </div>
            
            <div id="mediciones-section">
                <!-- Las mediciones se agregarán aquí dinámicamente -->
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Guardar Consulta y Mediciones</button>
                <a href="{{ route('consultas.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
let medicionIndex = 0;

function addMedicion() {
    const template = `
        <div class="medicion-form" data-index="${medicionIndex}">
            <div class="medicion-header">
                <h4>Medición ${medicionIndex + 1}</h4>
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
    
    // Si es la primera medición, reemplazar el mensaje vacío
    if (medicionIndex === 0) {
        document.getElementById('mediciones-section').innerHTML = template;
    } else {
        document.getElementById('mediciones-section').insertAdjacentHTML('beforeend', template);
    }
    
    medicionIndex++;
}

function removeMedicion(index) {
    const element = document.querySelector(`.medicion-form[data-index="${index}"]`);
    if (element) {
        element.remove();
        
        // Si no quedan mediciones, mostrar mensaje vacío
        if (document.querySelectorAll('.medicion-form').length === 0) {
            document.getElementById('mediciones-section').innerHTML = `
                <div class="empty-mediciones">
                    <div class="icon">⚖️</div>
                    <p>No hay mediciones agregadas</p>
                    <small>Puedes agregar mediciones después de crear la consulta</small>
                </div>
            `;
            medicionIndex = 0;
        }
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

// Agregar una medición automáticamente al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    addMedicion();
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
    margin: 30px 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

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

.empty-mediciones {
    text-align: center;
    padding: 40px 20px;
    color: #718096;
    background: #f7fafc;
    border-radius: 8px;
    border: 2px dashed #cbd5e0;
}

.empty-mediciones .icon {
    font-size: 2rem;
    margin-bottom: 10px;
    opacity: 0.5;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e2e8f0;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    font-weight: 600;
}

.btn-success { background: #48bb78; color: white; }
.btn-info { background: #4299e1; color: white; }
.btn-danger { background: #e53e3e; color: white; }
.btn-secondary { background: #a0aec0; color: white; }

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .medicion-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
    
    .section-title {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
}
</style>
@endsection