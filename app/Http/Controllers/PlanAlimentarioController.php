<?php

namespace App\Http\Controllers;

use App\Models\PlanAlimentario;
use App\Models\Receta;
use App\Models\PlanReceta;
use Illuminate\Http\Request;

class PlanAlimentarioController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function indexAdmin()
    {
        $planes = PlanAlimentario::withCount('recetas')
            ->orderBy('fecha_creacion', 'desc') // Cambia created_at por fecha_creacion
            ->get();

        return view('admin.planes.index', compact('planes'));
    }

    public function index()
    {
        $planes = PlanAlimentario::withCount('recetas')
            ->orderBy('fecha_creacion', 'desc') // Cambia created_at por fecha_creacion
            ->paginate(10);

        return view('admin.planes.index', compact('planes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $recetas = Receta::where('activa', true)->orderBy('nombre_receta')->get();
        $duraciones = PlanAlimentario::getDuraciones();
        $tiemposComida = PlanAlimentario::getTiemposComida();
        
        return view('admin.planes.create', compact('recetas', 'duraciones', 'tiemposComida'));
    }

    /**
     * Display the specified resource.
     */
    public function show(PlanAlimentario $planAlimentario)
    {
        $planAlimentario->load(['recetas.receta']);
        
        // Agrupar recetas por día y tiempo de comida
        $recetasPorDia = [];
        foreach ($planAlimentario->recetas as $planReceta) {
            $dia = $planReceta->dia_semana;
            $tiempo = $planReceta->tiempo_comida;
            
            if (!isset($recetasPorDia[$dia])) {
                $recetasPorDia[$dia] = [];
            }
            
            if (!isset($recetasPorDia[$dia][$tiempo])) {
                $recetasPorDia[$dia][$tiempo] = [];
            }
            
            $recetasPorDia[$dia][$tiempo][] = $planReceta;
        }

        return view('admin.planes.show', compact('planAlimentario', 'recetasPorDia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlanAlimentario $planAlimentario)
    {
        $recetas = Receta::where('activa', true)->orderBy('nombre_receta')->get();
        $duraciones = PlanAlimentario::getDuraciones();
        $tiemposComida = PlanAlimentario::getTiemposComida();
        $tiemposComidaReceta = PlanReceta::getTiemposComida();
        $diasSemana = PlanReceta::getDiasSemana();
        
        $planAlimentario->load('recetas.receta');

        return view('admin.planes.edit', compact('planAlimentario', 'recetas', 'duraciones', 'tiemposComida', 'tiemposComidaReceta', 'diasSemana'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlanAlimentario $planAlimentario)
    {
        $request->validate([
            'nombre_plan' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'duracion_dias' => 'required|in:15,30',
            'tiempos_comida_dia' => 'required|in:3,4,5,6',
            'costo' => 'required|numeric|min:0',
            'calorias_totales' => 'nullable|integer|min:0',
            'activo' => 'boolean',
        ]);

        // Actualizar el plan alimentario
        $planAlimentario->update([
            'nombre_plan' => $request->nombre_plan,
            'descripcion' => $request->descripcion,
            'duracion_dias' => $request->duracion_dias,
            'tiempos_comida_dia' => $request->tiempos_comida_dia,
            'costo' => $request->costo,
            'calorias_totales' => $request->calorias_totales,
            'activo' => $request->activo ?? false,
        ]);

        // Eliminar recetas existentes
        $planAlimentario->recetas()->delete();

        // Procesar nuevas recetas
        if ($request->has('recetas')) {
            foreach ($request->recetas as $recetaData) {
                PlanReceta::create([
                    'id_plan' => $planAlimentario->id_plan,
                    'id_receta' => $recetaData['id_receta'],
                    'tiempo_comida' => $recetaData['tiempo_comida'],
                    'dia_semana' => $recetaData['dia_semana'],
                    'porciones' => $recetaData['porciones'],
                ]);
            }
        }

        return redirect()->route('planes.show', $planAlimentario->id_plan)
            ->with('success', 'Plan alimentario actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlanAlimentario $planAlimentario)
    {
        $planAlimentario->delete();

        return redirect()->route('planes.index')
            ->with('success', 'Plan alimentario eliminado exitosamente.');
    }

    /**
     * Cambiar estado activo/inactivo
     */
    public function toggleStatus(PlanAlimentario $planAlimentario)
    {
        $planAlimentario->update(['activo' => !$planAlimentario->activo]);

        $status = $planAlimentario->activo ? 'activado' : 'desactivado';
        return redirect()->route('planes.index')
            ->with('success', "Plan {$status} exitosamente.");
    }
    public function store(Request $request)
{
    $request->validate([
        'nombre_plan' => 'required|string|max:100',
        'descripcion' => 'nullable|string',
        'duracion_dias' => 'required|in:15,30',
        'tiempos_comida_dia' => 'required|in:3,4,5,6',
        'costo' => 'required|numeric|min:0',
        'calorias_totales' => 'nullable|integer|min:0',
    ]);

    // Crear el plan alimentario
    $plan = PlanAlimentario::create([
        'nombre_plan' => $request->nombre_plan,
        'descripcion' => $request->descripcion,
        'duracion_dias' => $request->duracion_dias,
        'tiempos_comida_dia' => $request->tiempos_comida_dia,
        'costo' => $request->costo,
        'calorias_totales' => $request->calorias_totales,
        'activo' => true,
        'fecha_creacion' => now()
    ]);

    // Procesar recetas si existen
    if ($request->has('recetas')) {
        foreach ($request->recetas as $recetaData) {
            PlanReceta::create([
                'id_plan' => $plan->id_plan,
                'id_receta' => $recetaData['id_receta'],
                'tiempo_comida' => $recetaData['tiempo_comida'],
                'dia_semana' => $recetaData['dia_semana'],
                'porciones' => $recetaData['porciones'],
            ]);
        }
    }

    // Redirige al admin en lugar de a planes.show
    return redirect()->route('admin.planes')
        ->with('success', 'Plan alimentario creado exitosamente.');
}
}