@extends('layouts.app')

@section('title', 'Mis Rutas de Entrega - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mis Rutas de Entrega</h1>
        @if(!$repartidor)
            <div style="background: #fed7d7; color: #c53030; padding: 10px 15px; border-radius: 6px;">
                No estás registrado como repartidor
            </div>
        @endif
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fed7d7; color: #c53030; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    @if($repartidor)
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: #2d3748;">Rutas Asignadas</h3>
                <div style="display: flex; gap: 10px;">
                    <input type="text" placeholder="Buscar rutas..." style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <select style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                        <option value="">Todos los estados</option>
                        <option value="Planificada">Planificada</option>
                        <option value="En Curso">En Curso</option>
                        <option value="Completada">Completada</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            @if($rutas->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f7fafc;">
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">ID</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha Entrega</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado Ruta</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Paquetes</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Entregados</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Hora Inicio</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Hora Fin</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rutas as $ruta)
                            @php
                                $totalPaquetes = $ruta->detalles->count();
                                $entregados = $ruta->detalles->where('estado_entrega', 'Entregado')->count();
                                $porcentaje = $totalPaquetes > 0 ? round(($entregados / $totalPaquetes) * 100) : 0;
                            @endphp
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px;">#{{ $ruta->id_ruta }}</td>
                                <td style="padding: 12px;">{{ $ruta->fecha_entrega->format('d/m/Y') }}</td>
                                <td style="padding: 12px;">
                                    @if($ruta->estado == 'Planificada')
                                        <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            📋 {{ $ruta->estado }}
                                        </span>
                                    @elseif($ruta->estado == 'En Curso')
                                        <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            🚚 {{ $ruta->estado }}
                                        </span>
                                    @elseif($ruta->estado == 'Completada')
                                        <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            ✅ {{ $ruta->estado }}
                                        </span>
                                    @else
                                        <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                            ❌ {{ $ruta->estado }}
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 12px;">
                                    <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        📦 {{ $totalPaquetes }}
                                    </span>
                                </td>
                                <td style="padding: 12px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-weight: 600; color: #2d3748;">{{ $entregados }}/{{ $totalPaquetes }}</span>
                                        <div style="width: 60px; height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden;">
                                            <div style="height: 100%; background: #48bb78; width: {{ $porcentaje }}%;"></div>
                                        </div>
                                        <span style="font-size: 0.8rem; color: #718096;">{{ $porcentaje }}%</span>
                                    </div>
                                </td>
                                <td style="padding: 12px;">
                                    {{ $ruta->hora_inicio ? $ruta->hora_inicio->format('H:i') : '--:--' }}
                                </td>
                                <td style="padding: 12px;">
                                    {{ $ruta->hora_fin ? $ruta->hora_fin->format('H:i') : '--:--' }}
                                </td>
                                <td style="padding: 12px;">
                                    <div style="display: flex; gap: 5px;">
                                        <a href="{{ route('rutas-entrega.show', $ruta->id_ruta) }}" 
                                           style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                            Ver
                                        </a>
                                        @if($ruta->estado == 'Planificada')
                                            <form action="{{ route('rutas-entrega.iniciar', $ruta->id_ruta) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" 
                                                        style="background: #48bb78; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                                    Iniciar Ruta
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 20px;">
                    {{ $rutas->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 40px 20px; color: #718096;">
                    <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">🚚</div>
                    <p style="margin-bottom: 15px;">No tienes rutas de entrega asignadas</p>
                    <p style="font-size: 0.9rem; color: #a0aec0;">
                        Las rutas te serán asignadas por el administrador del sistema.
                    </p>
                </div>
            @endif
        </div>
    @else
        <div class="card" style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 4rem; margin-bottom: 20px;">🚚</div>
            <h3 style="color: #2d3748; margin-bottom: 15px;">No estás registrado como repartidor</h3>
            <p style="color: #718096; margin-bottom: 20px;">
                Contacta con el administrador para que te registre como repartidor en el sistema.
            </p>
            <div style="background: #f7fafc; padding: 20px; border-radius: 8px; display: inline-block;">
                <p style="margin: 0; color: #4a5568;"><strong>Tu información:</strong></p>
                <p style="margin: 5px 0; color: #2d3748;">{{ auth()->user()->name }}</p>
                <p style="margin: 5px 0; color: #2d3748;">{{ auth()->user()->email }}</p>
            </div>
        </div>
    @endif
@endsection