<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RespuestaHorasSuenoSeeder extends Seeder
{
    /**
     * Inserta la encuesta de Horas de Sueño y sus respuestas numéricas.
     */
    public function run()
    {
        $encuestaId = 2; 

        // 1. CREAR O VERIFICAR LA ENCUESTA (ID = 2)
        // Aseguramos que la encuesta exista antes de insertar las respuestas.
        // Si ya existe, no hace nada.
        $encuestaExiste = DB::table('encuestas')->where('id', $encuestaId)->exists();
        if (!$encuestaExiste) {
            DB::table('encuestas')->insert([
                'id' => $encuestaId,
                'titulo' => 'Horas de Sueño de Fin de Semana (Datos Cuantitativos)',
                // El campo data_type se corregirá con FixEncuestaTypeSeeder
                'descripcion' => 'Análisis de datos numéricos para demostrar la Media y el Rango.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. INSERTAR LOS DATOS NUMÉRICOS EN LA TABLA CUANTITATIVA
        $horasSueno = [7, 8, 8, 6, 9, 8, 7, 7, 8, 9, 7, 6, 8, 8, 8, 9, 7, 7, 6, 8];

        $respuestas = [];
        foreach ($horasSueno as $hora) {
            $respuestas[] = [
                'encuesta_id' => $encuestaId,
                'horas_sueno' => $hora, // Columna que contiene el dato numérico
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Limpiamos la tabla primero para evitar duplicados si se ejecuta varias veces
        DB::table('respuestas_cuantitativas')->where('encuesta_id', $encuestaId)->delete(); 
        DB::table('respuestas_cuantitativas')->insert($respuestas);
        
        $this->command->info('✅ Datos cuantitativos (Horas de Sueño) insertados exitosamente.');
    }
}