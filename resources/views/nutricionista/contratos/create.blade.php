@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Asignar Plan a Paciente: {{ $paciente->name }}</h2>
    
    <form action="{{ route('nutricionista.guardar_contrato', $paciente->id) }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Servicio *</label>
                    <select name="id_servicio" class="form-control" required>
                        <option value="">Seleccionar servicio</option>
                        @foreach($servicios as $servicio)
                            <option value="{{ $servicio->id_servicio }}" data-duracion="{{ $servicio->duracion_dias }}">
                                {{ $servicio->nombre_servicio }} - ${{ $servicio->costo }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Plan Alimentario *</label>
                    <select name="id_plan" class="form-control" required>
                        <option value="">Seleccionar plan</option>
                        @foreach($planes as $plan)
                            <option value="{{ $plan->id_plan }}" data-costo="{{ $plan->costo }}">
                                {{ $plan->nombre_plan }} - ${{ $plan->costo }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label>Fecha de Inicio *</label>
                    <input type="date" name="fecha_inicio" class="form-control" min="{{ date('Y-m-d') }}" required>
                </div>
                
                <div class="form-group">
                    <label>Fecha de Fin</label>
                    <input type="date" id="fecha_fin" class="form-control" readonly>
                </div>
                
                <div class="form-group">
                    <label>Total a Pagar</label>
                    <input type="text" id="total_pago" class="form-control" readonly>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Crear Contrato</button>
            <a href="{{ route('nutricionista.ver_paciente', $paciente->id) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const servicioSelect = document.querySelector('select[name="id_servicio"]');
    const planSelect = document.querySelector('select[name="id_plan"]');
    const fechaInicio = document.querySelector('input[name="fecha_inicio"]');
    const fechaFin = document.getElementById('fecha_fin');
    const totalPago = document.getElementById('total_pago');
    
    function calcularTotal() {
        const servicioOption = servicioSelect.selectedOptions[0];
        const planOption = planSelect.selectedOptions[0];
        
        if (servicioOption && planOption && fechaInicio.value) {
            const costoServicio = parseFloat(servicioOption.text.split('$')[1]) || 0;
            const costoPlan = parseFloat(planOption.getAttribute('data-costo')) || 0;
            const total = costoServicio + costoPlan;
            
            totalPago.value = '$' + total.toFixed(2);
            
            // Calcular fecha fin
            const duracion = parseInt(servicioOption.getAttribute('data-duracion')) || 0;
            const startDate = new Date(fechaInicio.value);
            startDate.setDate(startDate.getDate() + duracion);
            fechaFin.value = startDate.toISOString().split('T')[0];
        }
    }
    
    servicioSelect.addEventListener('change', calcularTotal);
    planSelect.addEventListener('change', calcularTotal);
    fechaInicio.addEventListener('change', calcularTotal);
});
</script>
@endsection