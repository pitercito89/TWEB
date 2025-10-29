@extends('layouts.app')

@section('title', 'Editar Orden #' . $orden->id_orden . ' - CareCenter')

@section('content')
    <div class="header" style="margin-bottom: 30px;">
        <h1>Editar Orden #{{ $orden->id_orden }}</h1>
        <a href="{{ route('ordenes-produccion.show', $orden->id_orden) }}" class="btn" style="background: #a0aec0; color: white; text-decoration: none; padding: 12px 25px; border-radius: 8px;">
            ← Cancelar
        </a>
    </div>

    <div class="card">
        @if($errors->any())
            <div style="background: #fed7d7; color: #e53e3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ordenes-produccion.update', $orden->id_orden) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label for="fecha_produccion" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Fecha de Producción *
                    </label>
                    <input type="date" id="fecha_produccion" name="fecha_produccion" 
                           value="{{ old('fecha_produccion', $orden->fecha_produccion->format('Y-m-d')) }}" 
                           style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                </div>

                <div>
                    <label for="fecha_entrega" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Fecha de Entrega *
                    </label>
                    <input type="date" id="fecha_entrega" name="fecha_entrega" 
                           value="{{ old('fecha_entrega', $orden->fecha_entrega->format('Y-m-d')) }}" 
                           style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="estado" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                    Estado *
                </label>
                <select id="estado" name="estado" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                    <option value="">Seleccionar estado</option>
                    @foreach($estados as $key => $value)
                        <option value="{{ $key }}" {{ old('estado', $orden->estado) == $key ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sección de Recetas -->
            <div style="margin-bottom: 30px;">
                <h3 style="color: #2d3748; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">
                    🍽️ Recetas de la Orden
                </h3>
                
                <div id="recetas-container">
                    @foreach($orden->detalles as $index => $detalle)
                    <div class="receta-item" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 15px; align-items: end; margin-bottom: 15px; padding: 15px; background: #f7fafc; border-radius: 8px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                                Receta *
                            </label>
                            <select name="recetas[{{ $index }}][id_receta]" 
                                    style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                                <option value="">Seleccionar receta</option>
                                @foreach($recetas as $receta)
                                    <option value="{{ $receta->id_receta }}" 
                                            {{ $detalle->id_receta == $receta->id_receta ? 'selected' : '' }}>
                                        {{ $receta->nombre_receta }} ({{ $receta->tipo_comida }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                                Cantidad *
                            </label>
                            <input type="number" name="recetas[{{ $index }}][cantidad]" 
                                   value="{{ old('recetas.' . $index . '.cantidad', $detalle->cantidad) }}" 
                                   min="1" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                        </div>
                        <div>
                            <button type="button" onclick="removeReceta(this)" 
                                    style="background: #e53e3e; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer;">
                                ❌
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <button type="button" onclick="addReceta()" 
                        style="background: #48bb78; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer;">
                    + Agregar Receta
                </button>
            </div>

            <div style="text-align: center;">
                <button type="submit" 
                        style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600;">
                    Actualizar Orden
                </button>
            </div>
        </form>
    </div>

    <script>
        let recetaCount = {{ $orden->detalles->count() }};

        function addReceta() {
            const container = document.getElementById('recetas-container');
            const newReceta = document.createElement('div');
            newReceta.className = 'receta-item';
            newReceta.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr auto; gap: 15px; align-items: end; margin-bottom: 15px; padding: 15px; background: #f7fafc; border-radius: 8px;';
            
            newReceta.innerHTML = `
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Receta *
                    </label>
                    <select name="recetas[${recetaCount}][id_receta]" 
                            style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                        <option value="">Seleccionar receta</option>
                        @foreach($recetas as $receta)
                            <option value="{{ $receta->id_receta }}">
                                {{ $receta->nombre_receta }} ({{ $receta->tipo_comida }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2d3748;">
                        Cantidad *
                    </label>
                    <input type="number" name="recetas[${recetaCount}][cantidad]" value="1" min="1" 
                           style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px;" required>
                </div>
                <div>
                    <button type="button" onclick="removeReceta(this)" 
                            style="background: #e53e3e; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer;">
                        ❌
                    </button>
                </div>
            `;
            
            container.appendChild(newReceta);
            recetaCount++;
        }

        function removeReceta(button) {
            const recetas = document.querySelectorAll('.receta-item');
            if (recetas.length > 1) {
                button.closest('.receta-item').remove();
            }
        }
    </script>
@endsection