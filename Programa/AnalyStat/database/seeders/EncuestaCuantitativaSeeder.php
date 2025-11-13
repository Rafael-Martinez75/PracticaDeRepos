<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EncuestaCuantitativaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // 9 Casos de estudio cuantitativos formales y reales
        // [Título, Descripción, Media (Centro), Desviación (Dispersión), Decimales]
        $casosCuantitativos = [
            // Caso 1: Horas de Trabajo (Media típica de 8h)
            ['Horas de Trabajo Diarias', 'Estudio sobre la jornada laboral promedio. Mayoría en 8 o 9 horas.', 8.5, 1.5, 0], 
            // Caso 2: Gasto Mensual en Ocio (Distribución más dispersa)
            ['Gasto Mensual en Entretenimiento (USD)', 'Análisis de presupuesto en ocio con dispersión media.', 150, 75, 0], 
            // Caso 3: Nivel de Satisfacción (Escala 1-10)
            ['Calificación de Satisfacción del Producto (1 a 10)', 'Satisfacción alta con poca variación.', 8.5, 1.0, 1], 
            // Caso 4: Edad de los Usuarios (Sesgo a un grupo joven)
            ['Edad Promedio de Usuarios del Servicio (Años)', 'Usuarios concentrados entre 18 y 30 años.', 24, 4, 0], 
            // Caso 5: Tiempo de Carga de Aplicación (Datos pequeños con decimales)
            ['Tiempo de Carga de la Aplicación (Segundos)', 'Medición de la velocidad de carga.', 2.8, 0.5, 2], 
            // Caso 6: Número de Visitas a la Web
            ['Número de Visitas Diarias a la Página Web', 'Conteo de tráfico diario con alta variabilidad.', 500, 200, 0], 
            // Caso 7: Horas de Sueño
            ['Horas de Sueño por Noche', 'Distribución de sueño promedio (7-8 horas).', 7.2, 1.0, 1], 
            // Caso 8: Consumo de Agua (Litros)
            ['Consumo Diario de Agua (Litros)', 'Consumo promedio y bajo rango de variación.', 2.5, 0.3, 1],
            // Caso 9: Retraso en Minutos (Minutos)
            ['Minutos de Retraso en la Entrega', 'Datos sesgados hacia 0, pero con algunos valores altos.', 10, 15, 0], 
        ];

        foreach ($casosCuantitativos as $i => $config) {
            $titulo = $config[0];
            $media = $config[2];
            $desviacion = $config[3];
            $decimales = $config[4];

            $encuestaId = DB::table('encuestas')->insertGetId([
                'titulo' => $titulo,
                'descripcion' => $config[1],
                'data_type' => 'quantitative',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 🚀 ACTUALIZADO: Cantidad aleatoria de respuestas (entre 100 y 350)
            $numRespuestas = rand(100, 350); 
            $respuestasArray = [];

            for ($j = 0; $j < $numRespuestas; $j++) {
                // Genera un valor aleatorio siguiendo una distribución normal 
                $valor = $this->generateRandomNormal($media, $desviacion);
                
                // Redondear al número de decimales especificado
                $valor = round($valor, $decimales);
                
                // Asegurar que el valor no sea negativo (Ej: Horas o Edad)
                $valor = max(0, $valor);

                $respuestasArray[] = [
                    'encuesta_id' => $encuestaId,
                    'horas_sueno' => $valor, // Usamos 'horas_sueno' como la columna de dato cuantitativo genérico
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('respuestas_cuantitativas')->insert($respuestasArray);
        }
    }
    
    /**
     * Helper para generar un número aleatorio con distribución normal (Método Box-Muller).
     */
    protected function generateRandomNormal(float $mean, float $stdDev): float
    {
        // Genera dos números aleatorios uniformes (0 a 1)
        $u1 = mt_rand() / mt_getrandmax();
        $u2 = mt_rand() / mt_getrandmax();

        // Aplicar la transformación de Box-Muller
        $z0 = sqrt(-2 * log($u1)) * cos(2 * M_PI * $u2);
        
        // Transformar a la media y desviación estándar deseadas
        return $z0 * $stdDev + $mean;
    }
}