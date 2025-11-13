<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('respuestas_cuantitativas', function (Blueprint $table) {
            $table->id();
            // Clave foránea que apunta a la encuesta
            $table->foreignId('encuesta_id')->constrained('encuestas'); 
            // Columna que almacena el valor numérico
            $table->integer('horas_sueno'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas_cuantitativas');
    }
};