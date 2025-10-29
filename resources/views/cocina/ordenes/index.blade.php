@extends('layouts.app')

@section('title', 'Órdenes de Producción - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Órdenes de Producción</h1>
        <a href="{{ route('ordenes-produccion.create') }}" class="btn" style="background: #48bb78; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            + Nueva Orden
        </a>
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">Lista de Órdenes</h3>
            <div style="display: flex; gap: 10px;">
                <input type="text" placeholder="Buscar órdenes..." style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                <select style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todos los estados</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Proceso">En Proceso</option>
                    <option value="Completada">Completada</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>
        </div>

        @if($ordenes->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f7fafc;">
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">ID</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha Producción</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha Entrega</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Recetas</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Encargado</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ordenes as $orden)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px;">#{{ $orden->id_orden }}</td>
                            <td style="padding: 12px;">{{ $orden->fecha_produccion->format('d/m/Y') }}</td>
                            <td style="padding: 12px;">{{ $orden->fecha_entrega->format('d/m/Y') }}</td>
                            <td style="padding: 12px;">
                                @if($orden->estado == 'Pendiente')
                                    <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ⏱️ {{ $orden->estado }}
                                    </span>
                                @elseif($orden->estado == 'En Proceso')
                                    <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        👨‍🍳 {{ $orden->estado }}
                                    </span>
                                @elseif($orden->estado == 'Completada')
                                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ✅ {{ $orden->estado }}
                                    </span>
                                @else
                                    <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ❌ {{ $orden->estado }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    🍽️ {{ $orden->detalles->count() }}
                                </span>
                            </td>
                            <td style="padding: 12px;">{{ $orden->encargado->name }}</td>
                            <td style="padding: 12px;">
                                <div style="display: flex; gap: 5px;">
                                    <a href="{{ route('ordenes-produccion.show', $orden->id_orden) }}" 
                                       style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                        Ver
                                    </a>
                                    <a href="{{ route('ordenes-produccion.edit', $orden->id_orden) }}" 
                                       style="background: #ed8936; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                        Editar
                                    </a>
                                    <form action="{{ route('ordenes-produccion.destroy', $orden->id_orden) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="background: #e53e3e; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem;"
                                                onclick="return confirm('¿Estás seguro de eliminar esta orden?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $ordenes->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: #718096;">
                <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">👨‍🍳</div>
                <p style="margin-bottom: 15px;">No hay órdenes de producción registradas</p>
                <a href="{{ route('ordenes-produccion.create') }}" 
                   style="background: #48bb78; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-block;">
                    Crear Primera Orden
                </a>
            </div>
        @endif
    </div>
@endsection