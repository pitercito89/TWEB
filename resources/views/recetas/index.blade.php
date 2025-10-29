@extends('layouts.app')

@section('title', 'Gestión de Recetas - CareCenter')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-secondary {
            background: #a0aec0;
            color: white;
        }

        .btn-success {
            background: #48bb78;
            color: white;
        }

        .btn-warning {
            background: #ed8936;
            color: white;
        }

        .btn-danger {
            background: #e53e3e;
            color: white;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }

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

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #c6f6d5;
            color: #22543d;
        }

        .badge-danger {
            background: #fed7d7;
            color: #742a2a;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }

        .actions {
            display: flex;
            gap: 5px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination .page-link {
            padding: 8px 12px;
            margin: 0 2px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #667eea;
        }

        .pagination .page-link:hover {
            background: #667eea;
            color: white;
        }

        .pagination .page-item.active .page-link {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        /* Estilos para el encargado de cocina */
        .cocina-actions {
            display: flex;
            gap: 5px;
        }
    </style>

    <div class="container">
        <div class="header">
            <h1>Gestión de Recetas</h1>
            <div class="header-actions">
                @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
                    <a href="{{ route('recetas.create') }}" class="btn btn-primary">
                        + Nueva Receta
                    </a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Calorías</th>
                        <th>Tiempo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recetas as $receta)
                    <tr>
                        <td>{{ $receta->id_receta }}</td>
                        <td>{{ $receta->nombre_receta }}</td>
                        <td>{{ ucfirst($receta->tipo_comida) }}</td>
                        <td>{{ $receta->calorias }} cal</td>
                        <td>{{ $receta->tiempo_preparacion }} min</td>
                        <td>
                            @if($receta->activa)
                                <span class="badge badge-success">Activa</span>
                            @else
                                <span class="badge badge-danger">Inactiva</span>
                            @endif
                        </td>
                        <td class="actions">
                            <!-- Botón VER - Disponible para todos los roles -->
                            <a href="{{ route('recetas.show', $receta->id_receta) }}" class="btn btn-primary btn-sm">Ver</a>

                            <!-- Botones de edición, activar/desactivar y eliminar - Solo para nutricionista y admin -->
                            @if(auth()->user()->isAdmin() || auth()->user()->isNutricionista())
                                <a href="{{ route('recetas.edit', $receta->id_receta) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('recetas.toggle-status', $receta->id_receta) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">
                                        {{ $receta->activa ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                                <form action="{{ route('recetas.destroy', $receta->id_receta) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta receta?')">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $recetas->links() }}
        </div>
    </div>
@endsection