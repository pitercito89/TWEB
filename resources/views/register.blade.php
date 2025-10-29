<!DOCTYPE html>
<html>
<head>
    <title>Registro - CareCenter Nutrición</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .register-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .register-header p {
            opacity: 0.9;
        }

        .register-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: #e53e3e;
            font-size: 14px;
            margin-top: 5px;
        }

        .success {
            color: #38a169;
            background: #f0fff4;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .back-home {
            text-align: center;
            margin-top: 15px;
        }

        .back-home a {
            color: #667eea;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Únete a CareCenter</h1>
            <p>Comienza tu journey hacia una vida más saludable</p>
        </div>
        
        <div class="register-form">
            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div style="background: #fed7d7; color: #e53e3e; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf
                
                <!-- Campo oculto para forzar rol de paciente cuando viene del landing -->
                @if(request()->has('tipo') && request('tipo') == 'paciente')
                    <input type="hidden" name="rol" value="paciente">
                @else
                    <div class="form-group">
                        <label for="rol">Tipo de Cuenta *</label>
                        <select id="rol" name="rol" required>
                            <option value="paciente" {{ old('rol') == 'paciente' ? 'selected' : '' }}>Paciente</option>
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <label for="name">Nombre Completo *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej: María González">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@correo.com">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required placeholder="Mínimo 8 caracteres">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repite tu password">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="+1 234 567 8900">
                    </div>

                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Tu dirección completa">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        @if(request()->has('tipo') && request('tipo') == 'paciente')
                            Crear Mi Cuenta de Paciente
                        @else
                            Crear Cuenta
                        @endif
                    </button>
                </div>

                <div class="login-link">
                    ¿Ya tienes cuenta? <a href="/login">Inicia Sesión</a>
                </div>

                <div class="back-home">
                    <a href="/">← Volver al inicio</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-seleccionar rol paciente si viene del landing page
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tipo = urlParams.get('tipo');
            
            if (tipo === 'paciente') {
                // Si viene como paciente, ocultar el selector de rol
                const rolSelect = document.querySelector('select[name="rol"]');
                if (rolSelect) {
                    rolSelect.style.display = 'none';
                    const label = rolSelect.previousElementSibling;
                    if (label && label.tagName === 'LABEL') {
                        label.style.display = 'none';
                    }
                }
            }
        });
    </script>
</body>
</html>