<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class AnalisisController extends Controller
{
    public function mostrarResultados()
    {
        // 1. Definir variables y valores por defecto (FIX inicial)
        $encuestaId = 1; 
        $tituloEncuesta = 'Preferencia de Actividades de Fin de Semana';
        $error = null;
        $datosAnalisis = [
            'resultados_tabla' => [], // <-- ESTA CLAVE DEBE EXISTIR SIEMPRE
            'moda' => 'N/A',
            'total' => 0,
            'decision_simulada' => 'Error al obtener datos'
        ];

        // Intenta obtener el título real de la DB, usando el valor por defecto si falla.
        $tituloEncuesta = DB::table('encuestas')->where('id', $encuestaId)->value('titulo') ?? $tituloEncuesta;

        // 2. EXTRAER y CODIFICAR los datos de la DB
        $respuestasDB = DB::table('respuestas')
                            ->where('encuesta_id', $encuestaId)
                            ->pluck('opcion_elegida')
                            ->toArray();

        $respuestasJson = json_encode($respuestasDB);

        // 3. Ejecutar el script de Python
        $pythonScriptPath = base_path('scripts/analisis.py'); 
        
        // ✅ SOLUCIÓN FINAL: Pasamos la ruta limpia SIN comillas dobles.
// El componente Process de Symfony es lo suficientemente inteligente para envolver 
// automáticamente esta ruta con espacios en comillas al ejecutar el comando.
$pythonExecutablePath = 'C:\Users\Josué Castillo\AppData\Local\Programs\Python\Python314\python.exe'; 
        
$process = new Process([$pythonExecutablePath, $pythonScriptPath, $respuestasJson]);
        $process->run();

        // 4. Manejar la salida y posibles errores
        if (!$process->isSuccessful()) {
             $error = 'Error al ejecutar análisis de Python. Detalles: ' . $process->getErrorOutput();
        } else {
            $outputJson = $process->getOutput();
            $decodedData = json_decode($outputJson, true); // Decodificamos la salida
            
            // ✅ FIX CRÍTICO: Fusionamos los datos decodificados con los datos por defecto.
            // Si $decodedData no tiene 'resultados_tabla', $datosAnalisis usará el valor vacío por defecto, 
            // evitando el error.
            if (is_array($decodedData) && !empty($decodedData)) {
                $datosAnalisis = array_merge($datosAnalisis, $decodedData);
            } else {
                // Si la salida fue JSON inválido o vacío, reportamos un error específico.
                $error = 'La salida de Python no fue un JSON válido o fue vacía. Salida: ' . $outputJson;
            }
        }

        // 5. Devolver la vista (ahora la clave 'resultados_tabla' siempre está definida)
        return view('dashboard', [
            'analisis' => $datosAnalisis,
            'titulo_encuesta' => $tituloEncuesta,
            // 👈 Ahora esta línea es segura porque la clave siempre existe en $datosAnalisis
            'datos_chart_json' => json_encode($datosAnalisis['resultados_tabla']), 
            'decision_simulada' => $datosAnalisis['decision_simulada'],
            'error' => $error
        ]);
    }
}