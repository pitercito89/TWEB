@extends('layouts.app')

@section('title', 'Gestión de Trabajadores - CareCenter')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>👥 Gestión de Trabajadores</h1>
            <a href="{{ route('admin.trabajadores.crear') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-1"></i> Nuevo Trabajador
            </a>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 col-6 mb-3">
            <div class="card stat-card bg-gradient-primary">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👥</div>
                    <h2 class="stat-number">{{ $estadisticas['total'] }}</h2>
                    <p class="stat-label">Total Trabajadores</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6 mb-3">
            <div class="card stat-card bg-gradient-admin">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👑</div>
                    <h2 class="stat-number">{{ $estadisticas['administradores'] }}</h2>
                    <p class="stat-label">Administradores</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6 mb-3">
            <div class="card stat-card bg-gradient-nutri">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">🥗</div>
                    <h2 class="stat-number">{{ $estadisticas['nutricionistas'] }}</h2>
                    <p class="stat-label">Nutricionistas</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6 mb-3">
            <div class="card stat-card bg-gradient-cocina">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">👨‍🍳</div>
                    <h2 class="stat-number">{{ $estadisticas['encargados_cocina'] }}</h2>
                    <p class="stat-label">Cocina</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6 mb-3">
            <div class="card stat-card bg-gradient-repartidor">
                <div class="card-body text-center">
                    <div class="stat-icon mb-2">🚚</div>
                    <h2 class="stat-number">{{ $estadisticas['repartidores'] }}</h2>
                    <p class="stat-label">Repartidores</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.trabajadores.buscar') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Nombre o email..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Rol</label>
                    <select name="rol" class="form-select">
                        <option value="">Todos los roles</option>
                        @foreach($roles as $key => $value)
                            <option value="{{ $key }}" {{ request('rol') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activos</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Trabajadores -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Lista de Trabajadores</h5>
            <span class="badge bg-primary">{{ $trabajadores->total() }} registros</span>
        </div>
        <div class="card-body p-0">
            @if($trabajadores->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th>Registro</th>
                                <th class="text-center pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trabajadores as $trabajador)
                            <tr class="align-middle">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            {{ strtoupper(substr($trabajador->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong class="d-block">{{ $trabajador->name }}</strong>
                                            <small class="text-muted">ID: {{ $trabajador->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="email-cell">
                                        <i class="fas fa-envelope me-1 text-muted"></i>
                                        {{ $trabajador->email }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-rol {{ $trabajador->rol }}">
                                        {{ $roles[$trabajador->rol] ?? $trabajador->rol }}
                                    </span>
                                </td>
                                <td>
                                    @if($trabajador->telefono)
                                        <div class="phone-cell">
                                            <i class="fas fa-phone me-1 text-muted"></i>
                                            {{ $trabajador->telefono }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($trabajador->activo)
                                        <span class="badge bg-success badge-status">
                                            <i class="fas fa-check-circle me-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger badge-status">
                                            <i class="fas fa-times-circle me-1"></i>Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $trabajador->created_at->format('d/m/Y') }}
                                    </small>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <!-- Botón Ver -->
                                        <a href="{{ route('admin.trabajadores.ver', $trabajador->id) }}" 
                                           class="btn btn-outline-info btn-action" 
                                           data-bs-toggle="tooltip" 
                                           title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <!-- Botón Editar -->
                                        <a href="{{ route('admin.trabajadores.editar', $trabajador->id) }}" 
                                           class="btn btn-outline-warning btn-action"
                                           data-bs-toggle="tooltip"
                                           title="Editar información">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Botón Estado -->
                                        <form action="{{ route('admin.trabajadores.estado', $trabajador->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn {{ $trabajador->activo ? 'btn-outline-secondary' : 'btn-outline-success' }} btn-action"
                                                    data-bs-toggle="tooltip"
                                                    title="{{ $trabajador->activo ? 'Desactivar' : 'Activar' }}">
                                                <i class="fas {{ $trabajador->activo ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>

                                        <!-- Botón Eliminar -->
                                        @if($trabajador->id !== auth()->id())
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-action btn-delete"
                                                data-bs-toggle="tooltip"
                                                data-worker-name="{{ $trabajador->name }}"
                                                data-worker-rol="{{ $roles[$trabajador->rol] ?? $trabajador->rol }}"
                                                data-form-action="{{ route('admin.trabajadores.eliminar', $trabajador->id) }}"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @else
                                        <button class="btn btn-outline-secondary btn-action" disabled
                                                data-bs-toggle="tooltip"
                                                title="Tu cuenta">
                                            <i class="fas fa-user"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Mostrando {{ $trabajadores->firstItem() }} - {{ $trabajadores->lastItem() }} de {{ $trabajadores->total() }} registros
                        </div>
                        <div>
                            {{ $trabajadores->onEachSide(1)->links() }}
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <div class="empty-icon">👥</div>
                        <h4>No se encontraron trabajadores</h4>
                        <p class="text-muted mb-4">No hay trabajadores registrados con los criterios de búsqueda actuales.</p>
                        <a href="{{ route('admin.trabajadores.crear') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i> Crear Primer Trabajador
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de Confirmación para Eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <i class="fas fa-trash-alt text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5>¿Eliminar trabajador?</h5>
                <p class="mb-3">¿Estás seguro de eliminar a <strong id="workerName"></strong>?</p>
                <div class="alert alert-warning text-start small">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancelar
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Sí, Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tarjetas */
    .card {
        border: none;
        border-radius: 12px;
        transition: .25s ease-in-out;
        background: linear-gradient(145deg, #ffffff 0%, #f3f7ff 100%);
        box-shadow: 0 4px 10px rgba(0,0,0,.08);
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0,0,0,.14);
    }
    
    /* Encabezados de tabla */
    .table {
        border-radius: 8px !important;
        overflow: hidden;
    }
    .table thead {
        background: #0d6efd;
        color: #fff;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: .5px;
    }
    
    /* Badges */
    .badge {
        padding: .45em .75em;
        font-size: 13px;
        border-radius: 30px;
        font-weight: 600;
    }
    .badge-success {
        background-color: #28a745 !important;
    }
    .badge-warning {
        background-color: #f1c40f !important;
        color: #000;
    }
    .badge-danger {
        background-color: #e74c3c !important;
    }
    
    /* Imágenes perfil */
    .avatar {
        width: 38px;
        height: 38px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #d9d9d9;
        transition: .3s;
    }
    .avatar:hover {
        transform: scale(1.1);
    }
    
    /* BOTONES MEJORADOS 🔥 */
    .btn {
        border-radius: 8px !important;
        font-weight: 600;
        transition: .25s;
        padding: 6px 14px;
    }
    .btn-primary {
        background: #0d6efd;
        border: none;
    }
    .btn-primary:hover {
        background: #0956c7;
    }
    .btn-secondary {
        background: #6c757d;
        border: none;
    }
    .btn-secondary:hover {
        background: #565e64;
    }
    .btn-danger {
        background: #dc3545;
        border: none;
    }
    .btn-danger:hover {
        background: #b02a37;
    }
    
    /* MENSAJE DE ELIMINACIÓN MODERNO ✅ */
    .alert-delete {
        background: #ffe6e9;
        border-left: 5px solid #ff4b5c;
        color: #9b1c27;
        padding: 14px;
        font-weight: 600;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown .4s ease-out;
    }
    .alert-delete i {
        font-size: 20px;
    }
    
    /* Animación mensaje */
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    </style>
    

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Modal de eliminación
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    // Manejar clic en botones de eliminar
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const workerName = this.getAttribute('data-worker-name');
            const workerRol = this.getAttribute('data-worker-rol');
            const formAction = this.getAttribute('data-form-action');
            
            // Actualizar modal con información del trabajador
            document.getElementById('workerName').textContent = workerName + ' (' + workerRol + ')';
            document.getElementById('deleteForm').action = formAction;
            
            // Mostrar modal
            deleteModal.show();
        });
    });

    // Confirmación para cambiar estado
    document.querySelectorAll('form[action*="estado"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button');
            const isActivating = button.classList.contains('btn-outline-success');
            const workerName = this.closest('tr').querySelector('strong').textContent;
            
            if (!confirm(`¿Estás seguro de que deseas ${isActivating ? 'activar' : 'desactivar'} a ${workerName}?`)) {
                e.preventDefault();
            }
        });
    });

    // Mostrar notificaciones
    @if(session('success'))
        showNotification('{{ session('success') }}', 'success');
    @endif

    @if(session('error'))
        showNotification('{{ session('error') }}', 'error');
    @endif
});

function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
    notification.style.cssText = `
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;
    notification.innerHTML = `
        <i class="fas ${icon} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}
</script>
@endsection