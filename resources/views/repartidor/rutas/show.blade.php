@extends('layouts.app')

@section('title', 'Ruta #' . $ruta->id_ruta . ' - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <div>
            <h1>Ruta de Entrega #{{ $ruta->id_ruta }}</h1>
            <p style="color: #718096; margin-top: 5px;">
                Fecha: {{ $ruta->fecha_entrega->format('d/m/Y') }} | 
                Creada: {{ $ruta->created_at->format('d/m/Y H:i') }}
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('rutas-entrega.index') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
                ← Volver
            </a>
            @if($ruta->estado == 'Planificada')
                <form action="{{ route('rutas-entrega.iniciar', $ruta->id_ruta) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn" style="background: #48bb78; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px; border: none; cursor: pointer;">
                        🚚 Iniciar Ruta
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <!-- Información Principal -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
                📦 Paquetes de la Ruta
            </h3>

            @if($ruta->detalles->count() > 0)
                <div style="display: grid; gap: 15px;">
                    @foreach($ruta->detalles->sortBy('orden_entrega') as $detalle)
                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                        <div style="background: #f7fafc; padding: 15px; border-bottom: 1px solid #e2e8f0;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                                        📍 Orden {{ $detalle->orden_entrega }} - Paquete #{{ $detalle->paquete->numero_identificacion }}
                                    </div>
                                    <div style="font-size: 0.85rem; color: #718096;">
                                        {{ $detalle->paquete->calendario->direccion_entrega ?? 'Dirección no especificada' }}
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    @if($detalle->estado_entrega == 'Pendiente')
                                        <span style="background: #faf089; color: #744210; padding: 6px 12px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            ⏱️ Pendiente
                                        </span>
                                    @elseif($detalle->estado_entrega == 'Entregado')
                                        <span style="background: #c6f6d5; color: #22543d; padding: 6px 12px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            ✅ Entregado
                                        </span>
                                    @else
                                        <span style="background: #fed7d7; color: #742a2a; padding: 6px 12px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            ❌ Fallido
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div style="padding: 15px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Cliente</div>
                                    <div style="font-weight: 600; color: #2d3748;">
                                        {{ $detalle->paquete->calendario->contrato->paciente->name ?? 'Cliente no especificado' }}
                                    </div>
                                </div>
                                <div>
                                    <div style="font-size: 0.9rem; color: #4a5568; margin-bottom: 5px;">Teléfono</div>
                                    <div style="font-weight: 600; color: #2d3748;">
                                        {{ $detalle->paquete->calendario->contrato->paciente->telefono ?? 'No especificado' }}
                                    </div>
                                </div>
                            </div>

                            @if($detalle->estado_entrega == 'Fallido' && $detalle->observaciones)
                                <div style="background: #fff5f5; border: 1px solid #fed7d7; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
                                    <div style="font-size: 0.9rem; color: #742a2a; font-weight: 600;">Motivo de no entrega:</div>
                                    <div style="font-size: 0.85rem; color: #742a2a;">{{ $detalle->observaciones }}</div>
                                </div>
                            @endif

                            @if($detalle->estado_entrega == 'Entregado' && $detalle->hora_entrega)
                                <div style="background: #f0fff4; border: 1px solid #9ae6b4; padding: 10px; border-radius: 6px; margin-bottom: 15px;">
                                    <div style="font-size: 0.9rem; color: #22543d; font-weight: 600;">Entregado a las:</div>
                                    <div style="font-size: 0.85rem; color: #22543d;">{{ $detalle->hora_entrega->format('H:i') }}</div>
                                </div>
                            @endif

                            <!-- Formulario para actualizar estado -->
                            @if($ruta->estado == 'En Curso' && $detalle->estado_entrega != 'Entregado')
                            <form action="{{ route('rutas-entrega.actualizar-entrega', $detalle->id_detalle_ruta) }}" method="POST">
                                @csrf
                                <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items: end;">
                                    <div>
                                        <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: #4a5568; font-weight: 600;">
                                            Estado de entrega
                                        </label>
                                        <select name="estado_entrega" style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem;" required>
                                            <option value="Pendiente" {{ $detalle->estado_entrega == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="Entregado" {{ $detalle->estado_entrega == 'Entregado' ? 'selected' : '' }}>Entregado</option>
                                            <option value="Fallido" {{ $detalle->estado_entrega == 'Fallido' ? 'selected' : '' }}>No Entregado</option>
                                        </select>
                                    </div>
                                    <div id="observaciones-container-{{ $detalle->id_detalle_ruta }}" style="display: none;">
                                        <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: #4a5568; font-weight: 600;">
                                            Motivo de no entrega *
                                        </label>
                                        <textarea name="observaciones" placeholder="Explique por qué no se pudo entregar..." 
                                                  style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; resize: vertical; min-height: 60px;"></textarea>
                                    </div>
                                    <div>
                                        <button type="submit" 
                                                style="background: #667eea; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                                            Actualizar
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const select = document.querySelector('select[name="estado_entrega"]');
                                    const observacionesContainer = document.getElementById('observaciones-container-{{ $detalle->id_detalle_ruta }}');
                                    
                                    function toggleObservaciones() {
                                        if (select.value === 'Fallido') {
                                            observacionesContainer.style.display = 'block';
                                        } else {
                                            observacionesContainer.style.display = 'none';
                                        }
                                    }
                                    
                                    select.addEventListener('change', toggleObservaciones);
                                    toggleObservaciones(); // Ejecutar al cargar
                                });
                            </script>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 40px 20px; color: #718096;">
                    <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">📦</div>
                    <p>No hay paquetes en esta ruta</p>
                </div>
            @endif
        </div>

        <!-- Panel de Control -->
        <div>
            <!-- Información de la Ruta -->
            <div class="card" style="margin-bottom: 20px;">
                <h4 style="color: #2d3748; margin-bottom: 15px;">📋 Información de la Ruta</h4>
                <div style="display: grid; gap: 12px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Estado:</span>
                        <span>
                            @if($ruta->estado == 'Planificada')
                                <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                                    📋 {{ $ruta->estado }}
                                </span>
                            @elseif($ruta->estado == 'En Curso')
                                <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                                    🚚 {{ $ruta->estado }}
                                </span>
                            @else
                                <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                                    ✅ {{ $ruta->estado }}
                                </span>
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Hora Inicio:</span>
                        <span style="font-weight: 600; color: #2d3748;">
                            {{ $ruta->hora_inicio ? $ruta->hora_inicio->format('H:i') : '--:--' }}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Hora Fin:</span>
                        <span style="font-weight: 600; color: #2d3748;">
                            {{ $ruta->hora_fin ? $ruta->hora_fin->format('H:i') : '--:--' }}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Kilómetros:</span>
                        <span style="font-weight: 600; color: #2d3748;">
                            {{ $ruta->kilometros_recorridos ?? '0' }} km
                        </span>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="card" style="margin-bottom: 20px;">
                <h4 style="color: #2d3748; margin-bottom: 15px;">📊 Estadísticas</h4>
                <div style="display: grid; gap: 10px;">
                    @php
                        $total = $ruta->detalles->count();
                        $entregados = $ruta->detalles->where('estado_entrega', 'Entregado')->count();
                        $pendientes = $ruta->detalles->where('estado_entrega', 'Pendiente')->count();
                        $fallidos = $ruta->detalles->where('estado_entrega', 'Fallido')->count();
                    @endphp
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Total Paquetes:</span>
                        <span style="font-weight: 600; color: #2d3748;">{{ $total }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #48bb78;">Entregados:</span>
                        <span style="font-weight: 600; color: #48bb78;">{{ $entregados }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #d69e2e;">Pendientes:</span>
                        <span style="font-weight: 600; color: #d69e2e;">{{ $pendientes }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #e53e3e;">No Entregados:</span>
                        <span style="font-weight: 600; color: #e53e3e;">{{ $fallidos }}</span>
                    </div>
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #4a5568;">Progreso:</span>
                            <span style="font-weight: 600; color: #2d3748;">
                                {{ $total > 0 ? round(($entregados / $total) * 100) : 0 }}%
                            </span>
                        </div>
                        <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 3px; margin-top: 5px; overflow: hidden;">
                            <div style="height: 100%; background: #48bb78; width: {{ $total > 0 ? ($entregados / $total) * 100 : 0 }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completar Ruta -->
            @if($ruta->estado == 'En Curso')
            <div class="card">
                <h4 style="color: #2d3748; margin-bottom: 15px;">✅ Completar Ruta</h4>
                <form action="{{ route('rutas-entrega.completar', $ruta->id_ruta) }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 10px;">
                        <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: #4a5568; font-weight: 600;">
                            Kilómetros Recorridos *
                        </label>
                        <input type="number" name="kilometros_recorridos" step="0.1" min="0" 
                               style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label style="display: block; margin-bottom: 5px; font-size: 0.9rem; color: #4a5568; font-weight: 600;">
                            Observaciones
                        </label>
                        <textarea name="observaciones" placeholder="Observaciones de la ruta..." 
                                  style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; resize: vertical; min-height: 80px;"></textarea>
                    </div>
                    <button type="submit" 
                            style="width: 100%; background: #48bb78; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: 600;">
                        🏁 Completar Ruta
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
@endsection