<?php

namespace App\Http\Controllers;

use App\Models\Medicion;
use App\Models\User;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicionController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $paciente = User::where('id', $id)->where('rol', 'paciente')->firstOrFail();
        $tiposMedicion = Medicion::getTiposMedicion();
        $consultas = Consulta::where('id_paciente', $id)->get();
        
        // Si viene de una consulta específica
        $consultaId = request('consulta_id');
        
        return view('mediciones.create', compact('paciente', 'tiposMedicion', 'consultas', 'consultaId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required|exists:users,id',
            'id_consulta' => 'nullable|exists:consulta,id_consulta',
            'fecha_medicion' => 'required|date',
            'peso' => 'required|numeric|min:1|max:500',
            'altura' => 'required|numeric|min:0.5|max:3',
            'masa_muscular' => 'nullable|numeric|min:0',
            'masa_grasa' => 'nullable|numeric|min:0|max:100',
            'circunferencia_cintura' => 'nullable|numeric|min:0',
            'tipo_medicion' => 'required|string|max:20',
            'observaciones' => 'nullable|string',
        ]);

        // Calcular IMC automáticamente
        $imc = $request->peso / ($request->altura * $request->altura);

        Medicion::create([
            'id_paciente' => $request->id_paciente,
            'id_consulta' => $request->id_consulta,
            'fecha_medicion' => $request->fecha_medicion,
            'peso' => $request->peso,
            'altura' => $request->altura,
            'imc' => round($imc, 2),
            'masa_muscular' => $request->masa_muscular,
            'masa_grasa' => $request->masa_grasa,
            'circunferencia_cintura' => $request->circunferencia_cintura,
            'tipo_medicion' => $request->tipo_medicion,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('pacientes.show', $request->id_paciente)
            ->with('success', 'Medición registrada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicion $medicion)
    {
        $medicion->load(['paciente', 'consulta']);
        return view('mediciones.show', compact('medicion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicion $medicion)
    {
        $tiposMedicion = Medicion::getTiposMedicion();
        $consultas = Consulta::where('id_paciente', $medicion->id_paciente)->get();
        
        return view('mediciones.edit', compact('medicion', 'tiposMedicion', 'consultas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicion $medicion)
    {
        $request->validate([
            'id_consulta' => 'nullable|exists:consulta,id_consulta',
            'fecha_medicion' => 'required|date',
            'peso' => 'required|numeric|min:1|max:500',
            'altura' => 'required|numeric|min:0.5|max:3',
            'masa_muscular' => 'nullable|numeric|min:0',
            'masa_grasa' => 'nullable|numeric|min:0|max:100',
            'circunferencia_cintura' => 'nullable|numeric|min:0',
            'tipo_medicion' => 'required|string|max:20',
            'observaciones' => 'nullable|string',
        ]);

        // Calcular IMC automáticamente
        $imc = $request->peso / ($request->altura * $request->altura);

        $medicion->update([
            'id_consulta' => $request->id_consulta,
            'fecha_medicion' => $request->fecha_medicion,
            'peso' => $request->peso,
            'altura' => $request->altura,
            'imc' => round($imc, 2),
            'masa_muscular' => $request->masa_muscular,
            'masa_grasa' => $request->masa_grasa,
            'circunferencia_cintura' => $request->circunferencia_cintura,
            'tipo_medicion' => $request->tipo_medicion,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('pacientes.show', $medicion->id_paciente)
            ->with('success', 'Medición actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicion $medicion)
    {
        $pacienteId = $medicion->id_paciente;
        $medicion->delete();

        return redirect()->route('pacientes.show', $pacienteId)
            ->with('success', 'Medición eliminada exitosamente.');
    }
}