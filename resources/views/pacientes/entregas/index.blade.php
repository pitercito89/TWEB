@extends('layouts.app')

@section('title', 'Mis Entregas - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mis Entregas de Catering</h1>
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

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">Calendario de Entregas</h3>
            <div style="display: flex; gap: 10px;">
                <select style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todas las entregas</option>
                    <option value="programadas">Programadas</option>
                    <option value="entregadas">Entregadas</option>
                    <option value="reprogramadas">Reprogramadas</option>
                </select>
            </div>
        </div>

        @if($entregas->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f7fafc;">
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Servicio</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Dirección</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entregas as $entrega)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $entrega->fecha_entrega->format('d/m/Y') }}
                                </div>
                                @if($entrega->paquete)
                                    <div style="font-size: 0.85rem; color: #718096;">
                                        #{{ $entrega->paquete->numero_identificacion }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $entrega->contrato->servicio->nombre_servicio }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    {{ $entrega->contrato->plan->nombre_plan ?? 'Sin plan' }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <div style="max-width: 200px;">
                                    {{ Str::limit($entrega->direccion_entrega, 40) }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                @if($entrega->estado == 'Programada')
                                    <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        📋 {{ $entrega->estado }}
                                    </span>
                                @elseif($entrega->estado == 'En Camino')
                                    <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        🚚 {{ $entrega->estado }}
                                    </span>
                                @elseif($entrega->estado == 'Entregada')
                                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ✅ {{ $entrega->estado }}
                                    </span>
                                @elseif($entrega->estado == 'Reprogramada')
                                    <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        🔄 {{ $entrega->estado }}
                                    </span>
                                @else
                                    <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ❌ {{ $entrega->estado }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <div style="display: flex; gap: 5px;">
                                    @if($entrega->estado == 'Programada' && $entrega->fecha_entrega > now())
                                        <a href="{{ route('paciente.entregas.reprogramar', $entrega->id_calendario) }}" 
                                           style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                            Reprogramar
                                        </a>
                                    @elseif($entrega->estado == 'Entregada')
                                        <span style="color: #718096; font-size: 0.8rem;">Completada</span>
                                    @else
                                        <span style="color: #718096; font-size: 0.8rem;">No disponible</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $entregas->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: #718096;">
                <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">🚚</div>
                <p style="margin-bottom: 15px;">No tienes entregas programadas</p>
                <p style="font-size: 0.9rem; color: #a0aec0;">
                    Las entregas aparecerán aquí una vez que contrates un servicio de catering.
                </p>
            </div>
        @endif
    </div>

    <!-- Información Importante -->
    <div class="card" style="margin-top: 25px; background: #f0fff4; border: 1px solid #9ae6b4;">
        <h4 style="color: #22543d; margin-bottom: 15px;">💡 Información Importante</h4>
        <div style="color: #22543d;">
            <ul style="margin: 0; padding-left: 20px;">
                <li>Puedes reprogramar entregas con al menos 24 horas de anticipación</li>
                <li>Las entregas se realizan en el horario de 8:00 AM a 6:00 PM</li>
                <li>Para cambios de última hora, contacta con nuestro servicio al cliente</li>
                <li>Recuerda estar en la dirección de entrega en la fecha programada</li>
            </ul>
        </div>
    </div>
@endsection