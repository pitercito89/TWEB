<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\ContratoServicio;
use App\Models\Consulta;
use App\Models\OrdenProduccion;
use App\Models\RutaEntrega;

class AdminController extends Controller
{
    /**
     * Mostrar lista de trabajadores (excluyendo pacientes)
     */
    public function gestionarTrabajadores()
    {
        $trabajadores = User::where('rol', '!=', 'paciente')
            ->orderBy('name')
            ->paginate(15);

        $estadisticas = [
            'total' => User::where('rol', '!=', 'paciente')->count(),
            'administradores' => User::where('rol', 'administrador')->count(),
            'nutricionistas' => User::where('rol', 'nutricionista')->count(),
            'encargados_cocina' => User::where('rol', 'encargado_cocina')->count(),
            'repartidores' => User::where('rol', 'repartidor')->count(),
        ];

        $roles = [
            'administrador' => 'Administrador',
            'nutricionista' => 'Nutricionista',
            'encargado_cocina' => 'Encargado de Cocina',
            'repartidor' => 'Repartidor'
        ];

        return view('admin.trabajadores', compact('trabajadores', 'estadisticas', 'roles'));
    }

    /**
     * Mostrar formulario para crear trabajador
     */
    public function crearTrabajador()
    {
        $roles = [
            'administrador' => 'Administrador',
            'nutricionista' => 'Nutricionista',
            'encargado_cocina' => 'Encargado de Cocina',
            'repartidor' => 'Repartidor'
        ];

        return view('admin.crear_trabajador', compact('roles'));
    }

    /**
     * Guardar nuevo trabajador
     */
    public function guardarTrabajador(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|in:administrador,nutricionista,encargado_cocina,repartidor',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $trabajador = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => $request->rol,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
            ]);

            return redirect()->route('admin.trabajadores')
                ->with('success', 'Trabajador creado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear el trabajador: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Mostrar formulario para editar trabajador
     */
    public function editarTrabajador($id)
    {
        $trabajador = User::where('id', $id)
            ->where('rol', '!=', 'paciente')
            ->firstOrFail();

        $roles = [
            'administrador' => 'Administrador',
            'nutricionista' => 'Nutricionista',
            'encargado_cocina' => 'Encargado de Cocina',
            'repartidor' => 'Repartidor'
        ];

        return view('admin.editar_trabajador', compact('trabajador', 'roles'));
    }

    /**
     * Actualizar trabajador
     */
    public function actualizarTrabajador(Request $request, $id)
    {
        $trabajador = User::where('id', $id)
            ->where('rol', '!=', 'paciente')
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($trabajador->id),
            ],
            'rol' => 'required|in:administrador,nutricionista,encargado_cocina,repartidor',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'activo' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $trabajador->update([
                'name' => $request->name,
                'email' => $request->email,
                'rol' => $request->rol,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'activo' => $request->has('activo'),
            ]);

            // Si se proporciona nueva contraseña
            if ($request->filled('password')) {
                $trabajador->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            return redirect()->route('admin.trabajadores')
                ->with('success', 'Trabajador actualizado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el trabajador: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Cambiar estado del trabajador (activar/desactivar)
     */
    public function cambiarEstadoTrabajador($id)
    {
        $trabajador = User::where('id', $id)
            ->where('rol', '!=', 'paciente')
            ->firstOrFail();

        try {
            $trabajador->update([
                'activo' => !$trabajador->activo,
            ]);

            $estado = $trabajador->activo ? 'activado' : 'desactivado';
            return redirect()->route('admin.trabajadores')
                ->with('success', "Trabajador {$estado} exitosamente.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cambiar el estado del trabajador: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar trabajador
     */
    public function eliminarTrabajador($id)
    {
        $trabajador = User::where('id', $id)
            ->where('rol', '!=', 'paciente')
            ->firstOrFail();

        // Prevenir eliminación de sí mismo
        if ($trabajador->id === auth::id()) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        try {
            $trabajador->delete();

            return redirect()->route('admin.trabajadores')
                ->with('success', 'Trabajador eliminado exitosamente.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el trabajador: ' . $e->getMessage());
        }
    }

    /**
     * Buscar trabajadores
     */
    public function buscarTrabajadores(Request $request)
    {
        $query = User::where('rol', '!=', 'paciente');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('estado')) {
            $query->where('activo', $request->estado);
        }

        $trabajadores = $query->orderBy('name')->paginate(15);

        $estadisticas = [
            'total' => User::where('rol', '!=', 'paciente')->count(),
            'administradores' => User::where('rol', 'administrador')->count(),
            'nutricionistas' => User::where('rol', 'nutricionista')->count(),
            'encargados_cocina' => User::where('rol', 'encargado_cocina')->count(),
            'repartidores' => User::where('rol', 'repartidor')->count(),
        ];

        $roles = [
            'administrador' => 'Administrador',
            'nutricionista' => 'Nutricionista',
            'encargado_cocina' => 'Encargado de Cocina',
            'repartidor' => 'Repartidor'
        ];

        return view('admin.trabajadores', compact('trabajadores', 'estadisticas', 'roles'));
    }
    /**
 * Ver detalle de un trabajador
 */
public function verTrabajador($id)
{
    $trabajador = User::where('id', $id)
        ->where('rol', '!=', 'paciente')
        ->firstOrFail();

    $roles = [
        'administrador' => 'Administrador',
        'nutricionista' => 'Nutricionista',
        'encargado_cocina' => 'Encargado de Cocina',
        'repartidor' => 'Repartidor'
    ];

    // Obtener estadísticas adicionales según el rol
    $estadisticas = $this->obtenerEstadisticasTrabajador($trabajador);

    return view('admin.ver_trabajador', compact('trabajador', 'roles', 'estadisticas'));
}

/**
 * Obtener estadísticas específicas del trabajador según su rol
 */
    private function obtenerEstadisticasTrabajador($trabajador)
    {
        $estadisticas = [];

        switch ($trabajador->rol) {
            case 'nutricionista':
                $estadisticas = [
                    'total_pacientes' => ContratoServicio::where('id_nutricionista', $trabajador->id)->distinct('id_paciente')->count(),
                    'consultas_mes' => Consulta::where('id_nutricionista', $trabajador->id)
                        ->whereMonth('fecha_consulta', now()->month)
                        ->count(),
                    'planes_activos' => ContratoServicio::where('id_nutricionista', $trabajador->id)
                        ->where('estado', 'Activo')
                        ->count(),
                ];
                break;

            case 'encargado_cocina':
                $estadisticas = [
                    'ordenes_mes' => OrdenProduccion::where('id_encargado_cocina', $trabajador->id)
                        ->whereMonth('fecha_creacion', now()->month)
                        ->count(),
                    'ordenes_pendientes' => OrdenProduccion::where('id_encargado_cocina', $trabajador->id)
                        ->where('estado', 'Pendiente')
                        ->count(),
                    'ordenes_completadas' => OrdenProduccion::where('id_encargado_cocina', $trabajador->id)
                        ->where('estado', 'Completada')
                        ->count(),
                ];
                break;

            case 'repartidor':
                $estadisticas = [
                    'entregas_mes' => RutaEntrega::where('id_repartidor', $trabajador->id)
                        ->whereMonth('fecha_entrega', now()->month)
                        ->count(),
                    'entregas_completadas' => RutaEntrega::where('id_repartidor', $trabajador->id)
                        ->where('estado', 'Completada')
                        ->count(),
                    'kilometros_mes' => RutaEntrega::where('id_repartidor', $trabajador->id)
                        ->whereMonth('fecha_entrega', now()->month)
                        ->sum('kilometros_recorridos'),
                ];
                break;

            case 'administrador':
                $estadisticas = [
                    'total_trabajadores' => User::where('rol', '!=', 'paciente')->count(),
                    'total_pacientes' => User::where('rol', 'paciente')->count(),
                    'ingresos_mes' => 0, // Puedes agregar lógica para calcular ingresos
                ];
                break;

            default:
                $estadisticas = [
                    'registrado_desde' => $trabajador->created_at->diffForHumans(),
                ];
                break;
        }

        return $estadisticas;
    }
}