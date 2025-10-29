@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestión de Planes Alimentarios</h2>
        <a href="{{ route('admin.planes.create') }}" class="btn btn-primary">
            <span class="nav-icon">➕</span> Crear Nuevo Plan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Duración</th>
                            <th>Tiempos Comida</th>
                            <th>Costo</th>
                            <th>Calorías</th>
                            <th>Recetas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($planes as $plan)
                        <tr>
                            <td>{{ $plan->nombre_plan }}</td>
                            <td>{{ Str::limit($plan->descripcion, 50) }}</td>
                            <td>{{ $plan->duracion_dias }} días</td>
                            <td>{{ $plan->tiempos_comida_dia }} tiempos/día</td>
                            <td>${{ number_format($plan->costo, 2) }}</td>
                            <td>{{ $plan->calorias_totales ?? 'N/A' }}</td>
                            <td>{{ $plan->recetas_count ?? 0 }}</td>
                            <td>
                                <span class="badge {{ $plan->activo ? 'bg-success' : 'bg-danger' }}">
                                    {{ $plan->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.planes.edit', $plan->id_plan) }}" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        ✏️
                                    </a>
                                    
                                    <form action="{{ route('admin.planes.toggle-status', $plan->id_plan) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm" 
                                                title="{{ $plan->activo ? 'Desactivar' : 'Activar' }}">
                                            {{ $plan->activo ? '❌' : '✅' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.planes.destroy', $plan->id_plan) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                title="Eliminar"
                                                onclick="return confirm('¿Estás seguro de eliminar este plan?')">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">No hay planes registrados</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection