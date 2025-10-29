<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\MedicionController;
use App\Http\Middleware\CheckNutricionista;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckEncargadoCocina;
use App\Http\Middleware\CheckRepartidor;
use App\Http\Middleware\CheckPaciente;
use App\Http\Controllers\PlanAlimentarioController;
use App\Http\Controllers\OrdenProduccionController;
use App\Http\Controllers\RutaEntregaController;
use App\Http\Controllers\NutricionistaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContratoController;

// Ruta raíz - Landing Page para pacientes
Route::get('/', function () {
    return view('welcome');
});

// Página de login
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('login');
})->name('login');

// Página de registro
Route::get('/register', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('register');
});

// Procesar login
Route::post('/login', [AuthController::class, 'login']);

// Procesar registro
Route::post('/register', [AuthController::class, 'register']);

// Dashboard y rutas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();
        
        $data = [
            'user' => $user,
            'totalPacientes' => User::where('rol', 'paciente')->count(),
            'consultasHoy' => 5,
            'ordenesPendientes' => 3,
            'entregasHoy' => 8,
            'planActivo' => 'Plan Básico',
            'ultimoPeso' => '72.5',
        ];
        
        return view('dashboard', $data);
    });
    
    // Rutas de pacientes
    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/pacientes/create', [PacienteController::class, 'create'])->name('pacientes.create');
    Route::post('/pacientes', [PacienteController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes/{id}/edit', [PacienteController::class, 'edit'])->name('pacientes.edit');
    Route::put('/pacientes/{id}', [PacienteController::class, 'update'])->name('pacientes.update');
    Route::get('/pacientes/{id}', [PacienteController::class, 'show'])->name('pacientes.show');

    Route::post('/logout', [AuthController::class, 'logout']);

    // Ruta para mostrar el formulario
    Route::get('/register/workers', function () {
        return view('registerworkers');
    });

    // Ruta para procesar el registro
    Route::post('/register/workers', [AuthController::class, 'register']);
    
    // Rutas de consultas
    Route::resource('consultas', ConsultaController::class);
    
    // Rutas de recetas
    Route::middleware(['auth'])->group(function () {
        // Index y Show disponibles para todos los roles autenticados
        Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');
        Route::get('/recetas/{receta}', [RecetaController::class, 'show'])->name('recetas.show');
        
        // Rutas de creación/edición/eliminación solo para nutricionista y admin
        Route::middleware([CheckNutricionista::class])->group(function () {
            Route::get('/recetas/create', [RecetaController::class, 'create'])->name('recetas.create');
            Route::post('/recetas', [RecetaController::class, 'store'])->name('recetas.store');
            Route::get('/recetas/{receta}/edit', [RecetaController::class, 'edit'])->name('recetas.edit');
            Route::put('/recetas/{receta}', [RecetaController::class, 'update'])->name('recetas.update');
            Route::delete('/recetas/{receta}', [RecetaController::class, 'destroy'])->name('recetas.destroy');
            Route::patch('/recetas/{receta}/toggle-status', [RecetaController::class, 'toggleStatus'])->name('recetas.toggle-status');
        });
    });
    
    // Rutas de mediciones
    Route::get('/pacientes/{id}/mediciones/create', [MedicionController::class, 'create'])->name('mediciones.create');
    Route::post('/mediciones', [MedicionController::class, 'store'])->name('mediciones.store');

    // Rutas de planes alimenticios
    Route::resource('planes', PlanAlimentarioController::class);
    Route::patch('planes/{planAlimentario}/toggle-status', [PlanAlimentarioController::class, 'toggleStatus'])->name('planes.toggle-status');
    
    // Rutas para órdenes de producción (Encargado de Cocina)
    Route::middleware(['auth'])->group(function () {
        Route::resource('ordenes-produccion', OrdenProduccionController::class);
        Route::post('ordenes-produccion/{detalle}/toggle-detalle', [OrdenProduccionController::class, 'toggleDetalle'])->name('ordenes-produccion.toggle-detalle');
        Route::post('ordenes-produccion/{orden}/cambiar-estado', [OrdenProduccionController::class, 'cambiarEstado'])->name('ordenes-produccion.cambiar-estado');
    });
   
    // Rutas para repartidor (solo ver y actualizar entregas)
    Route::middleware(['auth'])->group(function () {
        Route::get('rutas-entrega', [RutaEntregaController::class, 'index'])->name('rutas-entrega.index');
        Route::get('rutas-entrega/{rutas_entrega}', [RutaEntregaController::class, 'show'])->name('rutas-entrega.show');
        Route::post('rutas-entrega/{ruta}/iniciar', [RutaEntregaController::class, 'iniciarRuta'])->name('rutas-entrega.iniciar');
        Route::post('rutas-entrega/{ruta}/completar', [RutaEntregaController::class, 'completarRuta'])->name('rutas-entrega.completar');
        Route::post('rutas-entrega/{detalle}/actualizar-entrega', [RutaEntregaController::class, 'actualizarEntrega'])->name('rutas-entrega.actualizar-entrega');
        Route::get('repartidor/dashboard', [RutaEntregaController::class, 'dashboard'])->name('repartidor.dashboard');
    });
    
    // Rutas para citas de pacientes
    Route::get('paciente/citas', [PacienteController::class, 'listarCitas'])->name('paciente.citas');
    Route::get('paciente/citas/crear', [PacienteController::class, 'crearCita'])->name('paciente.citas.crear');
    Route::post('paciente/citas', [PacienteController::class, 'guardarCita'])->name('paciente.citas.guardar');
    Route::delete('paciente/citas/{consulta}', [PacienteController::class, 'cancelarCita'])->name('paciente.citas.cancelar');
    
    // Rutas para entregas
    Route::get('paciente/entregas', [PacienteController::class, 'listarEntregas'])->name('paciente.entregas');
    Route::get('paciente/entregas/{calendario}/reprogramar', [PacienteController::class, 'reprogramarEntrega'])->name('paciente.entregas.reprogramar');
    Route::post('paciente/entregas/{calendario}', [PacienteController::class, 'actualizarEntrega'])->name('paciente.entregas.actualizar');
    
    // Rutas para contratos
    Route::get('paciente/contratos', [PacienteController::class, 'contratos'])->name('paciente.contratos');
    
    // Rutas para pacientes (dentro del middleware auth)
    Route::middleware([CheckPaciente::class])->group(function () {
        Route::get('paciente/mi-plan', [PacienteController::class, 'miPlan'])->name('paciente.mi_plan');
        Route::get('paciente/mis-mediciones', [PacienteController::class, 'misMediciones'])->name('paciente.mis_mediciones');
        Route::get('paciente/perfil', [PacienteController::class, 'miPerfil'])->name('paciente.perfil');
        Route::post('paciente/perfil', [PacienteController::class, 'actualizarPerfil'])->name('paciente.actualizar_perfil');
    });
    
    // Rutas para nutricionistas (COMPLETAS Y SIN DUPLICADOS)
    Route::middleware([CheckNutricionista::class])->prefix('nutricionista')->group(function () {
        // Gestión de Pacientes
        Route::get('/pacientes', [NutricionistaController::class, 'pacientes'])->name('nutricionista.pacientes');
        Route::get('/pacientes/{paciente}', [NutricionistaController::class, 'verPaciente'])->name('nutricionista.ver_paciente');
        
        // Planes Alimentarios
        Route::get('/pacientes/{paciente}/asignar-plan', [NutricionistaController::class, 'asignarPlan'])->name('nutricionista.asignar_plan');
        Route::post('/pacientes/{paciente}/asignar-plan', [NutricionistaController::class, 'guardarPlanAsignado'])->name('nutricionista.guardar_plan');
        Route::get('/contratos/{contrato}/editar', [NutricionistaController::class, 'editarPlan'])->name('nutricionista.editar_plan');
        Route::put('/contratos/{contrato}', [NutricionistaController::class, 'actualizarPlan'])->name('nutricionista.actualizar_plan');
        
        // Mediciones
        Route::get('/pacientes/{paciente}/mediciones', [NutricionistaController::class, 'verMediciones'])->name('nutricionista.ver_mediciones');
        Route::post('/pacientes/{paciente}/mediciones', [NutricionistaController::class, 'agregarMedicion'])->name('nutricionista.agregar_medicion');
        
        // Citas y Consultas (CORREGIDO - MÉTODOS SEPARADOS)
        Route::get('/pacientes/{paciente}/agendar-cita', [NutricionistaController::class, 'agendarCita'])->name('nutricionista.agendar_cita');
        Route::post('/pacientes/{paciente}/citas', [NutricionistaController::class, 'guardarCita'])->name('nutricionista.guardar_cita');
        
        // Consultas (MÉTODO DIFERENTE)
        Route::get('/pacientes/{paciente}/consultas/crear', [NutricionistaController::class, 'crearConsulta'])->name('nutricionista.crear_consulta');
        Route::post('/pacientes/{paciente}/consultas', [NutricionistaController::class, 'guardarConsulta'])->name('nutricionista.guardar_consulta');
        
        // Calendario y Consultas
        Route::get('/calendario', [NutricionistaController::class, 'calendarioCitas'])->name('nutricionista.calendario_citas');
        Route::get('/consultas', [NutricionistaController::class, 'historialConsultas'])->name('nutricionista.historial_consultas');
        Route::get('/consultas/{consulta}', [NutricionistaController::class, 'verConsulta'])->name('nutricionista.ver_consulta');
        Route::put('/consultas/{consulta}', [NutricionistaController::class, 'actualizarConsulta'])->name('nutricionista.actualizar_consulta');
    });
    // Rutas para administrador - Gestión de trabajadores
    Route::middleware([CheckAdmin::class])->prefix('admin')->group(function () {
        Route::get('/trabajadores', [AdminController::class, 'gestionarTrabajadores'])->name('admin.trabajadores');
        Route::get('/trabajadores/buscar', [AdminController::class, 'buscarTrabajadores'])->name('admin.trabajadores.buscar');
        Route::get('/trabajadores/crear', [AdminController::class, 'crearTrabajador'])->name('admin.trabajadores.crear');
        Route::post('/trabajadores', [AdminController::class, 'guardarTrabajador'])->name('admin.trabajadores.guardar');
        Route::get('/trabajadores/{id}/editar', [AdminController::class, 'editarTrabajador'])->name('admin.trabajadores.editar');
        Route::put('/trabajadores/{id}', [AdminController::class, 'actualizarTrabajador'])->name('admin.trabajadores.actualizar');
        Route::post('/trabajadores/{id}/estado', [AdminController::class, 'cambiarEstadoTrabajador'])->name('admin.trabajadores.estado');
        Route::delete('/trabajadores/{id}', [AdminController::class, 'eliminarTrabajador'])->name('admin.trabajadores.eliminar');
        Route::get('/trabajadores/{id}', [AdminController::class, 'verTrabajador'])->name('admin.trabajadores.ver');
    });
    // Rutas para contratos y pagos
    Route::middleware(['auth'])->group(function () {
        // Nutricionista - Crear contratos
        Route::middleware([CheckNutricionista::class])->group(function () {
            Route::get('/nutricionista/pacientes/{paciente}/crear-contrato', [ContratoController::class, 'create'])->name('nutricionista.crear_contrato');
            Route::post('/nutricionista/pacientes/{paciente}/contratos', [ContratoController::class, 'store'])->name('nutricionista.guardar_contrato');
        });

        // Paciente - Ver y pagar contratos
        Route::middleware([CheckPaciente::class])->group(function () {
            Route::get('/paciente/contratos', [PacienteController::class, 'contratos'])->name('paciente.contratos');
            Route::get('/paciente/contratos/{id}', [ContratoController::class, 'show'])->name('paciente.ver_contrato');
            Route::post('/paciente/contratos/{id}/pagar', [ContratoController::class, 'procesarPago'])->name('paciente.procesar_pago');
        });
    });
    Route::get('/admin/planes/crear', [PlanAlimentarioController::class, 'create'])->name('admin.planes.create');
    // Rutas para planes del admin
    Route::get('/admin/planes', [PlanAlimentarioController::class, 'indexAdmin'])->name('admin.planes');
    Route::get('/admin/planes/crear', [PlanAlimentarioController::class, 'create'])->name('admin.planes.create');
    Route::post('/admin/planes', [PlanAlimentarioController::class, 'store'])->name('admin.planes.store');
    Route::get('/admin/planes/{plan}/editar', [PlanAlimentarioController::class, 'edit'])->name('admin.planes.edit');
    Route::put('/admin/planes/{plan}', [PlanAlimentarioController::class, 'update'])->name('admin.planes.update');
    Route::delete('/admin/planes/{plan}', [PlanAlimentarioController::class, 'destroy'])->name('admin.planes.destroy');
    Route::patch('/admin/planes/{plan}/toggle-status', [PlanAlimentarioController::class, 'toggleStatus'])->name('admin.planes.toggle-status');
});