<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('recetas', function (Blueprint $table) {
            $table->id('id_receta');
            $table->string('nombre_receta', 200);
            $table->text('descripcion')->nullable();
            $table->text('ingredientes');
            $table->text('preparacion')->nullable();
            $table->integer('calorias')->default(0)->check('calorias >= 0');
            $table->decimal('proteinas', 5, 2)->default(0)->check('proteinas >= 0');
            $table->decimal('carbohidratos', 5, 2)->default(0)->check('carbohidratos >= 0');
            $table->decimal('grasas', 5, 2)->default(0)->check('grasas >= 0');
            $table->string('tipo_comida', 20);
            $table->integer('tiempo_preparacion')->default(0)->check('tiempo_preparacion >= 0');
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('recetas');
    }
};