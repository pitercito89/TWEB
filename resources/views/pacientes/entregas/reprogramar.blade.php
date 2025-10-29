@extends('layouts.app')

@section('title', 'Reprogramar Entrega - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Reprogramar Entrega</h1>
        <a href="{{ route('paciente.entregas') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            ← Volver
        </a>
    </div>

    <div class="card">
        @if($errors->any())
            <div style="background: #fed7d7; color: #e53e3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Información de la Entrega Actual -->
        <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
            <h4 style="color: #2d3748; margin-bottom: 15px;">📦 Información de la Entrega Actual</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Servicio</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $calendario->contrato->servicio->nombre_servicio }}</div>
                </div>
                <div>
                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Fecha Actual</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $calendario->fecha_entrega->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Dirección</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $calendario->direccion_entrega }}</div>
                </div>
                <div>
                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Estado</div>
                    <div>
                        <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                            {{ $calendario->estado }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('paciente.entregas.actualizar', $calendario->id_calendario) }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label for="fecha_entrega" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Nueva Fecha de Entrega *
                </label>
                <input type="date" id="fecha_entrega" name="fecha_entrega" 
                       value="{{ old('fecha_entrega', $calendario->fecha_entrega->format('Y-m-d')) }}" 
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                <div style="font-size: 0.85rem; color: #718096; margin-top: 5px;">
                    La nueva fecha debe ser al menos 24 horas después de hoy
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="direccion_entrega" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Dirección de Entrega *
                </label>
                <textarea id="direccion_entrega" name="direccion_entrega" 
                          placeholder="Ingresa la dirección completa para la entrega..."
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;"
                          required>{{ old('direccion_entrega', $calendario->direccion_entrega) }}</textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label for="observaciones" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Observaciones (Opcional)
                </label>
                <textarea id="observaciones" name="observaciones" 
                          placeholder="¿Alguna observación especial para la entrega? (ej: timbre no funciona, dejar con vecino, etc.)"
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('observaciones') }}</textarea>
            </div>

            <!-- Términos y Condiciones -->
            <div style="background: #fff5f5; border: 1px solid #fed7d7; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <div style="display: flex; align-items: start; gap: 10px;">
                    <div style="color: #e53e3e; font-size: 1.2rem;">⚠️</div>
                    <div>
                        <div style="font-weight: 600; color: #742a2a; margin-bottom: 5px;">Términos y Condiciones</div>
                        <div style="font-size: 0.9rem; color: #742a2a;">
                            Al reprogramar esta entrega, aceptas que:
                            <ul style="margin: 10px 0 0 20px;">
                                <li>Los cambios deben realizarse con al menos 24 horas de anticipación</li>
                                <li>Las reprogramaciones están sujetas a disponibilidad</li>
                                <li>Debes estar presente en la dirección indicada en la nueva fecha</li>
                                <li>Los cambios múltiples pueden afectar la calidad del producto</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div style="text-align: center;">
                <button type="submit" 
                        style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                    Confirmar Reprogramación
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Establecer la fecha mínima como mañana
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const minDate = tomorrow.toISOString().split('T')[0];
            document.getElementById('fecha_entrega').min = minDate;
        });
    </script>
@endsection