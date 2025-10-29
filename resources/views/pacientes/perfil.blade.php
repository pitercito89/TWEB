@extends('layouts.app')

@section('title', 'Mi Perfil - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Mi Perfil</h1>
    </div>

    @if(session('success'))
        <div style="background: #c6f6d5; color: #22543d; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
        <!-- Información Personal -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px;">👤 Información Personal</h3>
            
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: white; font-size: 2rem; font-weight: bold;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h4 style="color: #2d3748;">{{ $user->name }}</h4>
                <span style="background: #e2e8f0; color: #4a5568; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                    {{ ucfirst($user->rol) }}
                </span>
            </div>

            <div style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">📧 Email</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $user->email }}</div>
                </div>

                @if($user->telefono)
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">📞 Teléfono</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $user->telefono }}</div>
                </div>
                @endif

                @if($user->fecha_nacimiento)
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">🎂 Fecha de Nacimiento</div>
                    <div style="font-weight: 600; color: #2d3748;">
                        {{ \Carbon\Carbon::parse($user->fecha_nacimiento)->format('d/m/Y') }}
                    </div>
                </div>
                @endif

                @if($user->direccion)
                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">📍 Dirección</div>
                    <div style="font-weight: 600; color: #2d3748;">{{ $user->direccion }}</div>
                </div>
                @endif

                <div style="margin-bottom: 15px;">
                    <div style="font-size: 0.9rem; color: #718096; margin-bottom: 5px;">📅 Miembro desde</div>
                    <div style="font-weight: 600; color: #2d3748;">
                        {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Edición -->
        <div class="card">
            <h3 style="color: #2d3748; margin-bottom: 20px;">✏️ Editar Información</h3>

            @if($errors->any())
                <div style="background: #fed7d7; color: #e53e3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('paciente.actualizar_perfil') }}" method="POST">
                @csrf
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label for="name" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                            Nombre Completo *
                        </label>
                        <input type="text" id="name" name="name" 
                               value="{{ old('name', $user->name) }}" 
                               style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    </div>

                    <div>
                        <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                            Email *
                        </label>
                        <input type="email" id="email" name="email" 
                               value="{{ old('email', $user->email) }}" 
                               style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label for="telefono" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                            Teléfono
                        </label>
                        <input type="text" id="telefono" name="telefono" 
                               value="{{ old('telefono', $user->telefono) }}" 
                               style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    </div>

                    <div>
                        <label for="fecha_nacimiento" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                            Fecha de Nacimiento
                        </label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                               value="{{ old('fecha_nacimiento', $user->fecha_nacimiento) }}" 
                               style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="direccion" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Dirección
                    </label>
                    <textarea id="direccion" name="direccion" 
                              placeholder="Ingresa tu dirección completa..."
                              style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; resize: vertical; min-height: 80px;">{{ old('direccion', $user->direccion) }}</textarea>
                </div>

                <div style="text-align: center;">
                    <button type="submit" 
                            style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                        Actualizar Perfil
                    </button>
                </div>
            </form>

            <!-- Cambio de Contraseña -->
            <div style="border-top: 1px solid #e2e8f0; margin-top: 30px; padding-top: 20px;">
                <h4 style="color: #2d3748; margin-bottom: 15px;">🔒 Cambiar Contraseña</h4>
                <p style="color: #718096; margin-bottom: 15px;">
                    Para cambiar tu contraseña, contacta con el administrador del sistema.
                </p>
                <a href="mailto:admin@carecenter.com" 
                   style="background: #edf2f7; color: #4a5568; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
                    📧 Contactar Administrador
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="dashboard-cards" style="margin-top: 30px;">
        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #fed7d7; color: #e53e3e;">📅</div>
                <div>
                    <h3>Citas Totales</h3>
                    <p>Historial completo</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['totalCitas'] ?? 0 }}</div>
            <a href="{{ route('paciente.citas') }}" class="card-link">Ver citas →</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #faf089; color: #d69e2e;">🚚</div>
                <div>
                    <h3>Entregas Recibidas</h3>
                    <p>Total de paquetes</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['totalEntregas'] ?? 0 }}</div>
            <a href="{{ route('paciente.entregas') }}" class="card-link">Ver entregas →</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #c6f6d5; color: #38a169;">📝</div>
                <div>
                    <h3>Contratos Activos</h3>
                    <p>Servicios vigentes</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['contratosActivos'] ?? 0 }}</div>
            <a href="{{ route('paciente.contratos') }}" class="card-link">Ver contratos →</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-icon" style="background: #bee3f8; color: #3182ce;">⭐</div>
                <div>
                    <h3>Meses Activo</h3>
                    <p>Tiempo en el sistema</p>
                </div>
            </div>
            <div class="card-stats">{{ $estadisticas['mesesActivo'] ?? 1 }}</div>
            <div style="color: #718096; font-size: 0.9rem; margin-top: 5px;">
                desde {{ \Carbon\Carbon::parse($user->created_at)->format('m/Y') }}
            </div>
        </div>
    </div>
@endsection