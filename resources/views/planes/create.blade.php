@extends('layouts.app')

@section('title', 'Nuevo Plan Alimenticio - CareCenter')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>🍽️ Nuevo Plan Alimenticio</h2>
        <a href="{{ route('planes.index') }}" class="btn btn-secondary">← Volver</a>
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

        <form action="{{ route('planes.store') }}" method="POST">
            @csrf

            <!-- Información Básica del Plan -->
            <div class="section-title">📝 Información del Plan</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nombre_plan">Nombre del Plan *</label>
                    <input type="text" id="nombre_plan" name="nombre_plan" 
                           value="{{ old('nombre_plan') }}" required class="form-control" 
                           placeholder="Ej: Plan Keto, Plan Vegetariano, Plan Bajo en Carbohidratos">
                </div>

                <div class="form-group">
                    <label for="costo">Costo ($) *</label>
                    <input type="number" id="costo" name="costo" step="0.01" min="0"
                           value="{{ old('costo') }}" required class="form-control" 
                           placeholder="Ej: 150.00">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="duracion_dias">Duración *</label>
                    <select id="duracion_dias" name="duracion_dias" required class="form-control">
                        <option value="">Selecciona duración</option>
                        @foreach($duraciones as $key => $value)
                            <option value="{{ $key }}" {{ old('duracion_dias') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tiempos_comida_dia">Tiempos de Comida por Día *</label>
                    <select id="tiempos_comida_dia" name="tiempos_comida_dia" required class="form-control">
                        <option value="">Selecciona tiempos</option>
                        @foreach($tiemposComida as $key => $value)
                            <option value="{{ $key }}" {{ old('tiempos_comida_dia') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción del Plan</label>
                <textarea id="descripcion" name="descripcion" 
                          class="form-control" rows="3" 
                          placeholder="Descripción detallada del plan alimenticio...">{{ old('descripcion') }}</textarea>
            </div>

            <div class="form-group">
                <label for="calorias_totales">Calorías Totales (Opcional)</label>
                <input type="number" id="calorias_totales" name="calorias_totales" min="0"
                       value="{{ old('calorias_totales') }}" class="form-control" 
                       placeholder="Ej: 1800">
            </div>

            <!-- Configuración de Recetas -->
            <div class="section-title">🍎 Configuración de Recetas</div>

            <div id="recetas-section">
                <!-- Las recetas se agregarán aquí dinámicamente -->
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-info" onclick="addReceta()">➕ Agregar Receta</button>
            </div>

            <!-- Acciones Principales -->
            <div class="form-actions main-actions">
                <button type="submit" class="btn btn-success">💾 Guardar Plan</button>
                <a href="{{ route('planes.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
let recetaIndex = 0;
const tiemposComida = {
    'desayuno': 'Desayuno',
    'media_manana': 'Media Mañana', 
    'almuerzo': 'Almuerzo',
    'merienda': 'Merienda',
    'cena': 'Cena',
    'post_cena': 'Post Cena'
};
const diasSemana = {
    1: 'Lunes',
    2: 'Martes',
    3: 'Miércoles',
    4: 'Jueves',
    5: 'Viernes',
    6: 'Sábado',
    7: 'Domingo'
};

function addReceta() {
    const template = `
        <div class="receta-form" data-index="${recetaIndex}">
            <div class="receta-header">
                <h4>Receta ${recetaIndex + 1}</h4>
                <button type="button" class="btn btn-danger btn-sm remove-receta" 
                        onclick="removeReceta(${recetaIndex})">🗑️ Eliminar</button>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Receta *</label>
                    <select name="recetas[${recetaIndex}][id_receta]" class="form-control" required>
                        <option value="">Selecciona una receta</option>
                        @foreach($recetas as $receta)
                            <option value="{{ $receta->id_receta }}" data-calorias="{{ $receta->calorias }}" data-proteinas="{{ $receta->proteinas }}" data-carbohidratos="{{ $receta->carbohidratos }}" data-grasas="{{ $receta->grasas }}">
                                {{ $receta->nombre_receta }} ({{ $receta->calorias }} cal)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tiempo de Comida *</label>
                    <select name="recetas[${recetaIndex}][tiempo_comida]" class="form-control" required>
                        <option value="">Selecciona tiempo</option>
                        ${Object.entries(tiemposComida).map(([key, value]) => 
                            `<option value="${key}">${value}</option>`
                        ).join('')}
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Día de la Semana *</label>
                    <select name="recetas[${recetaIndex}][dia_semana]" class="form-control" required>
                        <option value="">Selecciona día</option>
                        ${Object.entries(diasSemana).map(([key, value]) => 
                            `<option value="${key}">${value}</option>`
                        ).join('')}
                    </select>
                </div>

                <div class="form-group">
                    <label>Porciones *</label>
                    <input type="number" name="recetas[${recetaIndex}][porciones]" min="1" max="10" 
                           value="1" class="form-control" required>
                </div>
            </div>

            <div class="receta-info" style="background: #f7fafc; padding: 10px; border-radius: 6px; margin-top: 10px; display: none;">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; font-size: 0.85rem;">
                    <div><strong>Calorías:</strong> <span class="info-calorias">0</span> cal</div>
                    <div><strong>Proteínas:</strong> <span class="info-proteinas">0</span> g</div>
                    <div><strong>Carbohidratos:</strong> <span class="info-carbohidratos">0</span> g</div>
                    <div><strong>Grasas:</strong> <span class="info-grasas">0</span> g</div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('recetas-section').insertAdjacentHTML('beforeend', template);
    
    // Agregar evento para mostrar información nutricional
    const select = document.querySelector(`[name="recetas[${recetaIndex}][id_receta]"]`);
    select.addEventListener('change', function() {
        mostrarInfoNutricional(this);
    });
    
    recetaIndex++;
}

function removeReceta(index) {
    const element = document.querySelector(`.receta-form[data-index="${index}"]`);
    if (element) {
        element.remove();
    }
}

function mostrarInfoNutricional(select) {
    const option = select.options[select.selectedIndex];
    const recetaForm = select.closest('.receta-form');
    const infoDiv = recetaForm.querySelector('.receta-info');
    
    if (option.value) {
        const calorias = option.getAttribute('data-calorias') || '0';
        const proteinas = option.getAttribute('data-proteinas') || '0';
        const carbohidratos = option.getAttribute('data-carbohidratos') || '0';
        const grasas = option.getAttribute('data-grasas') || '0';
        
        recetaForm.querySelector('.info-calorias').textContent = calorias;
        recetaForm.querySelector('.info-proteinas').textContent = proteinas;
        recetaForm.querySelector('.info-carbohidratos').textContent = carbohidratos;
        recetaForm.querySelector('.info-grasas').textContent = grasas;
        
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
    }
}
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
}

.receta-form {
    background: #f7fafc;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 4px solid #48bb78;
}

.receta-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.receta-header h4 {
    margin: 0;
    color: #2d3748;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
    padding-top: 20px;
}

.main-actions {
    border-top: 2px solid #e2e8f0;
    margin-top: 30px;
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
    
    .receta-header {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }
}
</style>
@endsection