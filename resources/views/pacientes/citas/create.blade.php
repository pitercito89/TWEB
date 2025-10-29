@extends('layouts.app')

@section('title', 'Agendar Cita - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Agendar Nueva Cita</h1>
        <a href="{{ route('paciente.citas') }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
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

        <form action="{{ route('paciente.citas.guardar') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="id_nutricionista" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Nutricionista *
                    </label>
                    <select id="id_nutricionista" name="id_nutricionista" 
                            style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                        <option value="">Seleccionar nutricionista</option>
                        @foreach($nutricionistas as $nutricionista)
                            <option value="{{ $nutricionista->id }}" {{ old('id_nutricionista') == $nutricionista->id ? 'selected' : '' }}>
                                {{ $nutricionista->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tipo_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Tipo de Consulta *
                    </label>
                    <select id="tipo_consulta" name="tipo_consulta" 
                            style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                        <option value="">Seleccionar tipo</option>
                        @foreach($tiposConsulta as $key => $value)
                            <option value="{{ $key }}" {{ old('tipo_consulta') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="fecha_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Fecha *
                </label>
                <input type="date" id="fecha_consulta" name="fecha_consulta" 
                       value="{{ old('fecha_consulta') }}" 
                       min="{{ now()->format('Y-m-d') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="hora_consulta" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Hora *
                </label>
                <input type="time" id="hora_consulta" name="hora_consulta" 
                       value="{{ old('hora_consulta') }}" 
                       style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="antecedentes_clinicos" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Antecedentes Clínicos
                </label>
                <textarea id="antecedentes_clinicos" name="antecedentes_clinicos" 
                          placeholder="Describe tus antecedentes clínicos relevantes..."
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('antecedentes_clinicos') }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="habitos_alimenticios" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Hábitos Alimenticios
                </label>
                <textarea id="habitos_alimenticios" name="habitos_alimenticios" 
                          placeholder="Describe tus hábitos alimenticios actuales..."
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('habitos_alimenticios') }}</textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label for="objetivos" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Objetivos
                </label>
                <textarea id="objetivos" name="objetivos" 
                          placeholder="¿Qué objetivos te gustaría alcanzar con la consulta?"
                          style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('objetivos') }}</textarea>
            </div>

            <div style="text-align: center;">
                <button type="submit" 
                        style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                    Agendar Cita
                </button>
            </div>
        </form>
    </div>

    {{-- Mostrar citas del paciente --}}
    <div class="card" style="margin-top: 40px;">
        <h2 style="margin-bottom: 20px;">Mis Citas</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Fecha</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Hora</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Nutricionista</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Tipo</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($citas as $cita)
                    @php
                        $fechaConsulta = $cita->fecha_hora;
                        $esPasada = $fechaConsulta->isPast();
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 12px;">{{ $fechaConsulta->format('d/m/Y') }}</td>
                        <td style="padding: 12px;">{{ $fechaConsulta->format('H:i') }}</td>
                        <td style="padding: 12px;">{{ $cita->nutricionista->name }}</td>
                        <td style="padding: 12px;">{{ $cita->tipo_consulta }}</td>
                        <td style="padding: 12px;">
                            @if($esPasada)
                                <span style="color: #e53e3e;">Pasada</span>
                            @else
                                <span style="color: #38a169;">Pendiente</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fecha mínima para hoy
            const today = new Date();
            const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
            document.getElementById('fecha_consulta').min = localDate;
        });
    </script>
@endsection
