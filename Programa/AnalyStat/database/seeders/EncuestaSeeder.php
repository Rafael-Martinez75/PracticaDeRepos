<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EncuestaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Inserta el registro de la encuesta de fin de semana
        // El ID de este registro será AUTOMÁTICAMENTE 1
        DB::table('encuestas')->insert([
            'titulo' => 'Preferencia de Actividades de Fin de Semana',
            'descripcion' => 'Análisis de gustos y decisiones cotidianas.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}