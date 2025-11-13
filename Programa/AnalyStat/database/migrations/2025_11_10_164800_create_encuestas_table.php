// database/migrations/2025_11_10_164800_create_encuestas_table.php
// (Asegúrate de que este archivo tenga el TIMESTAMP MENOR)

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // ✅ CORRECCIÓN: Crea la tabla 'encuestas'
        Schema::create('encuestas', function (Blueprint $table) {
            $table->id(); // La clave primaria a la que se enlaza
            $table->string('titulo'); 
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('encuestas');
    }
};