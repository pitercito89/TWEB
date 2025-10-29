<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'rol' => 'required|in:admin,nutricionista,paciente,encargado_cocina,repartidor',
        'telefono' => 'nullable|string|max:20',
        'fecha_nacimiento' => 'nullable|date',
        'direccion' => 'nullable|string|max:255',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'rol' => $request->rol,
        'telefono' => $request->telefono,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'direccion' => $request->direccion,
    ]);

    $trabajadorRoles = ['admin', 'nutricionista', 'encargado_cocina', 'repartidor'];
    if (in_array($request->rol, $trabajadorRoles)) {
        if (!str_contains($request->email, '@carecenter')) {
            // Puedes hacer esto opcional, solo como sugerencia
        }
    }

    // Si es una petición API, devolver token
    if ($request->wantsJson()) {
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    // Si es web, hacer login y redirigir al DASHBOARD
    Auth::login($user);
    return redirect('/dashboard')->with('success', '¡Cuenta creada exitosamente! Bienvenido a CareCenter.');
    }

     public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            if ($request->wantsJson()) {
                throw ValidationException::withMessages([
                    'email' => ['Las credenciales son incorrectas.'],
                ]);
            }
            return back()->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ]);
        }

        // Si es una petición API, devolver token
        if ($request->wantsJson()) {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]);
        }

        // Si es web, hacer login y redirigir según el rol
        Auth::attempt($request->only('email', 'password'));
        $request->session()->regenerate();
        
        return $this->redirectToDashboard($user);
    }

    private function redirectToDashboard($user)
    {
        switch ($user->rol) {
            case 'admin':
                return redirect('/dashboard');
            case 'nutricionista':
                return redirect('/dashboard');
            case 'encargado_cocina':
                return redirect('/dashboard');
            case 'repartidor':
                return redirect('/dashboard');
            case 'paciente':
                return redirect('/dashboard');
            default:
                return redirect('/dashboard');
        }
    }

    public function logout(Request $request)
    {
        // Si es API, revocar token
        if ($request->wantsJson()) {
            // CORRECCIÓN: Revocar todos los tokens del usuario
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'Sesión cerrada correctamente']);
        }

        // Si es web, logout tradicional
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}