@extends('layouts.app')

@section('title', 'Asignar Plan - CareCenter')

@section('content')
<div class="header">
    <h1>Asignar Plan Alimentario</h1>
</div>

<div class="card">
    <div style="background: #f0fff4; padding: 20px; border-radius: 10px; margin-bottom: 25px;">
        <h3 style="color: #22543d;">👤 Paciente: {{ $paciente->name }}</h3>
        <p style="color: #38a169; margin: 5px 0;">📧 {{ $paciente->email }}</p>
        <p style="color: #38a169; margin: 5px 0;">📞 {{ $paciente->telefono ?? 'Sin teléfono' }}</p>
    </div>

    <form action="{{ route('nutricionista.guardar_plan', $paciente->id) }}" method="POST" id="formAsignarPlan">
        @csrf
        
        <!-- Selección de Plan -->
        <div style="margin-bottom: 25px;">
            <label for="id_plan" style="display: block; margin-bottom: 8px; font-weight: 600;">
                📋 Seleccionar Plan Base *
            </label>
            <select id="id_plan" name="id_plan" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                <option value="">Seleccionar plan...</option>
                @foreach($planesBase as $plan)
                <option value="{{ $plan->id_plan }}" data-dias="{{ $plan->dias_semana ? json_encode($plan->dias_semana) : '[]' }}">
                    {{ $plan->nombre_plan }} - {{ $plan->duracion_dias }} días
                    ({{ number_format($plan->calorias_totales) }} kcal)
                </option>
                @endforeach
            </select>
        </div>

        <!-- Fecha de Inicio -->
        <div style="margin-bottom: 25px;">
            <label for="fecha_inicio" style="display: block; margin-bottom: 8px; font-weight: 600;">
                📅 Fecha de Inicio *
            </label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" 
                   value="{{ old('fecha_inicio', date('Y-m-d', strtotime('+1 day'))) }}"
                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
        </div>

        <!-- Duración en Semanas -->
        <div style="margin-bottom: 25px;">
            <label for="duracion_semanas" style="display: block; margin-bottom: 8px; font-weight: 600;">
                ⏱️ Duración del Plan *
            </label>
            <select id="duracion_semanas" name="duracion_semanas" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                <option value="1">1 semana</option>
                <option value="2" selected>2 semanas</option>
                <option value="3">3 semanas</option>
                <option value="4">4 semanas (1 mes)</option>
                <option value="6">6 semanas</option>
                <option value="8">8 semanas (2 meses)</option>
                <option value="12">12 semanas (3 meses)</option>
            </select>
        </div>

        <!-- Calendario de Selección de Días -->
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 15px; font-weight: 600;">
                🗓️ Seleccionar Días de Entrega/Servicio *
            </label>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-bottom: 15px;">
                @foreach($diasSemana as $index => $dia)
                @php $numero = $index + 1; @endphp
                <div class="dia-checkbox-container">
                    <input type="checkbox" 
                           id="dia_{{ $numero }}" 
                           name="dias_entrega[]" 
                           value="{{ $numero }}"
                           class="dia-checkbox"
                           {{ in_array($numero, [1,2,3,4,5]) ? 'checked' : '' }}>
                    <label for="dia_{{ $numero }}" class="dia-label">
                        <div class="dia-icon">
                            @switch($numero)
                                @case(1) 📅 @break
                                @case(2) 🔵 @break
                                @case(3) 🌟 @break
                                @case(4) 🎯 @break
                                @case(5) ⭐ @break
                                @case(6) 🎉 @break
                                @case(7) 🌈 @break
                            @endswitch
                        </div>
                        <span>{{ $dia }}</span>
                    </label>
                </div>
                @endforeach
            </div>

            <!-- Botones de selección rápida -->
            <div style="display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap;">
                <button type="button" class="btn-seleccion-rapida" data-dias="[1,2,3,4,5]">
                    Lunes a Viernes
                </button>
                <button type="button" class="btn-seleccion-rapida" data-dias="[1,2,3,4,5,6]">
                    Lunes a Sábado
                </button>
                <button type="button" class="btn-seleccion-rapida" data-dias="[1,3,5]">
                    Lunes, Miércoles, Viernes
                </button>
                <button type="button" class="btn-seleccion-rapida" data-dias="[2,4,6]">
                    Martes, Jueves, Sábado
                </button>
                <button type="button" class="btn-seleccion-rapida" data-dias="[1,2,3,4,5,6,7]">
                    Todos los días
                </button>
            </div>

            <!-- Resumen de selección -->
            <div id="resumen-dias" style="background: #f7fafc; padding: 15px; border-radius: 8px; display: none;">
                <h4 style="color: #2d3748; margin-bottom: 10px;">📊 Resumen de Entregas</h4>
                <p style="color: #718096; margin: 0;" id="texto-resumen"></p>
            </div>
        </div>

        <!-- Observaciones -->
        <div style="margin-bottom: 25px;">
            <label for="observaciones" style="display: block; margin-bottom: 8px; font-weight: 600;">
                📝 Observaciones y Recomendaciones
            </label>
            <textarea id="observaciones" name="observaciones" 
                      placeholder="Recomendaciones específicas para este paciente, alergias, preferencias alimenticias..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 100px;">{{ old('observaciones') }}</textarea>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background: #48bb78; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                💼 Asignar Plan al Paciente
            </button>
        </div>
    </form>
</div>

<style>
.dia-checkbox-container {
    position: relative;
}

.dia-checkbox {
    display: none;
}

.dia-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px 10px;
    background: #f7fafc;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.dia-checkbox:checked + .dia-label {
    background: #c6f6d5;
    border-color: #48bb78;
    color: #22543d;
}

.dia-icon {
    font-size: 1.5rem;
    margin-bottom: 5px;
}

.btn-seleccion-rapida {
    background: #edf2f7;
    border: 1px solid #cbd5e0;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-seleccion-rapida:hover {
    background: #e2e8f0;
}

.btn-seleccion-rapida.active {
    background: #bee3f8;
    border-color: #4299e1;
    color: #2b6cb0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.dia-checkbox');
    const botonesRapidos = document.querySelectorAll('.btn-seleccion-rapida');
    const resumenDiv = document.getElementById('resumen-dias');
    const textoResumen = document.getElementById('texto-resumen');
    const selectPlan = document.getElementById('id_plan');

    // Actualizar resumen de días seleccionados
    function actualizarResumen() {
        const diasSeleccionados = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => parseInt(cb.value))
            .sort((a, b) => a - b);

        if (diasSeleccionados.length === 0) {
            resumenDiv.style.display = 'none';
            return;
        }

        const nombresDias = diasSeleccionados.map(dia => {
            const diasMap = {1: 'Lunes', 2: 'Martes', 3: 'Miércoles', 4: 'Jueves', 5: 'Viernes', 6: 'Sábado', 7: 'Domingo'};
            return diasMap[dia];
        });

        const duracionSemanas = document.getElementById('duracion_semanas').value;
        const totalEntregas = diasSeleccionados.length * duracionSemanas;

        textoResumen.innerHTML = `
            <strong>Días seleccionados:</strong> ${nombresDias.join(', ')}<br>
            <strong>Total de entregas:</strong> ${totalEntregas} entregas programadas<br>
            <strong>Frecuencia:</strong> ${diasSeleccionados.length} días por semana
        `;
        resumenDiv.style.display = 'block';
    }

    // Selección rápida de días
    botonesRapidos.forEach(btn => {
        btn.addEventListener('click', function() {
            const dias = JSON.parse(this.dataset.dias);
            
            // Desmarcar todos
            checkboxes.forEach(cb => cb.checked = false);
            
            // Marcar los días del patrón
            dias.forEach(dia => {
                const checkbox = document.getElementById(`dia_${dia}`);
                if (checkbox) checkbox.checked = true;
            });

            actualizarResumen();
            
            // Resaltar botón activo
            botonesRapidos.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Actualizar resumen cuando cambien los checkboxes o la duración
    checkboxes.forEach(cb => {
        cb.addEventListener('change', actualizarResumen);
    });

    document.getElementById('duracion_semanas').addEventListener('change', actualizarResumen);

    // Cargar días predefinidos del plan seleccionado
    selectPlan.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const diasPlan = JSON.parse(selectedOption.dataset.dias || '[]');
        
        if (diasPlan.length > 0) {
            checkboxes.forEach(cb => cb.checked = false);
            diasPlan.forEach(dia => {
                const checkbox = document.getElementById(`dia_${dia}`);
                if (checkbox) checkbox.checked = true;
            });
            actualizarResumen();
        }
    });

    // Inicializar resumen
    actualizarResumen();
});
</script>
@endsection