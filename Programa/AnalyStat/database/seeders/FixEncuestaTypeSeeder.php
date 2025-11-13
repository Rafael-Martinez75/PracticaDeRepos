<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixEncuestaTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Corregir la Encuesta ID 1 (Categórica)
        // Por defecto ya tiene 'categorical', pero lo aseguramos.
        DB::table('encuestas')->where('id', 1)->update([
            'data_type' => 'categorical'
        ]);

        // 2. Corregir la Encuesta ID 2 (Cuantitativa/Horas de Sueño)
        // Esta es la corrección clave que evita Tinker.
        DB::table('encuestas')->where('id', 2)->update([
            'data_type' => 'quantitative'
        ]);

        $this->command->info('✅ Tipos de dato de encuestas 1 y 2 corregidos exitosamente.');
    }
}