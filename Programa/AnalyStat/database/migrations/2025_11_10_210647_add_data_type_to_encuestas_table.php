<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('encuestas', function (Blueprint $table) {
            // Añade el campo 'data_type' después de 'titulo'. 
            // Puede ser 'categorical' (cualitativo) o 'quantitative' (cuantitativo).
            $table->string('data_type')->default('categorical')->after('titulo');
        });
    }

    public function down(): void
    {
        Schema::table('encuestas', function (Blueprint $table) {
            $table->dropColumn('data_type');
        });
    }
};