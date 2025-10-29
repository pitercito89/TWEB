<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\PacienteController;
use App\Models\User;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/register/workers', [AuthController::class, 'register']);

// Ruta de información de la API
Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'CareCenter Nutrición API',
        'version' => '1.0',
        'endpoints' => [
            'auth' => [
                'POST /api/register' => 'Registrar nuevo usuario',
                'POST /api/login' => 'Iniciar sesión',
                'POST /api/logout' => 'Cerrar sesión (requiere token)',
                'GET /api/user' => 'Obtener usuario actual (requiere token)'
            ],
            'pacientes' => [
                'GET /api/pacientes' => 'Listar pacientes (requiere auth)',
                'POST /api/pacientes' => 'Crear paciente (requiere auth)',
                'GET /api/pacientes/{id}' => 'Obtener paciente (requiere auth)',
                'PUT /api/pacientes/{id}' => 'Actualizar paciente (requiere auth)',
                'DELETE /api/pacientes/{id}' => 'Eliminar paciente (requiere auth)'
            ],
            'dashboards' => [
                'GET /api/dashboard' => 'Dashboard general',
                'GET /api/admin/dashboard' => 'Dashboard administrador',
                'GET /api/nutricionista/dashboard' => 'Dashboard nutricionista', 
                'GET /api/paciente/dashboard' => 'Dashboard paciente',
                'GET /api/cocina/ordenes' => 'Órdenes cocina',
                'GET /api/repartidor/rutas' => 'Rutas repartidor'
            ]
        ]
    ]);
});

// Rutas protegidas
Route::middleware(['auth:sanctum'])->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // API Resource para Pacientes
    Route::apiResource('pacientes', PacienteController::class);

    // Rutas para administrador (control total)
    Route::middleware(['auth.admin'])->group(function () {
        Route::get('/admin/dashboard', function () {
            $stats = [
                'total_pacientes' => User::where('rol', 'paciente')->count(),
                'total_nutricionistas' => User::where('rol', 'nutricionista')->count(),
                'total_encargados_cocina' => User::where('rol', 'encargado_cocina')->count(),
                'total_repartidores' => User::where('rol', 'repartidor')->count(),
                'usuarios_activos' => User::where('activo', true)->count(),
                'usuarios_totales' => User::count()
            ];

            return response()->json([
                'success' => true,
                'message' => 'Panel de administrador - Acceso total',
                'stats' => $stats,
                'actions' => [
                    'gestion_usuarios' => '/api/admin/usuarios',
                    'gestion_pacientes' => '/api/pacientes',
                    'reportes_sistema' => '/api/admin/reportes'
                ]
            ]);
        });
        
        Route::get('/admin/usuarios', function () {
            $usuarios = User::all()->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'rol' => $user->rol,
                    'telefono' => $user->telefono,
                    'fecha_registro' => $user->created_at->format('Y-m-d H:i:s'),
                    'activo' => $user->activo
                ];
            });

            return response()->json([
                'success' => true,
                'total_usuarios' => $usuarios->count(),
                'data' => $usuarios
            ]);
        });

        Route::get('/admin/reportes', function () {
            return response()->json([
                'success' => true,
                'message' => 'Reportes del sistema',
                'reportes' => [
                    'usuarios_por_rol' => User::groupBy('rol')->selectRaw('rol, count(*) as total')->get(),
                    'registros_ultimo_mes' => User::where('created_at', '>=', now()->subMonth())->count(),
                    'estadisticas_generales' => [
                        'total_usuarios' => User::count(),
                        'pacientes_activos' => User::where('rol', 'paciente')->where('activo', true)->count(),
                        'personal_activo' => User::where('rol', '!=', 'paciente')->where('activo', true)->count()
                    ]
                ]
            ]);
        });
    });

    // Rutas para nutricionista
    Route::middleware(['auth.nutricionista'])->group(function () {
        Route::get('/nutricionista/dashboard', function (Request $request) {
            $user = $request->user();
            $totalPacientes = User::where('rol', 'paciente')->count();
            $pacientesRecientes = User::where('rol', 'paciente')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get(['id', 'name', 'email', 'created_at']);

            return response()->json([
                'success' => true,
                'message' => 'Panel de nutricionista - Gestión de pacientes',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'rol' => $user->rol
                ],
                'estadisticas' => [
                    'total_pacientes' => $totalPacientes,
                    'consultas_hoy' => 0, // Puedes agregar lógica real aquí
                    'evaluaciones_pendientes' => 0
                ],
                'pacientes_recientes' => $pacientesRecientes,
                'acciones_disponibles' => [
                    'ver_pacientes' => '/api/pacientes',
                    'gestionar_consultas' => '/api/nutricionista/consultas',
                    'crear_planes' => '/api/nutricionista/planes'
                ]
            ]);
        });
        
        Route::get('/nutricionista/consultas', function () {
            return response()->json([
                'success' => true,
                'message' => 'Gestión de consultas médicas',
                'data' => [
                    'consultas_hoy' => [],
                    'consultas_programadas' => [],
                    'historial_consultas' => []
                ],
                'total_consultas' => 0
            ]);
        });

        Route::get('/nutricionista/planes', function () {
            return response()->json([
                'success' => true,
                'message' => 'Gestión de planes alimenticios',
                'data' => []
            ]);
        });

        // Nutricionista puede ver pacientes
        Route::get('/nutricionista/pacientes', [PacienteController::class, 'index']);
    });

    // Rutas para paciente
    Route::middleware(['auth.paciente'])->group(function () {
        Route::get('/paciente/dashboard', function (Request $request) {
            $user = $request->user();

            return response()->json([
                'success' => true,
                'message' => 'Panel de paciente - Mis planes y seguimiento',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'rol' => $user->rol,
                    'telefono' => $user->telefono,
                    'fecha_nacimiento' => $user->fecha_nacimiento,
                    'direccion' => $user->direccion
                ],
                'mi_plan' => [
                    'nombre' => 'Plan Básico Personalizado',
                    'estado' => 'Activo',
                    'fecha_inicio' => '2024-01-01',
                    'fecha_fin' => '2024-02-01',
                    'objetivo' => 'Pérdida de peso saludable',
                    'calorias_diarias' => 1800
                ],
                'proxima_consulta' => [
                    'fecha' => '2024-01-20',
                    'hora' => '10:00 AM',
                    'tipo' => 'Seguimiento quincenal',
                    'nutricionista' => 'Dra. María González'
                ],
                'mi_progreso' => [
                    'peso_actual' => '72.5 kg',
                    'peso_objetivo' => '68.0 kg',
                    'imc' => '24.1',
                    'ultima_medicion' => '2024-01-15'
                ],
                'acciones' => [
                    'ver_mi_plan' => '/api/paciente/mi-plan',
                    'mis_mediciones' => '/api/paciente/mediciones',
                    'agendar_consulta' => '/api/paciente/agendar-consulta',
                    'ver_recetas' => '/api/paciente/recetas'
                ]
            ]);
        });
        
        Route::get('/paciente/mediciones', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Mis mediciones y progreso',
                'user' => $request->user()->only(['id', 'name', 'email']),
                'data' => [
                    'mediciones' => [],
                    'evolucion_peso' => [],
                    'estadisticas' => [
                        'peso_inicial' => '75.0 kg',
                        'peso_actual' => '72.5 kg',
                        'diferencia' => '-2.5 kg',
                        'semanas_seguimiento' => 2
                    ]
                ]
            ]);
        });

        Route::get('/paciente/mi-plan', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Mi plan alimenticio personalizado',
                'plan' => [
                    'desayuno' => ['Ejemplo: Avena con frutas'],
                    'almuerzo' => ['Ejemplo: Ensalada con pollo'],
                    'cena' => ['Ejemplo: Pescado con verduras'],
                    'snacks' => ['Frutos secos, yogurt']
                ]
            ]);
        });
    });

    // Rutas para encargado de cocina
    Route::middleware(['auth.encargado_cocina'])->group(function () {
        Route::get('/cocina/ordenes', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Órdenes de producción - Gestión de cocina',
                'user' => $request->user()->only(['id', 'name', 'email']),
                'estadisticas' => [
                    'ordenes_pendientes' => 5,
                    'ordenes_completadas_hoy' => 12,
                    'ordenes_para_manana' => 8,
                    'recetas_a_preparar' => 15
                ],
                'ordenes_del_dia' => [
                    [
                        'id' => 1,
                        'paciente' => 'Juan Pérez',
                        'plan' => 'Plan Básico',
                        'estado' => 'Pendiente',
                        'hora_entrega' => '08:00 AM'
                    ],
                    [
                        'id' => 2, 
                        'paciente' => 'María García',
                        'plan' => 'Plan Premium',
                        'estado' => 'En preparación',
                        'hora_entrega' => '08:30 AM'
                    ]
                ],
                'acciones' => [
                    'ver_recetas' => '/api/cocina/recetas',
                    'gestionar_inventario' => '/api/cocina/inventario',
                    'nueva_orden' => '/api/cocina/ordenes/nueva'
                ]
            ]);
        });

        Route::get('/cocina/recetas', function () {
            return response()->json([
                'success' => true,
                'message' => 'Recetas disponibles',
                'data' => []
            ]);
        });
    });

    // Rutas para repartidor
    Route::middleware(['auth.repartidor'])->group(function () {
        Route::get('/repartidor/rutas', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Rutas de entrega - Gestión de entregas',
                'user' => $request->user()->only(['id', 'name', 'email']),
                'estadisticas' => [
                    'entregas_pendientes' => 8,
                    'entregas_completadas_hoy' => 15,
                    'entregas_fallidas' => 0,
                    'kilometros_recorridos' => 45.2
                ],
                'rutas_hoy' => [
                    [
                        'id' => 1,
                        'direccion' => 'Av. Principal 123',
                        'paciente' => 'Ana López',
                        'hora_entrega' => '07:00-09:00 AM',
                        'estado' => 'Pendiente'
                    ],
                    [
                        'id' => 2,
                        'direccion' => 'Calle Secundaria 456', 
                        'paciente' => 'Carlos Ruiz',
                        'hora_entrega' => '09:00-11:00 AM',
                        'estado' => 'Pendiente'
                    ]
                ],
                'acciones' => [
                    'iniciar_ruta' => '/api/repartidor/rutas/iniciar',
                    'registrar_entrega' => '/api/repartidor/entregas/registrar',
                    'ver_historial' => '/api/repartidor/historial'
                ]
            ]);
        });

        Route::get('/repartidor/historial', function () {
            return response()->json([
                'success' => true,
                'message' => 'Historial de entregas',
                'data' => []
            ]);
        });
    });

    // Ruta general para todos los usuarios autenticados
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();
        
        $dashboardData = [
            'success' => true,
            'message' => 'Dashboard general API',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'rol' => $user->rol,
                'fecha_registro' => $user->created_at->format('Y-m-d')
            ],
            'rol' => $user->rol,
            'dashboard_especifico' => match($user->rol) {
                'admin' => '/api/admin/dashboard',
                'nutricionista' => '/api/nutricionista/dashboard',
                'paciente' => '/api/paciente/dashboard',
                'encargado_cocina' => '/api/cocina/ordenes',
                'repartidor' => '/api/repartidor/rutas',
                default => null
            }
        ];

        return response()->json($dashboardData);
    });
});

// Ruta para documentación de la API
Route::get('/documentation', function () {
    return response()->json([
        'success' => true,
        'message' => 'Documentación de CareCenter Nutrición API',
        'version' => '1.0',
        'autenticacion' => [
            'registro' => [
                'url' => 'POST /api/register',
                'body' => [
                    'name' => 'string (required)',
                    'email' => 'string (required, unique)',
                    'password' => 'string (required, min:8)',
                    'password_confirmation' => 'string (required)',
                    'rol' => 'string (required: admin|nutricionista|paciente|encargado_cocina|repartidor)',
                    'telefono' => 'string (optional)',
                    'fecha_nacimiento' => 'date (optional)',
                    'direccion' => 'string (optional)'
                ]
            ],
            'login' => [
                'url' => 'POST /api/login',
                'body' => [
                    'email' => 'string (required)',
                    'password' => 'string (required)'
                ]
            ],
            'autenticacion' => [
                'header' => 'Authorization: Bearer {token}',
                'obtener_token' => 'Desde /api/login o /api/register'
            ]
        ]
    ]);
});