<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RecetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recetas = Receta::latest()->paginate(10);
        return view('recetas.index', compact('recetas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth::user()->isNutricionista() && !auth::user()->isAdmin()) {
            abort(403, 'No autorizado para crear recetas');
        }
        $tiposComida = Receta::getTiposComida();
        return view('recetas.create', compact('tiposComida'));
    }

    public function toggleStatus(Receta $receta)
    {
        // Verificar que el usuario tenga permisos (nutricionista o admin)
        if (!auth::user()->isNutricionista() && !auth::user()->isAdmin()) {
            abort(403, 'No autorizado para realizar esta acción');
        }

        $receta->update(['activa' => !$receta->activa]);

        $status = $receta->activa ? 'activada' : 'desactivada';
        return redirect()->route('recetas.index')
            ->with('success', "Receta {$status} exitosamente.");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth::user()->isNutricionista() && !auth::user()->isAdmin()) {
            abort(403, 'No autorizado para crear recetas');
        }
        $request->validate([
            'nombre_receta' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'ingredientes' => 'required|string',
            'preparacion' => 'nullable|string',
            'calorias' => 'nullable|integer|min:0',
            'proteinas' => 'nullable|numeric|min:0',
            'carbohidratos' => 'nullable|numeric|min:0',
            'grasas' => 'nullable|numeric|min:0',
            'tipo_comida' => 'required|string|max:20',
            'tiempo_preparacion' => 'nullable|integer|min:0',
        ]);

        Receta::create($request->all());

        return redirect()->route('recetas.index')
            ->with('success', 'Receta creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Receta $receta)
    {
        return view('recetas.show', compact('receta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Receta $receta)
    {
        if (!auth::user()->isNutricionista() && !auth::user()->isAdmin()) {
            abort(403, 'No autorizado para editar recetas');
        }
        $tiposComida = Receta::getTiposComida();
        return view('recetas.edit', compact('receta', 'tiposComida'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Receta $receta)
    {
        if (!auth::user()->isNutricionista() && !auth::user()->isAdmin()) {
            abort(403, 'No autorizado para modificar recetas');
        }
        $request->validate([
            'nombre_receta' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'ingredientes' => 'required|string',
            'preparacion' => 'nullable|string',
            'calorias' => 'nullable|integer|min:0',
            'proteinas' => 'nullable|numeric|min:0',
            'carbohidratos' => 'nullable|numeric|min:0',
            'grasas' => 'nullable|numeric|min:0',
            'tipo_comida' => 'required|string|max:20',
            'tiempo_preparacion' => 'nullable|integer|min:0',
            'activa' => 'boolean'
        ]);

        $receta->update($request->all());

        return redirect()->route('recetas.show', $receta->id_receta)
            ->with('success', 'Receta actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Receta $receta)
    {
        $receta->delete();

        return redirect()->route('recetas.index')
            ->with('success', 'Receta eliminada exitosamente.');
    }

}