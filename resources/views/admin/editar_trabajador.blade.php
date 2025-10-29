@extends('layouts.app')

@section('title', 'Editar Trabajador - CareCenter')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2>✏️ Editar Trabajador</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores') }}">Trabajadores</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('admin.trabajadores.ver', $trabajador->id) }}">{{ $trabajador->name }}</a></li>
                                    <li class="breadcrumb-item active">Editar</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('admin.trabajadores.ver', $trabajador->id) }}" class="btn btn-outline-info">👁️ Ver</a>
                            <a href="{{ route('admin.trabajadores') }}" class="btn btn-secondary">← Volver</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.trabajadores.actualizar', $trabajador->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Información Básica -->
                        <div class="section-title">
                            <h5>📝 Información Básica</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre Completo *</label>
                                    <input type="text" id="name" name="name" class="form-control" 
                                           value="{{ old('name', $trabajador->name) }}" required>
                                    <small class="form-text text-muted">Nombre completo del trabajador</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" class="form-control" 
                                           value="{{ old('email', $trabajador->email) }}" required>
                                    <small class="form-text text-muted">Correo electrónico único</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rol">Rol *</label>
                                    <select id="rol" name="rol" class="form-control" required>
                                        <option value="">Seleccionar rol</option>
                                        @foreach($roles as $key => $value)
                                            <option value="{{ $key }}" 
                                                {{ old('rol', $trabajador->rol) == $key ? 'selected' : '' }}>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Define los permisos del trabajador</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telefono">Teléfono</label>
                                    <input type="text" id="telefono" name="telefono" class="form-control" 
                                           value="{{ old('telefono', $trabajador->telefono) }}"
                                           placeholder="Ej: +1 234 567 8900">
                                    <small class="form-text text-muted">Número de contacto opcional</small>
                                </div>
                            </div>
                        </div>

                        <!-- Información Adicional -->
                        <div class="section-title">
                            <h5>📍 Información Adicional</h5>
                        </div>

                        <div class="form-group">
                            <label for="direccion">Dirección</label>
                            <textarea id="direccion" name="direccion" class="form-control" rows="3"
                                      placeholder="Dirección completa del trabajador...">{{ old('direccion', $trabajador->direccion) }}</textarea>
                            <small class="form-text text-muted">Dirección física (opcional)</small>
                        </div>

                        <!-- Seguridad -->
                        <div class="section-title">
                            <h5>🔒 Seguridad</h5>
                        </div>

                        <div class="alert alert-info">
                            <strong>💡 Información:</strong> Solo completa los campos de contraseña si deseas cambiarla.
                            Deja en blanco para mantener la contraseña actual.
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Nueva Contraseña</label>
                                    <input type="password" id="password" name="password" class="form-control"
                                           placeholder="Dejar en blanco para no cambiar">
                                    <small class="form-text text-muted">Mínimo 8 caracteres</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">Confirmar Nueva Contraseña</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" 
                                           class="form-control" placeholder="Confirmar nueva contraseña">
                                </div>
                            </div>
                        </div>

                        <!-- Estado del Trabajador -->
                        <div class="section-title">
                            <h5>⚙️ Estado del Trabajador</h5>
                        </div>

                        <div class="form-group">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                                       value="1" {{ old('activo', $trabajador->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">
                                    <strong>Cuenta Activa</strong>
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Cuando está desactivado, el trabajador no puede iniciar sesión en el sistema
                            </small>
                        </div>

                        <!-- Información del Sistema (Solo lectura) -->
                        <div class="section-title">
                            <h5>🔧 Información del Sistema</h5>
                        </div>

                        <div class="system-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <strong>ID del Trabajador:</strong>
                                        <span>{{ $trabajador->id }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong>Fecha de Registro:</strong>
                                        <span>{{ $trabajador->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <strong>Última Actualización:</strong>
                                        <span>{{ $trabajador->updated_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong>Estado Actual:</strong>
                                        <span>
                                            @if($trabajador->activo)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success">
                                💾 Guardar Cambios
                            </button>
                            <a href="{{ route('admin.trabajadores.ver', $trabajador->id) }}" class="btn btn-outline-secondary">
                                👁️ Ver Detalles
                            </a>
                            <a href="{{ route('admin.trabajadores') }}" class="btn btn-secondary">
                                ← Cancelar
                            </a>

                            <!-- Acciones Peligrosas -->
                            @if($trabajador->id !== auth()->id())
                            <div class="mt-3 pt-3 border-top">
                                <h6 class="text-danger">⚠️ Zona de Peligro</h6>
                                <div class="btn-group">
                                    <form action="{{ route('admin.trabajadores.estado', $trabajador->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning">
                                            @if($trabajador->activo)
                                                ⏸️ Desactivar Temporalmente
                                            @else
                                                ▶️ Activar Trabajador
                                            @endif
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.trabajadores.eliminar', $trabajador->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿ESTÁS SEGURO? Esta acción eliminará permanentemente al trabajador.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            🗑️ Eliminar Permanentemente
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @else
                            <div class="mt-3 pt-3 border-top">
                                <div class="alert alert-warning">
                                    <strong>⚠️ Nota:</strong> No puedes desactivar o eliminar tu propia cuenta.
                                </div>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.section-title {
    margin: 30px 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
}

.section-title h5 {
    color: #2d3748;
    font-weight: 600;
    margin: 0;
}

.form-group {
    margin-bottom: 25px;
}

label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.form-control {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-text {
    font-size: 0.85rem;
}

.alert {
    border-radius: 8px;
    border: none;
}

.alert-info {
    background: #ebf8ff;
    color: #2b6cb0;
}

.alert-warning {
    background: #fffaf0;
    color: #744210;
}

.system-info {
    background: #f7fafc;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #e2e8f0;
}

.info-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.form-actions {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 2px solid #e2e8f0;
}

.btn-group .btn {
    margin-right: 10px;
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 0;
}

.breadcrumb-item a {
    color: #667eea;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #718096;
}

.form-check-input:checked {
    background-color: #48bb78;
    border-color: #48bb78;
}

.badge {
    font-size: 0.75rem;
    padding: 4px 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-group .btn {
        margin-right: 0;
        margin-bottom: 10px;
    }
    
    .system-info .row {
        gap: 15px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación de contraseña en tiempo real
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    function validatePassword() {
        if (password.value !== passwordConfirmation.value) {
            passwordConfirmation.setCustomValidity('Las contraseñas no coinciden');
        } else {
            passwordConfirmation.setCustomValidity('');
        }
    }
    
    if (password && passwordConfirmation) {
        password.addEventListener('input', validatePassword);
        passwordConfirmation.addEventListener('input', validatePassword);
    }
    
    // Confirmación antes de enviar el formulario
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const passwordFilled = password.value.trim() !== '';
        const confirmationFilled = passwordConfirmation.value.trim() !== '';
        
        if ((passwordFilled && !confirmationFilled) || (!passwordFilled && confirmationFilled)) {
            e.preventDefault();
            alert('Por favor, completa ambos campos de contraseña o déjalos vacíos.');
        }
    });
});
</script>
@endsection