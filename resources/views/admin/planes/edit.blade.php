@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Editar Plan: {{ $planAlimentario->nombre_plan }}</h2>
        <a href="{{ route('admin.planes') }}" class="btn btn-secondary">Volver a Planes</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.planes.update', $planAlimentario->id_plan) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="nombre_plan" class="form-label">Nombre del Plan *</label>
                    <input type="text" name="nombre_plan" id="nombre_plan" 
                           class="form-control" value="{{ old('nombre_plan', $planAlimentario->nombre_plan) }}" required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" 
                              rows="3">{{ old('descripcion', $planAlimentario->descripcion) }}</textarea>
                </div>
                
                <div class="form-group mb-3">
                    <label for="duracion_dias" class="form-label">Duración (días) *</label>
                    <select name="duracion_dias" id="duracion_dias" class="form-control" required>
                        <option value="15" {{ $planAlimentario->duracion_dias == 15 ? 'selected' : '' }}>15 días</option>
                        <option value="30" {{ $planAlimentario->duracion_dias == 30 ? 'selected' : '' }}>30 días</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="tiempos_comida_dia" class="form-label">Tiempos de Comida por Día *</label>
                    <select name="tiempos_comida_dia" id="tiempos_comida_dia" class="form-control" required>
                        <option value="3" {{ $planAlimentario->tiempos_comida_dia == 3 ? 'selected' : '' }}>3 tiempos</option>
                        <option value="4" {{ $planAlimentario->tiempos_comida_dia == 4 ? 'selected' : '' }}>4 tiempos</option>
                        <option value="5" {{ $planAlimentario->tiempos_comida_dia == 5 ? 'selected' : '' }}>5 tiempos</option>
                        <option value="6" {{ $planAlimentario->tiempos_comida_dia == 6 ? 'selected' : '' }}>6 tiempos</option>
                    </select>
                </div>
                
                <div class="form-group mb-3">
                    <label for="costo" class="form-label">Costo *</label>
                    <input type="number" name="costo" id="costo" class="form-control" 
                           step="0.01" min="0" 
                           value="{{ old('costo', $planAlimentario->costo) }}" required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="calorias_totales" class="form-label">Calorías Totales</label>
                    <input type="number" name="calorias_totales" id="calorias_totales" 
                           class="form-control" min="0" 
                           value="{{ old('calorias_totales', $planAlimentario->calorias_totales) }}">
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <div class="form-check">
                <input type="checkbox" name="activo" id="activo" 
                       class="form-check-input" value="1" 
                       {{ $planAlimentario->activo ? 'checked' : '' }}>
                <label for="activo" class="form-check-label">Plan Activo</label>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Actualizar Plan</button>
            <a href="{{ route('admin.planes') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

    <!-- Sección de Recetas (si necesitas editarlas también) -->
    <div class="mt-5">
        <h4>Recetas del Plan</h4>
        <p class="text-muted">
            Para editar las recetas asociadas a este plan, usa la funcionalidad específica de gestión de recetas del plan.
        </p>
        <a href="{{ route('planes.edit', $planAlimentario->id_plan) }}" class="btn btn-outline-primary">
            Gestionar Recetas del Plan
        </a>
    </div>
</div>
@endsection