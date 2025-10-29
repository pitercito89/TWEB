@extends('layouts.app')

@section('title', 'Orden #' . $orden->id_orden . ' - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <div>
            <h1>Orden de Producción #{{ $orden->id_orden }}</h1>
            <p style="color: #718096; margin-top: 5px;">
                Creada el {{ \Carbon\Carbon::parse($orden->fecha_creacion)->format('d/m/Y H:i') }}
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('ordenes-produccion.index') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
                ← Volver
            </a>
            <a href="{{ route('ordenes-produccion.edit', $orden->id_orden) }}" class="btn" style="background: #ed8936; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
                Editar
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <!-- Información Principal -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0;">
                📋 Información de la Orden
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Fecha Producción</label>
                    <p style="color: #2d3748; font-size: 1.1rem;">{{ \Carbon\Carbon::parse($orden->fecha_produccion)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Fecha Entrega</label>
                    <p style="color: #2d3748; font-size: 1.1rem;">{{ \Carbon\Carbon::parse($orden->fecha_entrega)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Estado</label>
                    <p>
                        @if($orden->estado == 'Pendiente')
                            <span style="background: #faf089; color: #744210; padding: 6px 12px; border-radius: 12px; font-weight: 600;">
                                ⏱️ {{ $orden->estado }}
                            </span>
                        @elseif($orden->estado == 'En Proceso')
                            <span style="background: #fed7d7; color: #742a2a; padding: 6px 12px; border-radius: 12px; font-weight: 600;">
                                👨‍🍳 {{ $orden->estado }}
                            </span>
                        @elseif($orden->estado == 'Completada')
                            <span style="background: #c6f6d5; color: #22543d; padding: 6px 12px; border-radius: 12px; font-weight: 600;">
                                ✅ {{ $orden->estado }}
                            </span>
                        @else
                            <span style="background: #e2e8f0; color: #4a5568; padding: 6px 12px; border-radius: 12px; font-weight: 600;">
                                ❌ {{ $orden->estado }}
                            </span>
                        @endif
                    </p>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #4a5568;">Encargado</label>
                    <p style="color: #2d3748; font-size: 1.1rem;">{{ $orden->encargado->name }}</p>
                </div>
            </div>

            <!-- Detalles de Recetas -->
            <h4 style="color: #2d3748; margin-bottom: 15px;">🍽️ Recetas de la Orden</h4>
            @if($orden->detalles->count() > 0)
                <div style="display: grid; gap: 12px;">
                    @foreach($orden->detalles as $detalle)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f7fafc; border-radius: 8px;">
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                                {{ $detalle->receta->nombre_receta }}
                            </div>
                            <div style="display: flex; gap: 15px; font-size: 0.85rem; color: #718096;">
                                <span>🔥 {{ $detalle->receta->calorias }} cal</span>
                                <span>⏱️ {{ $detalle->receta->tiempo_preparacion }} min</span>
                                <span style="text-transform: capitalize;">{{ $detalle->receta->tipo_comida }}</span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                                Cantidad: {{ $detalle->cantidad }}
                            </div>
                            <form action="{{ route('ordenes-produccion.toggle-detalle', $detalle->id_detalle_orden) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" 
                                        style="background: {{ $detalle->completado ? '#48bb78' : '#a0aec0' }}; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                    {{ $detalle->completado ? '✅ Completado' : '⏱️ Pendiente' }}
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 20px; color: #718096;">
                    No hay recetas en esta orden
                </div>
            @endif
        </div>

        <!-- Panel de Control -->
        <div>
            <!-- Cambiar Estado -->
            <div class="card" style="margin-bottom: 20px;">
                <h4 style="color: #2d3748; margin-bottom: 15px;">🔄 Cambiar Estado</h4>
                <form action="{{ route('ordenes-produccion.cambiar-estado', $orden->id_orden) }}" method="POST">
                    @csrf
                    <select name="estado" style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 10px;">
                        @foreach($estados = ['Pendiente', 'En Proceso', 'Completada', 'Cancelada'] as $estado)
                            <option value="{{ $estado }}" {{ $orden->estado == $estado ? 'selected' : '' }}>
                                {{ $estado }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" 
                            style="width: 100%; background: #667eea; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer;">
                        Actualizar Estado
                    </button>
                </form>
            </div>

            <!-- Información Adicional -->
            <div class="card">
                <h4 style="color: #2d3748; margin-bottom: 15px;">📊 Resumen</h4>
                <div style="display: grid; gap: 10px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Total Recetas:</span>
                        <span style="font-weight: 600; color: #2d3748;">{{ $orden->detalles->count() }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Recetas Completadas:</span>
                        <span style="font-weight: 600; color: #2d3748;">
                            {{ $orden->detalles->where('completado', true)->count() }}
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #4a5568;">Días Restantes:</span>
                        <span style="font-weight: 600; color: #2d3748;">
                            {{ max(0, now()->diffInDays(\Carbon\Carbon::parse($orden->fecha_entrega), false)) }} días
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
