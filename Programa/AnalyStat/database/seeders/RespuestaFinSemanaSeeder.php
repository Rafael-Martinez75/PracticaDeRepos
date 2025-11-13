<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RespuestaFinSemanaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 20 respuestas simuladas a "¿Cómo prefieren pasar el fin de semana?"
        $respuestasSimuladas = [
            'Descansar', 'Salir con amigos', 'Ver películas', 'Descansar', 
            'Practicar deporte', 'Salir con amigos', 'Usar redes sociales', 'Descansar',
            'Ver películas', 'Salir con amigos', 'Descansar', 'Practicar deporte',
            'Descansar', 'Asistir a actividades religiosas', 'Ver películas', 
            'Salir con amigos', 'Descansar', 'Ver películas', 'Usar redes sociales',
            'Descansar'
        ];

        $datos = [];
        // Asumimos que la primera encuesta insertada (la de fin de semana) tiene el ID 1
        foreach ($respuestasSimuladas as $respuesta) {
            $datos[] = [
                'encuesta_id' => 1, // 👈 Clave Foránea Requerida
                'opcion_elegida' => $respuesta
            ];
        }

        // Inserta todos los datos de una sola vez
        DB::table('respuestas')->insert($datos);
    }
}