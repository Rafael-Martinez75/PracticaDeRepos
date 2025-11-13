<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EncuestaCualitativaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // 9 Casos de estudio cualitativos formales y reales
        $casosCualitativos = [
            // Caso 1: Videojuegos (Sesgo a los más populares)
            [
                'titulo' => 'Análisis de Preferencias de Videojuegos',
                'opciones' => ['Minecraft', 'Roblox', 'Fortnite', 'GTA V', 'Otro'],
                'distribucion' => ['Minecraft' => 30, 'Roblox' => 20, 'Fortnite' => 35, 'GTA V' => 10, 'Otro' => 5], // Moda en Fortnite
            ],
            // Caso 2: Bebida Mañanera (Sesgo a café)
            [
                'titulo' => 'Consumo de Bebidas Matutinas',
                'opciones' => ['Café', 'Té', 'Jugo de Frutas', 'Agua', 'Leche'],
                'distribucion' => ['Café' => 60, 'Té' => 15, 'Jugo de Frutas' => 15, 'Agua' => 5, 'Leche' => 5], // Moda fuerte en Café
            ],
            // Caso 3: Transporte Urbano (Bimodal entre coche y bus)
            [
                'titulo' => 'Medio de Transporte Predominante',
                'opciones' => ['Coche Particular', 'Transporte Público (Bus)', 'Metro/Tren', 'Bicicleta', 'Caminando'],
                'distribucion' => ['Coche Particular' => 40, 'Transporte Público (Bus)' => 35, 'Metro/Tren' => 15, 'Bicicleta' => 5, 'Caminando' => 5], 
            ],
            // Caso 4: Herramienta de Comunicación Laboral (Sesgo a Email/Slack)
            [
                'titulo' => 'Herramienta de Comunicación Preferida en el Trabajo',
                'opciones' => ['Email', 'Slack/Teams', 'Reunión Presencial', 'Llamada Telefónica'],
                'distribucion' => ['Email' => 30, 'Slack/Teams' => 40, 'Reunión Presencial' => 20, 'Llamada Telefónica' => 10], // Moda en Slack/Teams
            ],
            // Caso 5: Red Social más Usada (Uniforme)
            [
                'titulo' => 'Uso Principal de Redes Sociales',
                'opciones' => ['Facebook', 'Instagram', 'TikTok', 'X (Twitter)', 'LinkedIn'],
                'distribucion' => ['Facebook' => 10, 'Instagram' => 30, 'TikTok' => 30, 'X (Twitter)' => 15, 'LinkedIn' => 15], // Bimodal en Instagram/TikTok
            ],
            // Caso 6: Evaluación de Servicio (Sesgo a Positivo)
            [
                'titulo' => 'Nivel de Satisfacción con el Servicio al Cliente',
                'opciones' => ['Muy Satisfecho', 'Satisfecho', 'Neutral', 'Insatisfecho', 'Muy Insatisfecho'],
                'distribucion' => ['Muy Satisfecho' => 45, 'Satisfecho' => 35, 'Neutral' => 10, 'Insatisfecho' => 5, 'Muy Insatisfecho' => 5], 
            ],
            // Caso 7: Consumo de Noticias (Sesgo a Digital)
            [
                'titulo' => 'Fuente Principal para Consumir Noticias',
                'opciones' => ['Periódico Digital', 'Televisión', 'Redes Sociales', 'Radio', 'Periódico Impreso'],
                'distribucion' => ['Periódico Digital' => 40, 'Televisión' => 25, 'Redes Sociales' => 25, 'Radio' => 5, 'Periódico Impreso' => 5], 
            ],
            // Caso 8: Tipo de Comida Favorita (Uniforme, alta variedad)
            [
                'titulo' => 'Preferencia de Tipo de Comida Internacional',
                'opciones' => ['Italiana', 'Mexicana', 'Asiática', 'Mediterránea', 'Otras'],
                'distribucion' => ['Italiana' => 25, 'Mexicana' => 25, 'Asiática' => 30, 'Mediterránea' => 10, 'Otras' => 10], 
            ],
            // Caso 9: Método de Pago (Sesgo a Tarjeta/Móvil)
            [
                'titulo' => 'Método de Pago Preferido para Compras en Línea',
                'opciones' => ['Tarjeta de Crédito', 'PayPal/Móvil', 'Transferencia Bancaria', 'Efectivo contra Entrega'],
                'distribucion' => ['Tarjeta de Crédito' => 40, 'PayPal/Móvil' => 45, 'Transferencia Bancaria' => 10, 'Efectivo contra Entrega' => 5], 
            ],
        ];

        foreach ($casosCualitativos as $i => $caso) {
            $encuestaId = DB::table('encuestas')->insertGetId([
                'titulo' => $caso['titulo'],
                'descripcion' => "Análisis de preferencias cualitativas del caso: " . $caso['titulo'],
                'data_type' => 'categorical',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 🚀 ACTUALIZADO: Cantidad aleatoria de respuestas (entre 80 y 250)
            $numRespuestas = rand(80, 250); 
            $respuestasArray = [];

            // Preparar la distribución para la función weightedRandom
            $weightedValues = [];
            foreach ($caso['opciones'] as $opcion) {
                // Usa el valor del array de distribución si existe, si no, usa un 0
                $weightedValues[$opcion] = $caso['distribucion'][$opcion] ?? 0;
            }

            for ($j = 0; $j < $numRespuestas; $j++) {
                $opcionElegida = $this->weightedRandom($weightedValues);

                $respuestasArray[] = [
                    'encuesta_id' => $encuestaId,
                    'opcion_elegida' => $opcionElegida,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('respuestas')->insert($respuestasArray);
        }
    }

    /**
     * Helper para seleccionar un valor basado en su peso/probabilidad.
     */
    protected function weightedRandom(array $weightedValues): string
    {
        $sum = array_sum($weightedValues);
        if ($sum === 0) return array_keys($weightedValues)[0] ?? 'N/A'; // Fallback

        $rand = rand(1, $sum);
        $current = 0;
        foreach ($weightedValues as $key => $weight) {
            $current += $weight;
            if ($rand <= $current) {
                return $key;
            }
        }
        return array_keys($weightedValues)[0] ?? 'N/A'; // Fallback
    }
}