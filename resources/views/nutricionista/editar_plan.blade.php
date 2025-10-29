@extends('layouts.app')

@section('title', 'Editar Plan - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>✏️ Editar Plan Alimentario</h1>
            <p style="color: #718096; margin-top: 5px;">Paciente: {{ $contrato->paciente->name }}</p>
        </div>
        <a href="{{ route('nutricionista.ver_paciente', $contrato->id_paciente) }}" 
           style="background: #a0aec0; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
            ← Volver
        </a>
    </div>
</div>

<div class="card">
    <div style="background: #f0fff4; padding: 20px; border-radius: 10px; margin-bottom: 25px;">
        <h3 style="color: #22543d;">📋 Información del Contrato Actual</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 10px;">
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Paciente</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $contrato->paciente->name }}</div>
            </div>
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Plan Actual</div>
                <div style="font-weight: 600; color: #2d3748;">{{ $contrato->plan->nombre_plan ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Período</div>
                <div style="font-weight: 600; color: #2d3748;">
                    {{ \Carbon\Carbon::parse($contrato->fecha_inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($contrato->fecha_fin)->format('d/m/Y') }}
                </div>
            </div>
            <div>
                <div style="font-size: 0.9rem; color: #718096;">Estado</div>
                <div>
                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                        {{ $contrato->estado }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('nutricionista.actualizar_plan', $contrato->id_contrato) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Selección de Plan y Servicio -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="id_plan" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    📋 Plan Alimentario *
                </label>
                <select id="id_plan" name="id_plan" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    @foreach($planesBase as $plan)
                    <option value="{{ $plan->id_plan }}" {{ $contrato->id_plan == $plan->id_plan ? 'selected' : '' }}>
                        {{ $plan->nombre_plan }} - {{ $plan->duracion_dias }} días
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="id_servicio" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    🛒 Servicio *
                </label>
                <select id="id_servicio" name="id_servicio" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    @foreach($servicios as $servicio)
                    <option value="{{ $servicio->id_servicio }}" {{ $contrato->id_servicio == $servicio->id_servicio ? 'selected' : '' }}>
                        {{ $servicio->nombre_servicio }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Estado del Contrato -->
        <div style="margin-bottom: 20px;">
            <label for="estado" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                📊 Estado del Contrato *
            </label>
            <select id="estado" name="estado" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                <option value="Activo" {{ $contrato->estado == 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Inactivo" {{ $contrato->estado == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                <option value="Suspendido" {{ $contrato->estado == 'Suspendido' ? 'selected' : '' }}>Suspendido</option>
                <option value="Completado" {{ $contrato->estado == 'Completado' ? 'selected' : '' }}>Completado</option>
            </select>
        </div>

        <!-- Calendario de Selección de Días -->
        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 15px; font-weight: 600; color: #2d3748;">
                🗓️ Días de Entrega Actuales *
            </label>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-bottom: 15px;">
                @foreach($diasSemana as $numero => $dia)
                <div class="dia-checkbox-container">
                    <input type="checkbox" 
                           id="dia_{{ $numero }}" 
                           name="dias_entrega[]" 
                           value="{{ $numero }}"
                           class="dia-checkbox"
                           {{ in_array($numero, $diasActuales) ? 'checked' : '' }}>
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
            </div>
        </div>

        <!-- Observaciones -->
        <div style="margin-bottom: 25px;">
            <label for="observaciones" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                📝 Observaciones
            </label>
            <textarea id="observaciones" name="observaciones" 
                      placeholder="Observaciones sobre los cambios realizados..."
                      style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 100px;"></textarea>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                💾 Guardar Cambios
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
            
            // Resaltar botón activo
            botonesRapidos.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>
@endsection