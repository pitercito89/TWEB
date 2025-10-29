<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Consulta;
use App\Models\Medicion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CalendarioEntrega;
use App\Models\ContratoServicio;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pacientes = User::where('rol', 'paciente')
            ->orderBy('name')
            ->paginate(10);
            
        return view('pacientes.index', compact('pacientes'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $paciente = User::where('id', $id)
            ->where('rol', 'paciente')
            ->firstOrFail();
            
        $consultas = Consulta::where('id_paciente', $id)
            ->with('nutricionista')
            ->orderBy('fecha_consulta', 'desc')
            ->get();
            
        $mediciones = Medicion::where('id_paciente', $id)
            ->orderBy('fecha_medicion', 'desc')
            ->get();

        return view('pacientes.show', compact('paciente', 'consultas', 'mediciones'));
    }

    /**
     * Show the form for creating a new consulta for the patient.
     */
    public function createConsulta($id)
    {
        $paciente = User::where('id', $id)
            ->where('rol', 'paciente')
            ->firstOrFail();
            
        $tiposConsulta = Consulta::getTiposConsulta();
        
        return view('consultas.create', compact('paciente', 'tiposConsulta'));
    }

    public function crearConsulta($pacienteId)
    {
        // Traer al usuario que es paciente
        $paciente = User::where('id', $pacienteId)
                        ->where('rol', 'Paciente') // solo pacientes
                        ->firstOrFail();

        $tiposConsulta = [
            'primera' => 'Primera Consulta',
            'seguimiento' => 'Seguimiento',
            'control' => 'Control de Peso'
        ];

        return view('nutricionista.crear_consulta', compact('paciente', 'tiposConsulta'));
    }
    /**
     * Show the form for creating a new medicion for the patient.
     */
    public function createMedicion($id)
    {
        $paciente = User::where('id', $id)
            ->where('rol', 'paciente')
            ->firstOrFail();
            
        $tiposMedicion = Medicion::getTiposMedicion();
        $consultas = Consulta::where('id_paciente', $id)->get();
        
        return view('mediciones.create', compact('paciente', 'tiposMedicion', 'consultas'));
    }
    public function crearCita()
    {
        $usuario = auth::user();
    
        // Citas del paciente logueado
        $citas = Consulta::where('id_paciente', $usuario->id)
            ->orderBy('fecha_consulta', 'asc')
            ->get();
    
        // Lista de nutricionistas
        $nutricionistas = User::where('rol', 'nutricionista')->get();
    
        // Tipos de consulta
        $tiposConsulta = Consulta::getTiposConsulta();
    
        return view('pacientes.citas.create', compact('nutricionistas', 'tiposConsulta', 'citas'));
    }
        public function guardarCita(Request $request)
    {
        $request->validate([
            'id_nutricionista' => 'required|exists:users,id',
            'tipo_consulta' => 'required|string',
            'fecha_consulta' => 'required|date|after:now',
            'hora_consulta' => 'required',
            'antecedentes_clinicos' => 'nullable|string',
            'habitos_alimenticios' => 'nullable|string',
            'objetivos' => 'nullable|string'
        ]);

        // Separamos fecha y hora desde el input datetime-local
        $fechaHora = $request->fecha_consulta; // ej: "2025-10-29T08:04"
        $fecha = date('Y-m-d', strtotime($fechaHora));
        $hora = date('H:i:s', strtotime($fechaHora));

        Consulta::create([
            'id_paciente' => Auth::id(),
            'id_nutricionista' => $request->id_nutricionista,
            'tipo_consulta' => $request->tipo_consulta,
            'fecha_consulta' => $fecha,
            'hora_consulta' => $hora,
            'antecedentes_clinicos' => $request->antecedentes_clinicos,
            'habitos_alimenticios' => $request->habitos_alimenticios,
            'objetivos' => $request->objetivos
        ]);

        return redirect()->route('paciente.citas')
            ->with('success', 'Cita reservada exitosamente. Te contactaremos para confirmar.');
    }


    public function cancelarCita(Consulta $consulta)
    {
        // Verificar que la cita pertenece al paciente
        if ($consulta->id_paciente !== Auth::id()) {
            return redirect()->route('paciente.citas')
                ->with('error', 'No tienes permisos para cancelar esta cita.');
        }

        // Solo se pueden cancelar citas futuras
        if ($consulta->fecha_consulta < now()) {
            return redirect()->route('paciente.citas')
                ->with('error', 'No se puede cancelar una cita pasada.');
        }

        $consulta->delete();

        return redirect()->route('paciente.citas')
            ->with('success', 'Cita cancelada exitosamente.');
    }
    public function listarEntregas()
    {
        $entregas = CalendarioEntrega::with(['contrato.servicio', 'contrato.plan', 'paquete'])
            ->whereHas('contrato', function($query) {
                $query->where('id_paciente', Auth::id());
            })
            ->orderBy('fecha_entrega', 'desc')
            ->paginate(10);
    
        return view('pacientes.entregas.index', compact('entregas'));
    }
    public function reprogramarEntrega(CalendarioEntrega $calendario)
    {
        // Cargar la relación contrato para verificar pertenencia
        $calendario->load('contrato');
        
        // Verificar que la entrega pertenece al paciente
        if ($calendario->contrato->id_paciente !== Auth::id()) {
            return redirect()->route('paciente.entregas')
                ->with('error', 'No tienes permisos para reprogramar esta entrega.');
        }

        // Solo se pueden reprogramar entregas programadas
        if ($calendario->estado !== 'Programada') {
            return redirect()->route('paciente.entregas')
                ->with('error', 'Solo se pueden reprogramar entregas programadas.');
        }

        return view('pacientes.entregas.reprogramar', compact('calendario'));
    }
    public function actualizarEntrega(Request $request, CalendarioEntrega $calendario)
    {
        // Cargar la relación contrato para verificar pertenencia
        $calendario->load('contrato');
        
        // Verificar que la entrega pertenece al paciente
        if ($calendario->contrato->id_paciente !== Auth::id()) {
            return redirect()->route('paciente.entregas')
                ->with('error', 'No tienes permisos para modificar esta entrega.');
        }

        $request->validate([
            'fecha_entrega' => 'required|date|after:today',
            'direccion_entrega' => 'required|string|max:255',
            'observaciones' => 'nullable|string'
        ]);

        $calendario->update([
            'fecha_entrega' => $request->fecha_entrega,
            'direccion_entrega' => $request->direccion_entrega,
            'estado' => 'Reprogramada',
            'observaciones' => $request->observaciones
        ]);

        return redirect()->route('paciente.entregas')
            ->with('success', 'Entrega reprogramada exitosamente.');
    }
    public function contratos()
    {
        $contratos = ContratoServicio::where('id_paciente', Auth::id())
            ->with(['servicio', 'plan', 'nutricionista'])
            ->orderBy('fecha_inicio', 'desc')
            ->paginate(10);

        return view('pacientes.contratos.index', compact('contratos'));
    }
    public function miPlan()
    {
        $contratoActivo = ContratoServicio::where('id_paciente', Auth::id())
            ->where('estado', 'Activo')
            ->with('plan')
            ->first();

        $planActivo = $contratoActivo->plan ?? null;

        return view('pacientes.mi_plan', compact('planActivo'));
    }

    /**
     * Mostrar mediciones del paciente
     */
    public function misMediciones()
    {
        $user = Auth::user();
        $pacienteId = $user->id;

        // Obtener todas las mediciones del paciente
        $mediciones = Medicion::where('id_paciente', $pacienteId)
            ->orderBy('fecha_medicion', 'desc')
            ->orderBy('fecha_creacion', 'desc') // Usa fecha_creacion en lugar de created_at
            ->get();

        // Calcular estadísticas
        $ultimaMedicion = $mediciones->first();
        $primeraMedicion = $mediciones->last();

        $estadisticas = [
            'pesoActual' => $ultimaMedicion ? $ultimaMedicion->peso : null,
            'imcActual' => $ultimaMedicion ? $ultimaMedicion->imc : null,
            'alturaActual' => $ultimaMedicion ? $ultimaMedicion->altura : null,
            'pesoInicial' => $primeraMedicion ? $primeraMedicion->peso : null,
            'diferenciaPeso' => $ultimaMedicion && $primeraMedicion ? 
                round($primeraMedicion->peso - $ultimaMedicion->peso, 1) : 0,
            'objetivoPeso' => 68.0,
            'totalMediciones' => $mediciones->count()
        ];

        return view('pacientes.mis_mediciones', compact('mediciones', 'estadisticas'));
    }

   
    public function miPerfil()
    {
        $user = Auth::user();
        $pacienteId = $user->id;

        // Estadísticas para el perfil
        $estadisticas = [
            'totalCitas' => Consulta::where('id_paciente', $pacienteId)->count(),
            'totalEntregas' => CalendarioEntrega::whereHas('contrato', function($q) use ($pacienteId) {
                $q->where('id_paciente', $pacienteId);
            })->count(),
            'contratosActivos' => ContratoServicio::where('id_paciente', $pacienteId)
                ->where('estado', 'Activo')
                ->count(),
            'mesesActivo' => $user->created_at->diffInMonths(now()) + 1
        ];

        return view('pacientes.perfil', compact('user', 'estadisticas'));
    }

    /**
     * Actualizar perfil del paciente
     */
    public function actualizarPerfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telefono' => 'nullable|string|max:20',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'direccion' => 'nullable|string|max:255',
        ], [
            'name.max' => 'El nombre no puede tener más de 20 caracteres.',
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.unique' => 'Este email ya está registrado.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        $user->update($request->only(['name', 'email', 'telefono', 'fecha_nacimiento', 'direccion']));

        return redirect()->route('paciente.perfil')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    /**
     * Listar citas del paciente con filtros
     */
    public function listarCitas(Request $request)
    {
        $query = Consulta::where('id_paciente', Auth::id())
            ->with('nutricionista')
            ->orderBy('fecha_consulta', 'desc')
            ->orderBy('hora_consulta', 'desc');

        // Aplicar filtros
        if ($request->has('estado')) {
            if ($request->estado === 'pendientes') {
                $query->where('fecha_consulta', '>=', now()->format('Y-m-d'))
                    ->where(function($q) {
                        $q->where('fecha_consulta', '>', now()->format('Y-m-d'))
                          ->orWhere(function($q2) {
                              $q2->where('fecha_consulta', now()->format('Y-m-d'))
                                 ->where('hora_consulta', '>=', now()->format('H:i:s'));
                          });
                    });
            } elseif ($request->estado === 'pasadas') {
                $query->where(function($q) {
                    $q->where('fecha_consulta', '<', now()->format('Y-m-d'))
                      ->orWhere(function($q2) {
                          $q2->where('fecha_consulta', now()->format('Y-m-d'))
                             ->where('hora_consulta', '<', now()->format('H:i:s'));
                      });
                });
            }
        }

        $citas = $query->paginate(10);

        return view('pacientes.citas.index', compact('citas'));
    }
}