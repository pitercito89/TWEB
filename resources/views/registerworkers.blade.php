<!DOCTYPE html>
<html>
<head>
    <title>Registro Trabajadores - CareCenter Nutrición</title>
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
            max-width: 600px;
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

        .role-description {
            background: #f7fafc;
            padding: 10px;
            border-radius: 8px;
            margin-top: 5px;
            font-size: 14px;
            color: #4a5568;
            border-left: 4px solid #667eea;
        }

        .admin-only {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .admin-only h3 {
            color: #c53030;
            margin-bottom: 10px;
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
            <h1>Registro de Trabajadores</h1>
            <p>CareCenter - Sistema Interno</p>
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

            <div class="admin-only">
                <h3>🔒 Acceso Restringido</h3>
                <p>Este formulario es exclusivo para el registro de personal autorizado. Solo los administradores pueden crear cuentas de trabajadores.</p>
            </div>

            <form method="POST" action="/register">
                @csrf

                <div class="form-group">
                    <label for="rol">Tipo de Trabajador *</label>
                    <select id="rol" name="rol" required onchange="showRoleDescription()">
                        <option value="">Selecciona un rol</option>
                        <option value="nutricionista" {{ old('rol') == 'nutricionista' ? 'selected' : '' }}>Nutricionista</option>
                        <option value="encargado_cocina" {{ old('rol') == 'encargado_cocina' ? 'selected' : '' }}>Encargado de Cocina</option>
                        <option value="repartidor" {{ old('rol') == 'repartidor' ? 'selected' : '' }}>Repartidor</option>
                        <option value="admin" {{ old('rol') == 'admin' ? 'selected' : '' }}>Administrador</option>
                    </select>
                    <div id="roleDescription" class="role-description" style="display: none;">
                        <!-- La descripción se llenará con JavaScript -->
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Nombre Completo *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej: Dr. Carlos Rodríguez">
                </div>

                <div class="form-group">
                    <label for="email">Email Corporativo *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="ejemplo@carecenter.com">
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
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" required placeholder="+1 234 567 8900">
                    </div>

                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de Nacimiento *</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección *</label>
                    <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" required placeholder="Dirección completa para contactos de emergencia">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        Registrar Trabajador
                    </button>
                </div>

                <div class="login-link">
                    <a href="/login">← Volver al Inicio de Sesión</a>
                </div>

                <div class="back-home">
                    <a href="/">← Volver al sitio principal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const roleDescriptions = {
            'nutricionista': '💊 Responsable de evaluar pacientes, crear planes nutricionales y dar seguimiento a tratamientos dietéticos.',
            'encargado_cocina': '👨‍🍳 Supervisa la preparación de alimentos, controla inventarios y asegura la calidad de las comidas para pacientes.',
            'repartidor': '🚚 Encargado de la entrega de alimentos a domicilio, manejo de rutas y contacto con pacientes.',
            'admin': '👑 Acceso completo al sistema. Puede gestionar usuarios, reportes y configuraciones del sistema.'
        };

        function showRoleDescription() {
            const select = document.getElementById('rol');
            const descriptionDiv = document.getElementById('roleDescription');
            const selectedRole = select.value;

            if (selectedRole && roleDescriptions[selectedRole]) {
                descriptionDiv.innerHTML = roleDescriptions[selectedRole];
                descriptionDiv.style.display = 'block';
            } else {
                descriptionDiv.style.display = 'none';
            }
        }

        // Mostrar descripción si ya hay un valor seleccionado (en caso de error de validación)
        document.addEventListener('DOMContentLoaded', function() {
            const currentRole = document.getElementById('rol').value;
            if (currentRole) {
                showRoleDescription();
            }

            // Validación adicional para asegurar que no se registren pacientes desde aquí
            document.querySelector('form').addEventListener('submit', function(e) {
                const rol = document.getElementById('rol').value;
                if (rol === 'paciente') {
                    e.preventDefault();
                    alert('Error: Este formulario es solo para registro de trabajadores. Use el formulario público para pacientes.');
                    return false;
                }
            });
        });

        // Validación de edad mínima (18 años)
        document.getElementById('fecha_nacimiento').addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            const age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if (age < 18) {
                alert('El trabajador debe ser mayor de 18 años.');
                this.value = '';
            }
        });
    </script>
</body>
</html>