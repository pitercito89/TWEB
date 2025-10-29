@extends('layouts.app')

@section('title', 'Mis Citas - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mis Citas</h1>
        <a href="{{ route('paciente.citas.crear') }}" class="btn" style="background: #48bb78; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            + Nueva Cita
        </a>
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
            <h3 style="color: #2d3748;">Historial de Citas</h3>
            <div style="display: flex; gap: 10px;">
                <select id="filtro-estado" style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">Todas las citas</option>
                    <option value="pendientes">Pendientes</option>
                    <option value="pasadas">Pasadas</option>
                </select>
            </div>
        </div>

        @if($citas->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f7fafc;">
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha y Hora</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Nutricionista</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Tipo</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($citas as $cita)
                        @php
                            // Solo parsea fecha_consulta, que ya incluye hora
                            $fechaConsulta = \Carbon\Carbon::parse($cita->fecha_consulta);
                            $esPasada = $fechaConsulta->isPast();
                        @endphp
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 12px;">
                                <div style="font-weight: 600; color: #2d3748;">
                                    {{ $fechaConsulta->format('d/m/Y') }}
                                </div>
                                <div style="font-size: 0.85rem; color: #718096;">
                                    {{ $fechaConsulta->format('H:i') }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                {{ $cita->nutricionista->name ?? 'No asignado' }}
                            </td>
                            <td style="padding: 12px;">
                                <span style="background: #bee3f8; color: #1a365d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                    {{ ucfirst(str_replace('_', ' ', $cita->tipo_consulta)) }}
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                @if(!$esPasada)
                                    <span style="background: #faf089; color: #744210; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ⏱️ Pendiente
                                    </span>
                                @else
                                    <span style="background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        ✅ Realizada
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <div style="display: flex; gap: 5px;">
                                    @if(!$esPasada)
                                        <form action="{{ route('paciente.citas.cancelar', $cita->id_consulta) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="background: #e53e3e; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem;"
                                                    onclick="return confirm('¿Estás seguro de cancelar esta cita?')">
                                                Cancelar
                                            </button>
                                        </form>
                                    @else
                                        <span style="color: #718096; font-size: 0.8rem;">Completada</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $citas->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; color: #718096;">
                <div style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;">📅</div>
                <p style="margin-bottom: 15px;">No tienes citas registradas</p>
                <a href="{{ route('paciente.citas.crear') }}" 
                   style="background: #48bb78; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-block;">
                    Agendar Primera Cita
                </a>
            </div>
        @endif
    </div>

    <!-- Información Importante -->
    <div class="card" style="margin-top: 25px; background: #f0fff4; border: 1px solid #9ae6b4;">
        <h4 style="color: #22543d; margin-bottom: 15px;">💡 Información Importante</h4>
        <div style="color: #22543d;">
            <ul style="margin: 0; padding-left: 20px;">
                <li>Las citas deben cancelarse con al menos 24 horas de anticipación</li>
                <li>Llega 10 minutos antes de tu cita programada</li>
                <li>Trae tus estudios médicos recientes si los tienes</li>
                <li>Para emergencias, contacta directamente a tu nutricionista</li>
            </ul>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filtroEstado = document.getElementById('filtro-estado');
            
            filtroEstado.addEventListener('change', function() {
                const estado = this.value;
                const url = new URL(window.location.href);
                
                if (estado) {
                    url.searchParams.set('estado', estado);
                } else {
                    url.searchParams.delete('estado');
                }
                
                window.location.href = url.toString();
            });

            // Establecer el valor actual del filtro
            const urlParams = new URLSearchParams(window.location.search);
            const estadoActual = urlParams.get('estado');
            if (estadoActual) {
                filtroEstado.value = estadoActual;
            }
        });
    </script>
@endsection
