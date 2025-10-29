<?php

namespace App\Http\Controllers;

use App\Models\ContratoServicio;
use App\Models\PlanAlimentario;
use App\Models\Servicio;
use App\Models\User;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContratoController extends Controller
{
    // Mostrar formulario para crear contrato (nutricionista)
    public function create($pacienteId)
    {
        $paciente = User::findOrFail($pacienteId);
        $planes = PlanAlimentario::where('activo', true)->get();
        $servicios = Servicio::where('activo', true)->get();
        
        return view('nutricionista.contratos.create', compact('paciente', 'planes', 'servicios'));
    }

    // Guardar contrato
    public function store(Request $request, $pacienteId)
    {
        $request->validate([
            'id_servicio' => 'required|exists:Servicio,id_servicio',
            'id_plan' => 'required|exists:PlanAlimentario,id_plan',
            'fecha_inicio' => 'required|date|after:today'
        ]);

        $servicio = Servicio::findOrFail($request->id_servicio);
        $plan = PlanAlimentario::findOrFail($request->id_plan);

        // Calcular fecha fin basada en la duración del servicio
        $fechaFin = date('Y-m-d', strtotime($request->fecha_inicio . " + {$servicio->duracion_dias} days"));

        // Crear contrato
        $contrato = ContratoServicio::create([
            'id_paciente' => $pacienteId,
            'id_nutricionista' => Auth::id(),
            'id_servicio' => $request->id_servicio,
            'id_plan' => $request->id_plan,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $fechaFin,
            'estado' => 'Pendiente Pago'
        ]);

        // Crear factura automáticamente
        Factura::create([
            'id_contrato' => $contrato->id_contrato,
            'numero_factura' => 'FACT-' . time() . '-' . $contrato->id_contrato,
            'fecha_emision' => now()->format('Y-m-d'),
            'monto_total' => $servicio->costo + $plan->costo,
            'estado' => 'Pendiente'
        ]);

        return redirect()->route('nutricionista.ver_paciente', $pacienteId)
            ->with('success', 'Contrato creado exitosamente. El paciente debe realizar el pago.');
    }

    // Mostrar contrato para pago (paciente)
    public function show($id)
    {
        $contrato = ContratoServicio::with(['servicio', 'plan', 'facturas'])
            ->where('id_paciente', Auth::id())
            ->findOrFail($id);

        return view('paciente.contratos.show', compact('contrato'));
    }

    // Procesar pago
    public function procesarPago(Request $request, $id)
    {
        $contrato = ContratoServicio::where('id_paciente', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'metodo_pago' => 'required|string|in:tarjeta,transferencia,efectivo'
        ]);

        // Actualizar factura
        $factura = $contrato->facturas()->first();
        $factura->update([
            'estado' => 'Pagado',
            'metodo_pago' => $request->metodo_pago,
            'fecha_pago' => now()->format('Y-m-d')
        ]);

        // Actualizar contrato
        $contrato->update([
            'estado' => 'Activo'
        ]);

        // Aquí integrarías con tu pasarela de pago (MercadoPago, PayPal, etc.)

        return redirect()->route('paciente.contratos')
            ->with('success', 'Pago procesado exitosamente. Su plan está ahora activo.');
    }
}