<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\DetalleOrdenProduccion;
use App\Models\Receta;
use App\Models\Paquete;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrdenProduccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ordenes = OrdenProduccion::with(['encargado', 'detalles.receta'])
            ->latest('fecha_produccion') // <- ordenar por columna existente
            ->paginate(10);
            
        return view('cocina.ordenes.index', compact('ordenes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $recetas = Receta::where('activa', true)->get();
        $estados = OrdenProduccion::getEstados();
        
        return view('cocina.ordenes.create', compact('recetas', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_produccion' => 'required|date',
            'fecha_entrega' => 'required|date|after_or_equal:fecha_produccion',
            'estado' => 'required|string',
            'recetas' => 'required|array|min:1',
            'recetas.*.id_receta' => 'required|exists:receta,id_receta',
            'recetas.*.cantidad' => 'required|integer|min:1'
        ]);

        // Crear la orden
        $orden = OrdenProduccion::create([
            'fecha_produccion' => $request->fecha_produccion,
            'fecha_entrega' => $request->fecha_entrega,
            'id_encargado_cocina' => auth::id(),
            'estado' => $request->estado
        ]);

        // Crear los detalles de la orden
        foreach ($request->recetas as $recetaData) {
            DetalleOrdenProduccion::create([
                'id_orden' => $orden->id_orden,
                'id_receta' => $recetaData['id_receta'],
                'cantidad' => $recetaData['cantidad']
            ]);
        }

        return redirect()->route('ordenes-produccion.index')
            ->with('success', 'Orden de producción creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OrdenProduccion $ordenes_produccion)
    {
        $orden = $ordenes_produccion->load(['detalles.receta', 'encargado', 'paquetes']);
        return view('cocina.ordenes.show', compact('orden'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrdenProduccion $ordenes_produccion)
    {
        $orden = $ordenes_produccion->load('detalles');
        $recetas = Receta::where('activa', true)->get();
        $estados = OrdenProduccion::getEstados();
        
        return view('cocina.ordenes.edit', compact('orden', 'recetas', 'estados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrdenProduccion $ordenes_produccion)
    {
        $request->validate([
            'fecha_produccion' => 'required|date',
            'fecha_entrega' => 'required|date|after_or_equal:fecha_produccion',
            'estado' => 'required|string',
            'recetas' => 'required|array|min:1',
            'recetas.*.id_receta' => 'required|exists:receta,id_receta',
            'recetas.*.cantidad' => 'required|integer|min:1'
        ]);

        // Actualizar la orden
        $ordenes_produccion->update([
            'fecha_produccion' => $request->fecha_produccion,
            'fecha_entrega' => $request->fecha_entrega,
            'estado' => $request->estado
        ]);

        // Eliminar detalles existentes
        $ordenes_produccion->detalles()->delete();

        // Crear nuevos detalles
        foreach ($request->recetas as $recetaData) {
            DetalleOrdenProduccion::create([
                'id_orden' => $ordenes_produccion->id_orden,
                'id_receta' => $recetaData['id_receta'],
                'cantidad' => $recetaData['cantidad']
            ]);
        }

        return redirect()->route('ordenes-produccion.index')
            ->with('success', 'Orden de producción actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrdenProduccion $ordenes_produccion)
    {
        $ordenes_produccion->delete();

        return redirect()->route('ordenes-produccion.index')
            ->with('success', 'Orden de producción eliminada exitosamente.');
    }

    /**
     * Cambiar estado de un detalle
     */
    public function toggleDetalle(DetalleOrdenProduccion $detalle)
    {
        $detalle->update(['completado' => !$detalle->completado]);

        return back()->with('success', 'Estado del detalle actualizado.');
    }

    /**
     * Cambiar estado de la orden
     */
    public function cambiarEstado(OrdenProduccion $orden, Request $request)
    {
        $request->validate([
            'estado' => 'required|string'
        ]);

        $orden->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado de la orden actualizado.');
    }
}