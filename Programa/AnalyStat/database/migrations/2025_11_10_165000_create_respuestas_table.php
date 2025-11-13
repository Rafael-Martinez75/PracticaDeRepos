// database/migrations/2025_11_10_165000_create_respuestas_table.php
// (Asegúrate de que este archivo tenga el TIMESTAMP MAYOR)

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       // ✅ CORRECCIÓN: Crea la tabla 'respuestas'
       Schema::create('respuestas', function (Blueprint $table) {
            $table->id();
            
            // ✅ FIX: Sintaxis explícita (BIGINT UNSIGNED) para la clave foránea
            $table->unsignedBigInteger('encuesta_id'); 
            $table->foreign('encuesta_id')
                  ->references('id')
                  ->on('encuestas') // Referencia correcta a la tabla creada anteriormente
                  ->onDelete('cascade');
            
            $table->string('opcion_elegida'); 
            $table->timestamps();
       });
    }

    public function down()
    {
        Schema::dropIfExists('respuestas');
    }
};