<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('planalimentario', function (Blueprint $table) {
            $table->string('tipo_seleccion_dias')->default('consecutivo')->after('activo');
            $table->json('dias_semana')->nullable()->after('tipo_seleccion_dias');
        });
    }

    public function down()
    {
        Schema::table('planalimentario', function (Blueprint $table) {
            $table->dropColumn(['tipo_seleccion_dias', 'dias_semana']);
        });
    }
};