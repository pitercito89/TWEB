<!DOCTYPE html>
<html>
<head>
    <title>Editar {{ $receta->nombre_receta }} - CareCenter</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #e1e5e9;
            border-radius: 5px;
            font-size: 16px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-secondary {
            background: #a0aec0;
            color: white;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <h1>Editar Receta: {{ $receta->nombre_receta }}</h1>
                <a href="{{ route('recetas.show', $receta->id_receta) }}" class="btn btn-secondary">← Cancelar</a>
            </div>

            @if($errors->any())
                <div style="background: #fed7d7; color: #e53e3e; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('recetas.update', $receta->id_receta) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nombre_receta">Nombre de la Receta *</label>
                    <input type="text" id="nombre_receta" name="nombre_receta" value="{{ old('nombre_receta', $receta->nombre_receta) }}" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion">{{ old('descripcion', $receta->descripcion) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="ingredientes">Ingredientes *</label>
                    <textarea id="ingredientes" name="ingredientes" required>{{ old('ingredientes', $receta->ingredientes) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="preparacion">Preparación</label>
                    <textarea id="preparacion" name="preparacion">{{ old('preparacion', $receta->preparacion) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="calorias">Calorías</label>
                        <input type="number" id="calorias" name="calorias" value="{{ old('calorias', $receta->calorias) }}" min="0">
                    </div>

                    <div class="form-group">
                        <label for="tiempo_preparacion">Tiempo de Preparación (minutos)</label>
                        <input type="number" id="tiempo_preparacion" name="tiempo_preparacion" value="{{ old('tiempo_preparacion', $receta->tiempo_preparacion) }}" min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="proteinas">Proteínas (g)</label>
                        <input type="number" step="0.01" id="proteinas" name="proteinas" value="{{ old('proteinas', $receta->proteinas) }}" min="0">
                    </div>

                    <div class="form-group">
                        <label for="carbohidratos">Carbohidratos (g)</label>
                        <input type="number" step="0.01" id="carbohidratos" name="carbohidratos" value="{{ old('carbohidratos', $receta->carbohidratos) }}" min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="grasas">Grasas (g)</label>
                        <input type="number" step="0.01" id="grasas" name="grasas" value="{{ old('grasas', $receta->grasas) }}" min="0">
                    </div>

                    <div class="form-group">
                        <label for="tipo_comida">Tipo de Comida *</label>
                        <select id="tipo_comida" name="tipo_comida" required>
                            <option value="">Selecciona un tipo</option>
                            @foreach($tiposComida as $key => $value)
                                <option value="{{ $key }}" {{ old('tipo_comida', $receta->tipo_comida) == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="activa">
                        <input type="checkbox" id="activa" name="activa" value="1" {{ old('activa', $receta->activa) ? 'checked' : '' }}>
                        Receta activa
                    </label>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Actualizar Receta</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>