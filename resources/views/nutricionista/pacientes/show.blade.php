@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Paciente: {{ $paciente->name }}</h2>
        <div>
            <!-- Usa el botón existente de asignar plan -->
            <a href="{{ route('nutricionista.asignar_plan', $paciente->id) }}" class="btn btn-primary">
                <span class="nav-icon">📋</span> Asignar Plan
            </a>
            <a href="{{ route('nutricionista.pacientes') }}" class="btn btn-secondary">Volver a Pacientes</a>
        </div>
    </div>

    <!-- Información del paciente -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Información Personal</h5>
                </div>
                <div class="card-body">
                    <p><strong>Email:</strong> {{ $paciente->email }}</p>
                    <p><strong>Teléfono:</strong> {{ $paciente->telefono ?? 'No especificado' }}</p>
                    <p><strong>Fecha Nacimiento:</strong> {{ $paciente->fecha_nacimiento ?? 'No especificada' }}</p>
                    <p><strong>Dirección:</strong> {{ $paciente->direccion ?? 'No especificada' }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Planes Activos</h5>
                </div>
                <div class="card-body">
                    @if($contratosActivos->count() > 0)
                        @foreach($contratosActivos as $contrato)
                            <div class="mb-3 p-3 border rounded">
                                <h6>{{ $contrato->plan->nombre_plan }}</h6>
                                <p><strong>Servicio:</strong> {{ $contrato->servicio->nombre_servicio }}</p>
                                <p><strong>Estado:</strong> <span class="badge bg-success">{{ $contrato->estado }}</span></p>
                                <p><strong>Vence:</strong> {{ $contrato->fecha_fin->format('d/m/Y') }}</p>
                                <p><strong>Total:</strong> ${{ number_format($contrato->servicio->costo + $contrato->plan->costo, 2) }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No hay planes activos</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection