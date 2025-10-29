@extends('layouts.app')

@section('title', 'Pacientes - CareCenter')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>👥 Lista de Pacientes</h2>
        <span class="badge" style="background: #667eea; color: white; padding: 8px 15px; border-radius: 20px;">
            Total: {{ $pacientes->total() }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pacientes as $paciente)
                <tr>
                    <td>{{ $paciente->id }}</td>
                    <td>
                        <div style="font-weight: 600; color: #2d3748;">{{ $paciente->name }}</div>
                    </td>
                    <td>{{ $paciente->email }}</td>
                    <td>{{ $paciente->telefono ?? 'No registrado' }}</td>
                    <td>{{ $paciente->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('pacientes.show', $paciente->id) }}" 
                               class="btn btn-primary btn-sm">👁️ Ver</a>
                            <a href="{{ route('consultas.create') }}?paciente_id={{ $paciente->id }}" 
                               class="btn btn-success btn-sm">📋 Nueva Consulta</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $pacientes->links() }}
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

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-success {
    background: #48bb78;
    color: white;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
}
</style>
@endsection