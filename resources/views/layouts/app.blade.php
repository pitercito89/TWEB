<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareCenter Nutrición - @yield('title', 'Dashboard')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .logo {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .logo h1 {
            color: #4a5568;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .logo span {
            color: #667eea;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            margin-bottom: 5px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #4a5568;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-links a:hover {
            background: #f7fafc;
            color: #667eea;
            border-left-color: #667eea;
        }

        .nav-links a.active {
            background: #edf2f7;
            color: #667eea;
            border-left-color: #667eea;
        }

        .nav-icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-details h2 {
            color: #2d3748;
            margin-bottom: 5px;
        }

        .user-role {
            background: #e2e8f0;
            color: #4a5568;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .logout-btn {
            background: #e53e3e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background: #c53030;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
        }

        .icon-patients { background: #bee3f8; color: #3182ce; }
        .icon-nutrition { background: #c6f6d5; color: #38a169; }
        .icon-orders { background: #faf089; color: #d69e2e; }
        .icon-delivery { background: #fed7d7; color: #e53e3e; }

        .card h3 {
            color: #2d3748;
            margin-bottom: 5px;
        }

        .card p {
            color: #718096;
            font-size: 0.9rem;
        }

        .card-stats {
            font-size: 2rem;
            font-weight: bold;
            color: #2d3748;
            margin: 10px 0;
        }

        .card-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
        }

        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .quick-actions h3 {
            color: #2d3748;
            margin-bottom: 20px;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-btn {
            background: #f7fafc;
            border: 2px dashed #cbd5e0;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #4a5568;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #edf2f7;
            border-color: #667eea;
            color: #667eea;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="logo">
                <h1>Care<span>Center</span></h1>
                <p style="color: #718096; font-size: 0.9rem; margin-top: 5px;">Sistema de Nutrición</p>
            </div>
            
            <ul class="nav-links">
                <li><a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Dashboard
                </a></li>
                
                
                
                @if(auth()->user()->isAdmin())
                <li><a href="/recetas">
                    <span class="nav-icon">🍽️</span> Gestionar Recetas
                </a></li>
                <li><a href="{{ route('admin.trabajadores') }}" class="{{ request()->is('admin/trabajadores*') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span> Gestionar Trabajadores
                </a></li>
                <li><a href="{{ route('admin.planes') }}" class="{{ request()->is('admin/planes*') ? 'active' : '' }}">
                    <span class="nav-icon">📋</span> Gestionar Planes
                </a></li>
                @endif
                
                @if(auth()->user()->isNutricionista())
                <li><a href="{{ route('nutricionista.pacientes') }}" class="{{ request()->is('nutricionista/pacientes*') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span> Mis Pacientes
                </a></li>
                
                <li><a href="{{ route('nutricionista.calendario_citas') }}" class="{{ request()->is('nutricionista/calendario*') ? 'active' : '' }}">
                    <span class="nav-icon">📅</span> Calendario
                </a></li>
                
                <li><a href="{{ route('nutricionista.historial_consultas') }}" class="{{ request()->is('nutricionista/consultas*') ? 'active' : '' }}">
                    <span class="nav-icon">📋</span> Historial Consultas
                </a></li>


                <li><a href="/consultas">
                    <span class="nav-icon">📋</span> Consultas
                </a></li>
                <li><a href="/planes">
                    <span class="nav-icon">🍎</span> Planes Alimenticios
                </a></li>
                @endif

                
                @if(auth()->user()->isPaciente())
                
                <li><a href="{{ route('paciente.citas') }}" class="{{ request()->is('paciente/citas*') ? 'active' : '' }}">
                    <span class="nav-icon">📅</span> Mis Citas
                </a></li>
                
                <li><a href="{{ route('paciente.entregas') }}" class="{{ request()->is('paciente/entregas*') ? 'active' : '' }}">
                    <span class="nav-icon">🚚</span> Mis Entregas
                </a></li>
                
                <li><a href="{{ route('paciente.contratos') }}" class="{{ request()->is('paciente/contratos*') ? 'active' : '' }}">
                    <span class="nav-icon">📝</span> Mis Contratos
                </a></li>

                <li><a href="{{ route('paciente.mi_plan') }}" class="{{ request()->is('paciente*') ? 'active' : '' }}">
                    <span class="nav-icon">📝</span> Mi Plan
                </a></li>

                <li><a href="{{ route('paciente.mis_mediciones') }}" class="{{ request()->is('paciente*') ? 'active' : '' }}">
                    <span class="nav-icon">📝</span> Mis Mediciones
                </a></li>
                
                @endif
                
                @if(auth()->user()->isEncargadoCocina() || auth()->user()->isAdmin())
                <li><a href="{{ route('ordenes-produccion.index') }}" class="{{ request()->is('ordenes-produccion*') ? 'active' : '' }}">
                    <span class="nav-icon">👨‍🍳</span> Órdenes Producción
                </a></li>
                @endif
                @if(auth()->user()->isEncargadoCocina() || auth()->user()->isAdmin() || auth()->user()->isNutricionista())
                <li><a href="{{ route('recetas.index') }}" class="{{ request()->is('recetas*') ? 'active' : '' }}">
                    <span class="nav-icon">🍽️</span> Ver Recetas
                </a></li>
                @endif
                @if(auth()->user()->isRepartidor() || auth()->user()->isAdmin())
                <li><a href="{{ route('rutas-entrega.index') }}" class="{{ request()->is('rutas-entrega*') ? 'active' : '' }}">
                    <span class="nav-icon">🚚</span> Mis Rutas
                </a></li>
                @endif
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-details">
                        <h2>Bienvenido, {{ auth()->user()->name }}</h2>
                        <span class="user-role">{{ ucfirst(auth()->user()->rol) }}</span>
                    </div>
                </div>
                
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="logout-btn">Cerrar Sesión</button>
                </form>
            </div>

            <!-- Content -->
            @yield('content')
        </main>
    </div>
</body>
</html>