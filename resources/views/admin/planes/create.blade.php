@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Plan Alimentario</h2>
    
    <form action="{{ route('admin.planes.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre del Plan *</label>
                    <input type="text" name="nombre_plan" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Descripción *</label>
                    <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Duración (días) *</label>
                    <select name="duracion_dias" class="form-control" required>
                        <option value="15">15 días</option>
                        <option value="30">30 días</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label>Tiempos de Comida por Día *</label>
                    <input type="number" name="tiempos_comida_dia" class="form-control" min="1" max="6" required>
                </div>
                
                <div class="form-group">
                    <label>Costo *</label>
                    <input type="number" name="costo" class="form-control" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label>Calorías Totales</label>
                    <input type="number" name="calorias_totales" class="form-control" min="0">
                </div>
            </div>
        </div>
        
        <hr>
        
        <h4>Recetas del Plan</h4>
        <div id="recetas-container">
            <div class="receta-item card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Receta *</label>
                            <select name="recetas[0][id_receta]" class="form-control" required>
                                <option value="">Seleccionar receta</option>
                                @foreach($recetas as $receta)
                                    <option value="{{ $receta->id_receta }}">{{ $receta->nombre_receta }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Tiempo de Comida *</label>
                            <select name="recetas[0][tiempo_comida]" class="form-control" required>
                                <option value="Desayuno">Desayuno</option>
                                <option value="Almuerzo">Almuerzo</option>
                                <option value="Cena">Cena</option>
                                <option value="Merienda">Merienda</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Día Semana *</label>
                            <select name="recetas[0][dia_semana]" class="form-control" required>
                                @for($i = 1; $i <= 7; $i++)
                                    <option value="{{ $i }}">Día {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Porciones *</label>
                            <input type="number" name="recetas[0][porciones]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger mt-4" onclick="removeReceta(this)">×</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button type="button" class="btn btn-secondary" onclick="addReceta()">+ Agregar Receta</button>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Crear Plan</button>
            <a href="{{ route('admin.planes') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
let recetaCount = 1;

function addReceta() {
    const container = document.getElementById('recetas-container');
    const newReceta = document.createElement('div');
    newReceta.className = 'receta-item card mb-3';
    newReceta.innerHTML = `
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Receta *</label>
                    <select name="recetas[${recetaCount}][id_receta]" class="form-control" required>
                        <option value="">Seleccionar receta</option>
                        @foreach($recetas as $receta)
                            <option value="{{ $receta->id_receta }}">{{ $receta->nombre_receta }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Tiempo de Comida *</label>
                    <select name="recetas[${recetaCount}][tiempo_comida]" class="form-control" required>
                        <option value="Desayuno">Desayuno</option>
                        <option value="Almuerzo">Almuerzo</option>
                        <option value="Cena">Cena</option>
                        <option value="Merienda">Merienda</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Día Semana *</label>
                    <select name="recetas[${recetaCount}][dia_semana]" class="form-control" required>
                        @for($i = 1; $i <= 7; $i++)
                            <option value="{{ $i }}">Día {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Porciones *</label>
                    <input type="number" name="recetas[${recetaCount}][porciones]" class="form-control" min="1" value="1" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger mt-4" onclick="removeReceta(this)">×</button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newReceta);
    recetaCount++;
}

function removeReceta(button) {
    if (document.querySelectorAll('.receta-item').length > 1) {
        button.closest('.receta-item').remove();
    }
}
</script>
@endsection