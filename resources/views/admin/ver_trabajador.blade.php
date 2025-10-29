@extends('layouts.app')

@section('title', 'Detalle Trabajador - CareCenter')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>👤 Detalle del Trabajador</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores') }}">Trabajadores</a></li>
                        <li class="breadcrumb-item active">{{ $trabajador->name }}</li>
                    </ol>
                </nav>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.trabajadores.editar', $trabajador->id) }}" class="btn btn-primary">✏️ Editar</a>
                <a href="{{ route('admin.trabajadores') }}" class="btn btn-secondary">← Volver</a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Principal -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar-profile mb-3">
                        {{ strtoupper(substr($trabajador->name, 0, 1)) }}
                    </div>
                    <h3>{{ $trabajador->name }}</h3>
                    <span class="badge badge-rol {{ $trabajador->rol }}">
                        {{ $roles[$trabajador->rol] ?? $trabajador->rol }}
                    </span>
                    
                    <div class="mt-3">
                        @if($trabajador->activo)
                            <span class="badge bg-success">🟢 Activo</span>
                        @else
                            <span class="badge bg-danger">🔴 Inactivo</span>
                        @endif
                    </div>

                    <div class="worker-info mt-4">
                        <div class="info-item">
                            <strong>📧 Email:</strong>
                            <span>{{ $trabajador->email }}</span>
                        </div>
                        <div class="info-item">
                            <strong>📞 Teléfono:</strong>
                            <span>{{ $trabajador->telefono ?? 'No especificado' }}</span>
                        </div>
                        <div class="info-item">
                            <strong>📅 Registrado:</strong>
                            <span>{{ $trabajador->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="info-item">
                            <strong>🆔 ID:</strong>
                            <span>{{ $trabajador->id }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dirección -->
            @if($trabajador->direccion)
            <div class="card mt-4">
                <div class="card-header">
                    <h5>📍 Dirección</h5>
                </div>
                <div class="card-body">
                    <p>{{ $trabajador->direccion }}</p>
                </div>
            </div>
            @endif

            <!-- Acciones Rápidas -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5>⚡ Acciones</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.trabajadores.editar', $trabajador->id) }}" 
                           class="btn btn-outline-primary">✏️ Editar Información</a>
                        
                        <form action="{{ route('admin.trabajadores.estado', $trabajador->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning w-100">
                                @if($trabajador->activo)
                                    ⏸️ Desactivar
                                @else
                                    ▶️ Activar
                                @endif
                            </button>
                        </form>

                        @if($trabajador->id !== auth()->id())
                        <form action="{{ route('admin.trabajadores.eliminar', $trabajador->id) }}" method="POST"
                              onsubmit="return confirm('¿Estás seguro de eliminar este trabajador?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">🗑️ Eliminar</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas y Información Adicional -->
        <div class="col-md-8">
            <!-- Estadísticas según Rol -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>📊 Estadísticas del Trabajador</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($trabajador->rol === 'nutricionista')
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['total_pacientes'] ?? 0 }}</div>
                                    <div class="stat-label">Pacientes Totales</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['consultas_mes'] ?? 0 }}</div>
                                    <div class="stat-label">Consultas este Mes</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['planes_activos'] ?? 0 }}</div>
                                    <div class="stat-label">Planes Activos</div>
                                </div>
                            </div>

                        @elseif($trabajador->rol === 'encargado_cocina')
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['ordenes_mes'] ?? 0 }}</div>
                                    <div class="stat-label">Órdenes este Mes</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['ordenes_pendientes'] ?? 0 }}</div>
                                    <div class="stat-label">Órdenes Pendientes</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['ordenes_completadas'] ?? 0 }}</div>
                                    <div class="stat-label">Órdenes Completadas</div>
                                </div>
                            </div>

                        @elseif($trabajador->rol === 'repartidor')
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['entregas_mes'] ?? 0 }}</div>
                                    <div class="stat-label">Entregas este Mes</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['entregas_completadas'] ?? 0 }}</div>
                                    <div class="stat-label">Entregas Completadas</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['kilometros_mes'] ?? 0 }} km</div>
                                    <div class="stat-label">Kilómetros Recorridos</div>
                                </div>
                            </div>

                        @elseif($trabajador->rol === 'administrador')
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['total_trabajadores'] ?? 0 }}</div>
                                    <div class="stat-label">Trabajadores</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">{{ $estadisticas['total_pacientes'] ?? 0 }}</div>
                                    <div class="stat-label">Pacientes</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item text-center">
                                    <div class="stat-number">${{ number_format($estadisticas['ingresos_mes'] ?? 0, 2) }}</div>
                                    <div class="stat-label">Ingresos del Mes</div>
                                </div>
                            </div>

                        @else
                            <div class="col-12 text-center">
                                <p class="text-muted">No hay estadísticas disponibles para este rol.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Información del Sistema -->
            <div class="card">
                <div class="card-header">
                    <h5>🔧 Información del Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-system">
                                <strong>Última Actualización:</strong>
                                <span>{{ $trabajador->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="info-system">
                                <strong>Estado de Cuenta:</strong>
                                <span>
                                    @if($trabajador->activo)
                                        <span class="text-success">✅ Activa</span>
                                    @else
                                        <span class="text-danger">❌ Inactiva</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-system">
                                <strong>Email Verificado:</strong>
                                <span>
                                    @if($trabajador->email_verified_at)
                                        <span class="text-success">✅ Sí</span>
                                    @else
                                        <span class="text-warning">⚠️ No verificado</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-system">
                                <strong>Miembro desde:</strong>
                                <span>{{ $trabajador->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actividad Reciente (Puedes expandir esto) -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5>📈 Actividad Reciente</h5>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        <div class="activity-item">
                            <div class="activity-icon">📅</div>
                            <div class="activity-content">
                                <strong>Cuenta creada</strong>
                                <span>{{ $trabajador->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon">✏️</div>
                            <div class="activity-content">
                                <strong>Última actualización</strong>
                                <span>{{ $trabajador->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        <!-- Puedes agregar más actividades aquí -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-profile {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    margin: 0 auto;
}

.badge-rol {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
}

.badge-rol.administrador { background: #e53e3e; color: white; }
.badge-rol.nutricionista { background: #3182ce; color: white; }
.badge-rol.encargado_cocina { background: #38a169; color: white; }
.badge-rol.repartidor { background: #d69e2e; color: white; }

.worker-info .info-item {
    margin-bottom: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #f1f1f1;
}

.worker-info .info-item:last-child {
    border-bottom: none;
}

.stat-item {
    padding: 20px;
    border-radius: 10px;
    background: #f8fafc;
    transition: transform 0.2s;
}

.stat-item:hover {
    transform: translateY(-2px);
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #2d3748;
}

.stat-label {
    color: #718096;
    font-size: 0.9rem;
    margin-top: 5px;
}

.info-system {
    margin-bottom: 15px;
    padding: 10px;
    background: #f8fafc;
    border-radius: 6px;
}

.activity-timeline {
    position: relative;
}

.activity-item {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    position: relative;
}

.activity-item:last-child {
    margin-bottom: 0;
}

.activity-icon {
    width: 40px;
    height: 40px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
}

.activity-content {
    flex: 1;
}

.activity-content strong {
    display: block;
    color: #2d3748;
}

.activity-content span {
    color: #718096;
    font-size: 0.9rem;
}

.btn-group .btn {
    margin-left: 10px;
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 0;
}
</style>
@endsection