<?php

namespace App\Http\Controllers;

use App\Models\PlanAlimentario;
use App\Models\ContratoServicio;
use App\Models\Consulta;
use App\Models\User;
use App\Models\CalendarioEntrega;
use App\Models\Medicion;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // ← Agregar este use
use App\Models\Paciente;
use App\Models\Cita;

class NutricionistaController extends Controller
{

    /**
     * Mostrar lista de pacientes del nutricionista
     */
    public function pacientes()
    {
        $nutricionistaId = Auth::id();

        $pacientesIds = $this->getPacientesIds($nutricionistaId);

        $pacientes = User::whereIn('id', $pacientesIds)
            ->where('rol', 'paciente')
            ->with(['contratosActivos' => function($query) use ($nutricionistaId) {
                $query->where('id_nutricionista', $nutricionistaId)
                      ->where('estado', 'Activo');
            }])
            ->with(['proximasCitas' => function($query) use ($nutricionistaId) {
                $query->where('id_nutricionista', $nutricionistaId)
                      ->where('fecha_consulta', '>=', now()->format('Y-m-d'))
                      ->orderBy('fecha_consulta')
                      ->orderBy('hora_consulta');
            }])
            ->with(['mediciones' => function($query) {
                $query->orderBy('fecha_medicion', 'desc')->take(1);
            }])
            ->orderBy('name')
            ->paginate(10);

        $estadisticas = [
            'totalPacientes' => $pacientesIds->count(),
            //'pacientesActivos' => $this->getPacientesActivos($nutricionistaId),
            'citasHoy' => $this->getCitasHoy($nutricionistaId),
            'porEvaluar' => $this->getPacientesPorEvaluar($nutricionistaId)
        ];

        return view('nutricionista.pacientes', compact('pacientes', 'estadisticas'));
    }

    /**
     * Mostrar perfil detallado de un paciente
     */
    public function verPaciente($pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);
        
        $paciente = User::findOrFail($pacienteId);
        
        $contratos = ContratoServicio::where('id_paciente', $pacienteId)
            ->where('id_nutricionista', Auth::id())
            ->with(['servicio', 'plan'])
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        $citas = Consulta::where('id_paciente', $pacienteId)
            ->where('id_nutricionista', Auth::id())
            ->orderBy('fecha_consulta', 'desc')
            ->orderBy('hora_consulta', 'desc')
            ->paginate(10);

        $mediciones = Medicion::where('id_paciente', $pacienteId)
            ->orderBy('fecha_medicion', 'desc')
            ->get();

        $entregas = CalendarioEntrega::whereHas('contrato', function($query) use ($pacienteId) {
            $query->where('id_paciente', $pacienteId)
                  ->where('id_nutricionista', Auth::id());
        })
        ->with(['contrato.plan', 'paquete'])
        ->orderBy('fecha_entrega', 'desc')
        ->paginate(10);

        return view('nutricionista.ver_paciente', compact(
            'paciente', 'contratos', 'citas', 'mediciones', 'entregas'
        ));
    }

    /**
     * Mostrar formulario para asignar plan a paciente
     */
    public function asignarPlan($pacienteId)
    {
        $paciente = User::findOrFail($pacienteId);
        $this->verificarPacienteNutricionista($pacienteId);

        $planesBase = PlanAlimentario::activos()->get();
        $servicios = Servicio::where('activo', true)->get();
        $diasSemana = PlanAlimentario::getDiasSemana();
        
        return view('nutricionista.asignar_plan', compact('paciente', 'planesBase', 'servicios', 'diasSemana'));
    }

    /**
     * Guardar plan asignado al paciente
     */
    public function guardarPlanAsignado(Request $request, $pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);

        $request->validate([
            'id_plan' => 'required|exists:planalimentario,id_plan',
            'id_servicio' => 'required|exists:servicio,id_servicio',
            'fecha_inicio' => 'required|date|after:today',
            'duracion_semanas' => 'required|integer|min:1|max:12',
            'dias_entrega' => 'required|array|min:1',
            'dias_entrega.*' => 'integer|between:1,7',
            'observaciones' => 'nullable|string'
        ]);

        try {
            $fechaInicio = \Carbon\Carbon::parse($request->fecha_inicio);
            $fechaFin = $fechaInicio->copy()->addWeeks($request->duracion_semanas);

            $plan = PlanAlimentario::findOrFail($request->id_plan);
            $servicio = Servicio::findOrFail($request->id_servicio);

            // Crear contrato de servicio
            $contrato = ContratoServicio::create([
                'id_paciente' => $pacienteId,
                'id_nutricionista' => Auth::id(),
                'id_servicio' => $request->id_servicio,
                'id_plan' => $request->id_plan,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'estado' => 'Activo'
            ]);

            // Crear calendario de entregas
            $this->crearCalendarioEntregas($contrato, $fechaInicio, $fechaFin, $request->dias_entrega);

            return redirect()->route('nutricionista.pacientes')
                ->with('success', 'Plan asignado exitosamente. Se programaron ' . 
                $this->calcularTotalEntregas($fechaInicio, $fechaFin, $request->dias_entrega) . ' entregas.');

        } catch (\Exception $e) {
            Log::error('Error al asignar plan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al asignar el plan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Mostrar formulario para editar plan existente
     */
    public function editarPlan($contratoId)
    {
        $contrato = ContratoServicio::with(['paciente', 'plan', 'servicio'])
            ->where('id_nutricionista', Auth::id())
            ->findOrFail($contratoId);

        $planesBase = PlanAlimentario::activos()->get();
        $servicios = Servicio::where('activo', true)->get();
        $diasSemana = PlanAlimentario::getDiasSemana();

        // Obtener días actuales de entrega
        $diasActuales = CalendarioEntrega::where('id_contrato', $contratoId)
            ->get()
            ->map(function($entrega) {
                return \Carbon\Carbon::parse($entrega->fecha_entrega)->dayOfWeekIso;
            })
            ->unique()
            ->values()
            ->toArray();

        return view('nutricionista.editar_plan', compact('contrato', 'planesBase', 'servicios', 'diasSemana', 'diasActuales'));
    }

    /**
     * Actualizar plan existente
     */
    public function actualizarPlan(Request $request, $contratoId)
    {
        $contrato = ContratoServicio::where('id_nutricionista', Auth::id())
            ->findOrFail($contratoId);

        $request->validate([
            'id_plan' => 'required|exists:planalimentario,id_plan',
            'id_servicio' => 'required|exists:servicio,id_servicio',
            'estado' => 'required|in:Activo,Inactivo,Suspendido,Completado',
            'dias_entrega' => 'required|array|min:1',
            'dias_entrega.*' => 'integer|between:1,7',
            'observaciones' => 'nullable|string'
        ]);

        try {
            $contrato->update([
                'id_plan' => $request->id_plan,
                'id_servicio' => $request->id_servicio,
                'estado' => $request->estado
            ]);

            // Recrear calendario si los días cambiaron
            if ($request->has('dias_entrega')) {
                $this->crearCalendarioEntregas(
                    $contrato, 
                    \Carbon\Carbon::parse($contrato->fecha_inicio),
                    \Carbon\Carbon::parse($contrato->fecha_fin),
                    $request->dias_entrega
                );
            }

            return redirect()->route('nutricionista.pacientes')
                ->with('success', 'Plan actualizado exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al actualizar plan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al actualizar el plan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Ver mediciones de un paciente
     */
    public function verMediciones($pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);
        
        $paciente = User::findOrFail($pacienteId);
        $mediciones = Medicion::where('id_paciente', $pacienteId)
            ->with('consulta')
            ->orderBy('fecha_medicion', 'desc')
            ->paginate(10);

        $estadisticas = $this->calcularEstadisticasMediciones($mediciones);

        return view('nutricionista.mediciones', compact('paciente', 'mediciones', 'estadisticas'));
    }

    /**
     * Agregar nueva medición para paciente
     */
    public function agregarMedicion(Request $request, $pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);

        $request->validate([
            'fecha_medicion' => 'required|date',
            'peso' => 'required|numeric|min:1|max:500',
            'altura' => 'required|numeric|min:0.5|max:2.5',
            'circunferencia_cintura' => 'nullable|numeric|min:1',
            'masa_grasa' => 'nullable|numeric|min:1|max:100',
            'masa_muscular' => 'nullable|numeric|min:1',
            'observaciones' => 'nullable|string',
            'tipo_medicion' => 'required|in:inicial,seguimiento,control,final'
        ]);

        try {
            // Calcular IMC automáticamente
            $imc = round($request->peso / ($request->altura * $request->altura), 2);

            Medicion::create([
                'id_paciente' => $pacienteId,
                'fecha_medicion' => $request->fecha_medicion,
                'peso' => $request->peso,
                'altura' => $request->altura,
                'imc' => $imc,
                'circunferencia_cintura' => $request->circunferencia_cintura,
                'masa_grasa' => $request->masa_grasa,
                'masa_muscular' => $request->masa_muscular,
                'observaciones' => $request->observaciones,
                'tipo_medicion' => $request->tipo_medicion
            ]);

            return redirect()->route('nutricionista.ver_mediciones', $pacienteId)
                ->with('success', 'Medición registrada exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al agregar medición: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al registrar la medición: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Agendar cita con paciente
     */
    public function agendarCita($pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);
        
        $paciente = User::findOrFail($pacienteId);
        $tiposConsulta = Consulta::getTiposConsulta();
        
        return view('nutricionista.agendar_cita', compact('paciente', 'tiposConsulta'));
    }
    

    /**
     * Guardar cita programada
     */
    public function guardarCita(Request $request, $pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);

        $request->validate([
            'tipo_consulta' => 'required|string',
            'fecha_consulta' => 'required|date|after:now',
            'hora_consulta' => 'required|date_format:H:i',
            'antecedentes_clinicos' => 'nullable|string',
            'habitos_alimenticios' => 'nullable|string',
            'objetivos' => 'nullable|string'
        ]);

        try {
            // Verificar que no haya otra cita a la misma hora
            $citaExistente = Consulta::where('id_nutricionista', Auth::id())
                ->where('fecha_consulta', $request->fecha_consulta)
                ->where('hora_consulta', $request->hora_consulta)
                ->exists();

            if ($citaExistente) {
                return redirect()->back()
                    ->with('error', 'Ya tienes una cita programada para esa fecha y hora.')
                    ->withInput();
            }

            Consulta::create([
                'id_paciente' => $pacienteId,
                'id_nutricionista' => Auth::id(),
                'tipo_consulta' => $request->tipo_consulta,
                'fecha_consulta' => $request->fecha_consulta,
                'hora_consulta' => $request->hora_consulta,
                'antecedentes_clinicos' => $request->antecedentes_clinicos,
                'habitos_alimenticios' => $request->habitos_alimenticios,
                'objetivos' => $request->objetivos
            ]);

            return redirect()->route('nutricionista.pacientes')
                ->with('success', 'Cita agendada exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al agendar cita: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al agendar la cita: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Ver calendario de citas del nutricionista
     */
    public function calendarioCitas()
    {
        $nutricionistaId = Auth::id();
        
        $citas = Consulta::where('id_nutricionista', $nutricionistaId)
            ->where('fecha_consulta', '>=', now()->format('Y-m-d'))
            ->with('paciente')
            ->orderBy('fecha_consulta')
            ->orderBy('hora_consulta')
            ->get();

        $citasParaCalendario = $citas->map(function($cita) {
            return [
                'title' => $cita->paciente->name . ' - ' . $cita->tipo_consulta,
                'start' => $cita->fecha_consulta . 'T' . $cita->hora_consulta,
                'end' => $cita->fecha_consulta . 'T' . 
                    \Carbon\Carbon::parse($cita->hora_consulta)->addHour()->format('H:i:s'),
                'color' => $this->getColorPorTipoConsulta($cita->tipo_consulta),
                'extendedProps' => [
                    'paciente' => $cita->paciente->name,
                    'tipo' => $cita->tipo_consulta,
                    'id' => $cita->id_consulta
                ]
            ];
        });

        return view('nutricionista.calendario_citas', compact('citasParaCalendario'));
    }

    /**
     * Ver historial de consultas
     */
    public function historialConsultas(Request $request)
    {
        $nutricionistaId = Auth::id();
        
        $query = Consulta::where('id_nutricionista', $nutricionistaId)
            ->with('paciente')
            ->orderBy('fecha_consulta', 'desc')
            ->orderBy('hora_consulta', 'desc');

        // Filtros
        if ($request->filled('paciente')) {
            $query->where('id_paciente', $request->paciente);
        }

        if ($request->filled('tipo_consulta')) {
            $query->where('tipo_consulta', $request->tipo_consulta);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha_consulta', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_consulta', '<=', $request->fecha_hasta);
        }

        $consultas = $query->paginate(15);
        $pacientes = User::whereIn('id', $this->getPacientesIds($nutricionistaId))->get();
        $tiposConsulta = Consulta::getTiposConsulta();

        return view('nutricionista.historial_consultas', compact('consultas', 'pacientes', 'tiposConsulta'));
    }

    /**
     * Ver detalle de una consulta específica
     */
    public function verConsulta($consultaId)
    {
        $consulta = Consulta::with(['paciente', 'mediciones'])
            ->where('id_nutricionista', Auth::id())
            ->findOrFail($consultaId);

        return view('nutricionista.ver_consulta', compact('consulta'));
    }

    /**
     * Actualizar diagnóstico y recomendaciones de consulta
     */
    public function actualizarConsulta(Request $request, $consultaId)
    {
        $consulta = Consulta::where('id_nutricionista', Auth::id())
            ->findOrFail($consultaId);

        $request->validate([
            'diagnostico' => 'nullable|string',
            'recomendaciones' => 'nullable|string'
        ]);

        try {
            $consulta->update([
                'diagnostico' => $request->diagnostico,
                'recomendaciones' => $request->recomendaciones
            ]);

            return redirect()->route('nutricionista.ver_consulta', $consultaId)
                ->with('success', 'Consulta actualizada exitosamente.');

        } catch (\Exception $e) {
            Log::error('Error al actualizar consulta: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al actualizar la consulta: ' . $e->getMessage());
        }
    }

    // ==================== MÉTODOS PRIVADOS DE APOYO ====================

    /**
     * Obtener IDs de pacientes del nutricionista
     */
    private function getPacientesIds($nutricionistaId)
    {
        return ContratoServicio::where('id_nutricionista', $nutricionistaId)
            ->pluck('id_paciente')
            ->merge(
                Consulta::where('id_nutricionista', $nutricionistaId)
                    ->pluck('id_paciente')
            )
            ->unique();
    }

    /**
     * Obtener total de pacientes
     */
    private function getTotalPacientes($nutricionistaId)
    {
        return $this->getPacientesIds($nutricionistaId)->count();
    }

    /**
     * Obtener pacientes activos
     */
    private function getPacientesActivos($nutricionistaId)
    {
        return ContratoServicio::where('id_nutricionista', $nutricionistaId)
            ->where('estado', 'Activo')
            ->distinct('id_paciente')
            ->count('id_paciente');
    }

    /**
     * Obtener citas de hoy
     */
    private function getCitasHoy($nutricionistaId)
    {
        return Consulta::where('id_nutricionista', $nutricionistaId)
            ->where('fecha_consulta', now()->format('Y-m-d'))
            ->count();
    }

    /**
     * Obtener citas de esta semana
     */
    private function getCitasEstaSemana($nutricionistaId)
    {
        return Consulta::where('id_nutricionista', $nutricionistaId)
            ->whereBetween('fecha_consulta', [
                now()->startOfWeek()->format('Y-m-d'),
                now()->endOfWeek()->format('Y-m-d')
            ])
            ->count();
    }

    /**
     * Obtener planes activos
     */
    private function getPlanesActivos($nutricionistaId)
    {
        return ContratoServicio::where('id_nutricionista', $nutricionistaId)
            ->where('estado', 'Activo')
            ->count();
    }

    /**
     * Obtener ingresos del mes
     */
    private function getIngresosEsteMes($nutricionistaId)
    {
        return ContratoServicio::where('id_nutricionista', $nutricionistaId)
            ->whereYear('fecha_inicio', now()->year)
            ->whereMonth('fecha_inicio', now()->month)
            ->with('servicio')
            ->get()
            ->sum(function($contrato) {
                return $contrato->servicio->costo ?? 0;
            });
    }

    /**
     * Obtener pacientes que necesitan evaluación
     */
    private function getPacientesPorEvaluar($nutricionistaId)
    {
        $pacientesIds = $this->getPacientesIds($nutricionistaId);
        
        return User::whereIn('id', $pacientesIds)
            ->whereDoesntHave('mediciones', function($query) {
                $query->where('fecha_medicion', '>=', now()->subDays(30));
            })
            ->count();
    }

    /**
     * Crear calendario de entregas para el contrato
     */
    private function crearCalendarioEntregas($contrato, $fechaInicio, $fechaFin, $diasEntrega)
    {
        // Eliminar entregas existentes para este contrato
        CalendarioEntrega::where('id_contrato', $contrato->id_contrato)->delete();

        $fechaActual = $fechaInicio->copy();
        $numeroEntrega = 1;

        while ($fechaActual <= $fechaFin) {
            $diaSemana = $fechaActual->dayOfWeekIso;
            
            if (in_array($diaSemana, $diasEntrega)) {
                CalendarioEntrega::create([
                    'id_contrato' => $contrato->id_contrato,
                    'fecha_entrega' => $fechaActual->format('Y-m-d'),
                    'direccion_entrega' => $contrato->paciente->direccion ?? 'Dirección por definir',
                    'estado' => 'Programada',
                    'recibido' => false
                ]);
                
                $numeroEntrega++;
            }

            $fechaActual->addDay();
        }
    }

    /**
     * Calcular total de entregas
     */
    private function calcularTotalEntregas($fechaInicio, $fechaFin, $diasEntrega)
    {
        $total = 0;
        $fechaActual = $fechaInicio->copy();

        while ($fechaActual <= $fechaFin) {
            if (in_array($fechaActual->dayOfWeekIso, $diasEntrega)) {
                $total++;
            }
            $fechaActual->addDay();
        }

        return $total;
    }

    /**
     * Calcular estadísticas de mediciones
     */
    private function calcularEstadisticasMediciones($mediciones)
    {
        if ($mediciones->isEmpty()) {
            return [
                'pesoInicial' => 0,
                'pesoActual' => 0,
                'diferenciaPeso' => 0,
                'imcPromedio' => 0,
                'totalMediciones' => 0
            ];
        }

        $pesoInicial = $mediciones->last()->peso;
        $pesoActual = $mediciones->first()->peso;
        $imcPromedio = $mediciones->avg('imc');

        return [
            'pesoInicial' => $pesoInicial,
            'pesoActual' => $pesoActual,
            'diferenciaPeso' => round($pesoInicial - $pesoActual, 1),
            'imcPromedio' => round($imcPromedio, 1),
            'totalMediciones' => $mediciones->count()
        ];
    }

    /**
     * Obtener color para tipo de consulta en calendario
     */
    private function getColorPorTipoConsulta($tipoConsulta)
    {
        $colores = [
            'primera_vez' => '#e53e3e',
            'seguimiento' => '#3182ce',
            'control' => '#38a169',
            'emergencia' => '#d69e2e'
        ];

        return $colores[$tipoConsulta] ?? '#718096';
    }

    /**
     * Verificar que el paciente pertenece al nutricionista
     */
    private function verificarPacienteNutricionista($pacienteId)
    {
        $nutricionistaId = Auth::id();
        
        $tieneRelacion = ContratoServicio::where('id_nutricionista', $nutricionistaId)
            ->where('id_paciente', $pacienteId)
            ->exists();

        $tieneConsulta = Consulta::where('id_nutricionista', $nutricionistaId)
            ->where('id_paciente', $pacienteId)
            ->exists();

        if (!$tieneRelacion && !$tieneConsulta) {
            abort(403, 'No tienes permisos para acceder a este paciente.');
        }
    }
    /**
 * Mostrar formulario para registrar consulta y mediciones
 */
    /**
 * Mostrar formulario para registrar consulta y mediciones (CORREGIDO)
 */
    /**
 * Mostrar formulario para crear consulta (DIFERENTE de agendar cita)
 */
    /**
 * Mostrar formulario para crear consulta con mediciones
 */
    public function crearConsulta($pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);
        
        $paciente = User::findOrFail($pacienteId);
        
        // Obtener consultas del paciente con este nutricionista
        $consultas = Consulta::where('id_paciente', $pacienteId)
            ->where('id_nutricionista', Auth::id())
            ->with('nutricionista')
            ->orderBy('fecha_consulta', 'desc')
            ->orderBy('hora_consulta', 'desc')
            ->get();

        // Obtener mediciones del paciente
        $mediciones = Medicion::where('id_paciente', $pacienteId)
            ->orderBy('fecha_medicion', 'desc')
            ->paginate(10);

        $tiposConsulta = Consulta::getTiposConsulta();
        
        return view('nutricionista.crear_consulta', compact(
            'paciente', 'consultas', 'mediciones', 'tiposConsulta'
        ));
    }

    /**
     * Guardar consulta (VERSIÓN CORREGIDA)
     */
    public function guardarConsulta(Request $request, $pacienteId)
    {
        $this->verificarPacienteNutricionista($pacienteId);

        $request->validate([
            'tipo_consulta' => 'required|string',
            'fecha_consulta' => 'required|date',
            'hora_consulta' => 'required|date_format:H:i',
            'antecedentes_clinicos' => 'nullable|string',
            'habitos_alimenticios' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'nutricionista_id' => 'required|exists:users,id'
        ]);

        try {
            Consulta::create([
                'id_paciente' => $pacienteId,
                'id_nutricionista' => $request->nutricionista_id,
                'tipo_consulta' => $request->tipo_consulta,
                'fecha_consulta' => $request->fecha_consulta,
                'hora_consulta' => $request->hora_consulta,
                'antecedentes_clinicos' => $request->antecedentes_clinicos,
                'habitos_alimenticios' => $request->habitos_alimenticios,
                'objetivos' => $request->objetivos
            ]);

            return redirect()->route('nutricionista.ver_paciente', $pacienteId)
                ->with('success', 'Consulta registrada exitosamente.');

        } catch (\Exception $e) {
            // error_log('Error al guardar consulta: ' . $e->getMessage()); // Alternativa sin Log facade
            return redirect()->back()
                ->with('error', 'Error al registrar la consulta: ' . $e->getMessage())
                ->withInput();
        }
    }

}