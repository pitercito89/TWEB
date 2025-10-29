<?php

namespace App\Http\Controllers;

use App\Models\RutaEntrega;
use App\Models\DetalleRutaEntrega;
use App\Models\Paquete;
use App\Models\Repartidor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RutaEntregaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth::user();
        $repartidor = Repartidor::where('id_usuario', $user->id)->first();
        
        if ($repartidor) {
            $rutas = RutaEntrega::with(['repartidor', 'detalles.paquete.orden', 'detalles.paquete.calendario'])
                ->where('id_repartidor', $repartidor->id_repartidor)
                ->latest()
                ->paginate(10);
        } else {
            $rutas = collect();
        }
            
        return view('repartidor.rutas.index', compact('rutas', 'repartidor'));
    }

    /**
     * Display the specified resource.
     */
    public function show(RutaEntrega $rutas_entrega)
    {
        $user = auth::user();
        $repartidor = Repartidor::where('id_usuario', $user->id)->first();
        
        // Verificar que la ruta pertenece al repartidor
        if ($rutas_entrega->id_repartidor !== $repartidor->id_repartidor) {
            return redirect()->route('rutas-entrega.index')
                ->with('error', 'No tienes acceso a esta ruta.');
        }

        $ruta = $rutas_entrega->load([
            'detalles.paquete.orden', 
            'detalles.paquete.calendario',
            'repartidor.usuario'
        ]);
        
        $estadosEntrega = DetalleRutaEntrega::getEstadosEntrega();
        
        return view('repartidor.rutas.show', compact('ruta', 'estadosEntrega'));
    }

    /**
     * Iniciar ruta de entrega
     */
    public function iniciarRuta(RutaEntrega $ruta)
    {
        $user = auth::user();
        $repartidor = Repartidor::where('id_usuario', $user->id)->first();
        
        if ($ruta->id_repartidor !== $repartidor->id_repartidor) {
            return back()->with('error', 'No tienes permisos para esta acción.');
        }

        $ruta->update([
            'estado' => 'En Curso',
            'hora_inicio' => now()
        ]);

        return back()->with('success', 'Ruta iniciada exitosamente.');
    }

    /**
     * Completar ruta de entrega
     */
    public function completarRuta(RutaEntrega $ruta, Request $request)
    {
        $user = auth::user();
        $repartidor = Repartidor::where('id_usuario', $user->id)->first();
        
        if ($ruta->id_repartidor !== $repartidor->id_repartidor) {
            return back()->with('error', 'No tienes permisos para esta acción.');
        }

        $request->validate([
            'kilometros_recorridos' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string'
        ]);

        $ruta->update([
            'estado' => 'Completada',
            'hora_fin' => now(),
            'kilometros_recorridos' => $request->kilometros_recorridos,
            'observaciones' => $request->observaciones
        ]);

        return back()->with('success', 'Ruta completada exitosamente.');
    }

    /**
     * Actualizar estado de entrega de un paquete
     */
    public function actualizarEntrega(DetalleRutaEntrega $detalle, Request $request)
    {
        $user = auth::user();
        $repartidor = Repartidor::where('id_usuario', $user->id)->first();
        
        // Verificar que el detalle pertenece a una ruta del repartidor
        if ($detalle->ruta->id_repartidor !== $repartidor->id_repartidor) {
            return back()->with('error', 'No tienes permisos para esta acción.');
        }

        $request->validate([
            'estado_entrega' => 'required|string|in:Pendiente,Entregado,Fallido',
            'observaciones' => 'required_if:estado_entrega,Fallido|nullable|string'
        ]);

        $detalle->update([
            'estado_entrega' => $request->estado_entrega,
            'hora_entrega' => $request->estado_entrega == 'Entregado' ? now() : null,
            'observaciones' => $request->observaciones
        ]);

        // Actualizar estado del paquete
        if ($request->estado_entrega == 'Entregado') {
            Paquete::where('id_paquete', $detalle->id_paquete)
                ->update(['estado' => 'Entregado']);
        } elseif ($request->estado_entrega == 'Fallido') {
            Paquete::where('id_paquete', $detalle->id_paquete)
                ->update(['estado' => 'Empacado']); // Vuelve a estar disponible para otra ruta
        }

        return back()->with('success', 'Estado de entrega actualizado.');
    }

}