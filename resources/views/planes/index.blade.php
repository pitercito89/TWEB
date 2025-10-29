@extends('layouts.app')

@section('title', 'Planes Alimenticios - CareCenter')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>🍽️ Planes Alimenticios</h2>
        <div>
            <a href="{{ route('planes.create') }}" class="btn btn-success">➕ Nuevo Plan</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Duración</th>
                    <th>Tiempos Comida</th>
                    <th>Recetas</th>
                    <th>Costo</th>
                    <th>Calorías</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($planes as $plan)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: #2d3748;">{{ $plan->nombre_plan }}</div>
                        @if($plan->descripcion)
                            <div style="font-size: 0.85rem; color: #718096; margin-top: 5px;">
                                {{ Str::limit($plan->descripcion, 50) }}
                            </div>
                        @endif
                    </td>
                    <td>{{ $plan->duracion_dias }} días</td>
                    <td>{{ $plan->tiempos_comida_dia }} tiempos</td>
                    <td>
                        <span class="badge" style="background: #667eea; color: white; padding: 4px 8px; border-radius: 12px;">
                            {{ $plan->recetas_count }} recetas
                        </span>
                    </td>
                    <td>${{ number_format($plan->costo, 2) }}</td>
                    <td>
                        @if($plan->calorias_totales)
                            <span style="font-weight: 600; color: #e53e3e;">{{ $plan->calorias_totales }} cal</span>
                        @else
                            <span style="color: #a0aec0;">No definido</span>
                        @endif
                    </td>
                    <td>
                        @if($plan->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('planes.show', $plan->id_plan) }}" class="btn btn-primary btn-sm">👁️ Ver</a>
                            <a href="{{ route('planes.edit', $plan->id_plan) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                            <form action="{{ route('planes.toggle-status', $plan->id_plan) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-{{ $plan->activo ? 'danger' : 'success' }} btn-sm">
                                    {{ $plan->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $planes->links() }}
    </div>
</div>

<style>
.table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.table th,
.table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.table th {
    background: #667eea;
    color: white;
    font-weight: 600;
}

.table tr:hover {
    background: #f7fafc;
}

.btn {
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    font-weight: 600;
}

.btn-primary { background: #667eea; color: white; }
.btn-success { background: #48bb78; color: white; }
.btn-warning { background: #ed8936; color: white; }
.btn-danger { background: #e53e3e; color: white; }

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}

.badge-success { background: #c6f6d5; color: #22543d; }
.badge-danger { background: #fed7d7; color: #742a2a; }
</style>
@endsection