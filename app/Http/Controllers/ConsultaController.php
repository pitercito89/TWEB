<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\User;
use App\Models\Medicion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ConsultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth::user();
        
        if ($user->isNutricionista()) {
            $consultas = Consulta::where('id_nutricionista', $user->id)
                ->with(['paciente', 'nutricionista', 'mediciones'])
                ->orderBy('fecha_consulta', 'desc')
                ->paginate(10);
        } else {
            $consultas = Consulta::with(['paciente', 'nutricionista', 'mediciones'])
                ->orderBy('fecha_consulta', 'desc')
                ->paginate(10);
        }

        return view('consultas.index', compact('consultas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pacientes = User::where('rol', 'paciente')->orderBy('name')->get();
        $tiposConsulta = Consulta::getTiposConsulta();
        $tiposMedicion = Medicion::getTiposMedicion();
        
        return view('consultas.create', compact('pacientes', 'tiposConsulta', 'tiposMedicion'));
    }

    public function edit(Consulta $consulta)
    {
        $pacientes = User::where('rol', 'paciente')->orderBy('name')->get();
        $tiposConsulta = Consulta::getTiposConsulta();
        $tiposMedicion = Medicion::getTiposMedicion();
        
        return view('consultas.create', compact('consulta', 'pacientes', 'tiposConsulta', 'tiposMedicion'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required|exists:users,id',
            'tipo_consulta' => 'required|string|max:20',
            'fecha_consulta' => 'required|date',
            'hora_consulta' => 'required|date_format:H:i',
            'diagnostico' => 'nullable|string',
            'recomendaciones' => 'nullable|string',
            'antecedentes_clinicos' => 'nullable|string',
            'habitos_alimenticios' => 'nullable|string',
            'objetivos' => 'nullable|string',
        ]);

        // Crear la consulta
        $consulta = Consulta::create([
            'id_paciente' => $request->id_paciente,
            'id_nutricionista' => Auth::user()->id,
            'tipo_consulta' => $request->tipo_consulta,
            'fecha_consulta' => $request->fecha_consulta,
            'hora_consulta' => $request->hora_consulta, 
            'diagnostico' => $request->diagnostico,
            'recomendaciones' => $request->recomendaciones,
            'antecedentes_clinicos' => $request->antecedentes_clinicos,
            'habitos_alimenticios' => $request->habitos_alimenticios,
            'objetivos' => $request->objetivos,
        ]);

        // Procesar mediciones si existen
        if ($request->has('mediciones')) {
            foreach ($request->mediciones as $medicionData) {
                $imc = $medicionData['peso'] / ($medicionData['altura'] * $medicionData['altura']);
                
                Medicion::create([
                    'id_paciente' => $consulta->id_paciente,
                    'id_consulta' => $consulta->id_consulta,
                    'fecha_medicion' => $medicionData['fecha_medicion'],
                    'peso' => $medicionData['peso'],
                    'altura' => $medicionData['altura'],
                    'imc' => round($imc, 2),
                    'masa_muscular' => $medicionData['masa_muscular'] ?? null,
                    'masa_grasa' => $medicionData['masa_grasa'] ?? null,
                    'circunferencia_cintura' => $medicionData['circunferencia_cintura'] ?? null,
                    'tipo_medicion' => $medicionData['tipo_medicion'],
                    'observaciones' => $medicionData['observaciones'] ?? null,
                ]);
            }
        }

        return redirect()->route('consultas.show', $consulta->id_consulta)
            ->with('success', 'Consulta y mediciones creadas exitosamente.');
    }

    public function update(Request $request, Consulta $consulta)
    {
        $request->validate([
            'tipo_consulta' => 'required|string|max:20',
            'fecha_consulta' => 'required|date',
            'diagnostico' => 'nullable|string',
            'recomendaciones' => 'nullable|string',
            'antecedentes_clinicos' => 'nullable|string',
            'habitos_alimenticios' => 'nullable|string',
            'objetivos' => 'nullable|string',
        ]);

        // Actualizar la consulta
        $consulta->update($request->all());

        // Procesar mediciones si existen
        if ($request->has('mediciones')) {
            foreach ($request->mediciones as $medicionData) {
                if (isset($medicionData['id_medicion'])) {
                    // Actualizar medición existente
                    $medicion = Medicion::find($medicionData['id_medicion']);
                    if ($medicion) {
                        $imc = $medicionData['peso'] / ($medicionData['altura'] * $medicionData['altura']);
                        $medicion->update([
                            'fecha_medicion' => $medicionData['fecha_medicion'],
                            'peso' => $medicionData['peso'],
                            'altura' => $medicionData['altura'],
                            'imc' => round($imc, 2),
                            'masa_muscular' => $medicionData['masa_muscular'],
                            'masa_grasa' => $medicionData['masa_grasa'],
                            'circunferencia_cintura' => $medicionData['circunferencia_cintura'],
                            'tipo_medicion' => $medicionData['tipo_medicion'],
                            'observaciones' => $medicionData['observaciones'],
                        ]);
                    }
                } else {
                    // Crear nueva medición
                    $imc = $medicionData['peso'] / ($medicionData['altura'] * $medicionData['altura']);
                    Medicion::create([
                        'id_paciente' => $consulta->id_paciente,
                        'id_consulta' => $consulta->id_consulta,
                        'fecha_medicion' => $medicionData['fecha_medicion'],
                        'peso' => $medicionData['peso'],
                        'altura' => $medicionData['altura'],
                        'imc' => round($imc, 2),
                        'masa_muscular' => $medicionData['masa_muscular'],
                        'masa_grasa' => $medicionData['masa_grasa'],
                        'circunferencia_cintura' => $medicionData['circunferencia_cintura'],
                        'tipo_medicion' => $medicionData['tipo_medicion'],
                        'observaciones' => $medicionData['observaciones'],
                    ]);
                }
            }
        }

        return redirect()->route('consultas.show', $consulta->id_consulta)
            ->with('success', 'Consulta y mediciones actualizadas exitosamente.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Consulta $consulta)
    {
        $consulta->load(['paciente', 'nutricionista', 'mediciones']);
        return view('consultas.show', compact('consulta'));
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consulta $consulta)
    {
        $consulta->delete();

        return redirect()->route('consultas.index')
            ->with('success', 'Consulta eliminada exitosamente.');
    }
}