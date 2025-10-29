@extends('layouts.app')

@section('title', 'Calendario de Citas - CareCenter')

@section('content')
<div class="header" style="margin-bottom: 30px;">
    <h1>📅 Calendario de Citas</h1>
    <p style="color: #718096; margin-top: 5px;">Gestión visual de todas tus citas programadas</p>
</div>

<div class="card">
    <div id='calendar'></div>
</div>

<!-- Información de Citas del Día -->
<div class="card" style="margin-top: 25px;">
    <h3 style="color: #2d3748; margin-bottom: 20px;">📋 Citas de Hoy</h3>
    
    @php
        $citasHoy = \App\Models\Consulta::where('id_nutricionista', Auth::id())
            ->where('fecha_consulta', now()->format('Y-m-d'))
            ->with('paciente')
            ->orderBy('hora_consulta')
            ->get();
    @endphp
    
    @if($citasHoy->count() > 0)
        <div style="display: grid; gap: 15px;">
            @foreach($citasHoy as $cita)
            <div style="padding: 15px; background: #f7fafc; border-radius: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <div style="font-weight: 600; color: #2d3748; margin-bottom: 5px;">
                            {{ $cita->paciente->name }}
                        </div>
                        <div style="display: flex; gap: 15px; font-size: 0.85rem; color: #718096;">
                            <span>⏰ {{ $cita->hora_consulta }}</span>
                            <span>🔹 {{ ucfirst(str_replace('_', ' ', $cita->tipo_consulta)) }}</span>
                        </div>
                        @if($cita->objetivos)
                        <div style="font-size: 0.8rem; color: #4a5568; margin-top: 8px;">
                            {{ Str::limit($cita->objetivos, 80) }}
                        </div>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('nutricionista.ver_consulta', $cita->id_consulta) }}" 
                           style="background: #667eea; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem;">
                            Ver
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 30px 20px; color: #718096;">
            <div style="font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5;">📅</div>
            <p>No tienes citas programadas para hoy</p>
        </div>
    @endif
</div>

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>

<style>
#calendar {
    max-width: 100%;
    margin: 0 auto;
}

.fc-event {
    cursor: pointer;
}

.fc-day-today {
    background-color: #f0fff4 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: @json($citasParaCalendario),
        eventClick: function(info) {
            // Aquí puedes agregar funcionalidad al hacer clic en un evento
            console.log('Event: ', info.event);
            console.log('Coordinates: ', info.jsEvent);
            console.log('View: ', info.view);
            
            // Ejemplo: Redirigir a la consulta
            // window.location.href = '/nutricionista/consultas/' + info.event.extendedProps.id;
        },
        eventDisplay: 'block',
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        }
    });
    
    calendar.render();
});
</script>
@endsection