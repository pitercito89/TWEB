@extends('layouts.app')

@section('title', 'Mis Contratos - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mis Contratos de Servicio</h1>
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: #2d3748;">Historial de Contratos</h3>
            <div style="display: flex; gap: 10px;">
                <select style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todos los estados</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                    <option value="completado">Completados</option>
                </select>
            </div>
        </div>

        @if($contratos->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f7fafc;">
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Servicio</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Nutricionista</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Período</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contratos as $contrato)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $contrato->servicio->nombre_servicio }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    ${{ number_format($contrato->servicio->costo, 2) }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $contrato->nutricionista->name }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    {{ $contrato->servicio->duracion_dias }} días
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $contrato->fecha_inicio->format('d/m/Y') }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    al {{ $contrato->fecha_fin->format('d/m/Y') }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                @if($contrato->estado == 'Activo')
                                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ✅ {{ $contrato->estado }}
                                    </span>
                                @elseif($contrato->estado == 'Inactivo')
                                    <span style="background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ❌ {{ $contrato->estado }}
                                    </span>
                                @else
                                    <span style="background: #e2e8f0; color: #4a5568; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        📋 {{ $contrato->estado }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <div style="display: flex; gap: 5px;">
                                    <a href="{{ route('paciente.entregas') }}?contrato={{ $contrato->id_contrato }}" 
                                       style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                        Ver Entregas
                                    </a>
                                    @if($contrato->estado == 'Activo')
                                        <a href="{{ route('paciente.citas.crear') }}" 
                                           style="background: #48bb78; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                                            Agendar Cita
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $contratos->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: #718096;">
                <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">📝</div>
                <p style="margin-bottom: 15px;">No tienes contratos activos</p>
                <p style="font-size: 0.9rem; color: #a0aec0;">
                    Los contratos aparecerán aquí una vez que adquieras un servicio.
                </p>
            </div>
        @endif
    </div>

    <!-- Información de Contratos -->
    <div class="card" style="margin-top: 25px; background: #f0fff4; border: 1px solid #9ae6b4;">
        <h4 style="color: #22543d; margin-bottom: 15px;">💼 Información de Contratos</h4>
        <div style="color: #22543d;">
            <ul style="margin: 0; padding-left: 20px;">
                <li>Cada contrato incluye consultas nutricionales y servicio de catering</li>
                <li>Los contratos activos permiten agendar citas y recibir entregas</li>
                <li>Puedes ver el detalle de entregas haciendo clic en "Ver Entregas"</li>
                <li>Para renovar o cambiar tu contrato, contacta con tu nutricionista</li>
            </ul>
        </div>
    </div>
@endsection