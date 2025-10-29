@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>{{ $planAlimentario->nombre_plan }}</h2>
        <div>
            <a href="{{ route('admin.planes.edit', $planAlimentario->id_plan) }}" class="btn btn-warning">
                ✏️ Editar Plan
            </a>
            <a href="{{ route('admin.planes.index') }}" class="btn btn-secondary">Volver a Planes</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- Información del Plan -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Información del Plan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Descripción:</strong> {{ $planAlimentario->descripcion }}</p>
                    <p><strong>Duración:</strong> {{ $planAlimentario->duracion_dias }} días</p>
                    <p><strong>Tiempos de comida por día:</strong> {{ $planAlimentario->tiempos_comida_dia }}</p>
                    <p><strong>Costo:</strong> ${{ number_format($planAlimentario->costo, 2) }}</p>
                    <p><strong>Calorías totales:</strong> {{ $planAlimentario->calorias_totales ?? 'No especificado' }}</p>
                    <p><strong>Estado:</strong> 
                        <span class="badge {{ $planAlimentario->activo ? 'bg-success' : 'bg-danger' }}">
                            {{ $planAlimentario->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </p>
                    <p><strong>Fecha creación:</strong> {{ $planAlimentario->fecha_creacion->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Recetas del Plan -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Recetas del Plan</h5>
                </div>
                <div class="card-body">
                    @if(count($recetasPorDia) > 0)
                        @for($dia = 1; $dia <= 7; $dia++)
                            @if(isset($recetasPorDia[$dia]))
                                <div class="mb-4">
                                    <h6 class="text-primary">Día {{ $dia }} - {{ ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'][$dia-1] }}</h6>
                                    
                                    @foreach($recetasPorDia[$dia] as $tiempoComida => $recetasTiempo)
                                        <div class="mb-3">
                                            <strong class="text-capitalize">{{ $tiempoComida }}:</strong>
                                            <ul class="list-group mt-2">
                                                @foreach($recetasTiempo as $planReceta)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $planReceta->receta->nombre_receta }}</strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ $planReceta->receta->calorias }} cal • 
                                                                {{ $planReceta->porciones }} porción(es)
                                                            </small>
                                                        </div>
                                                        <span class="badge bg-primary rounded-pill">
                                                            {{ $planReceta->receta->tipo_comida }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                                <hr>
                            @endif
                        @endfor
                    @else
                        <div class="alert alert-info">
                            <p class="mb-0">Este plan no tiene recetas asignadas.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen Nutricional -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Resumen Nutricional</h5>
                </div>
                <div class="card-body">
                    @php
                        $totalCalorias = 0;
                        $totalProteinas = 0;
                        $totalCarbohidratos = 0;
                        $totalGrasas = 0;
                        
                        foreach($planAlimentario->recetas as $planReceta) {
                            $totalCalorias += $planReceta->receta->calorias * $planReceta->porciones;
                            $totalProteinas += $planReceta->receta->proteinas * $planReceta->porciones;
                            $totalCarbohidratos += $planReceta->receta->carbohidratos * $planReceta->porciones;
                            $totalGrasas += $planReceta->receta->grasas * $planReceta->porciones;
                        }
                    @endphp

                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Calorías</h6>
                                    <h4 class="text-primary">{{ number_format($totalCalorias) }}</h4>
                                    <small>cal/día</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Proteínas</h6>
                                    <h4 class="text-success">{{ number_format($totalProteinas, 1) }}</h4>
                                    <small>g/día</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Carbohidratos</h6>
                                    <h4 class="text-warning">{{ number_format($totalCarbohidratos, 1) }}</h4>
                                    <small>g/día</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Grasas</h6>
                                    <h4 class="text-danger">{{ number_format($totalGrasas, 1) }}</h4>
                                    <small>g/día</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection