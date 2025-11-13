<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class AnalisisGeneralController extends Controller
{
    /**
     * Define y ejecuta el análisis de Python según el ID y el data_type de la encuesta.
     * Retorna un array con todos los datos o un error.
     */
    protected function runAnalysis($encuestaId)
    {
        // 1. Obtener la configuración de la encuesta
        $encuesta = DB::table('encuestas')->where('id', $encuestaId)->first();

        if (!$encuesta) {
            return [
                'error' => 'Encuesta no encontrada. Verifique el ID en la URL.',
                'analisis' => ['total' => 0, 'resultados_tabla' => []], // CLAVE: Añadida 'resultados_tabla'
                'titulo_encuesta' => 'ERROR',
                'decision_simulada' => 'N/A',
                'is_categorical' => false,
                'datos_chart_json' => [],
            ];
        }
        
        $dataType = $encuesta->data_type ?? 'categorical'; 

        // 2. Definir la configuración basada en el tipo de dato
        $tableName = '';
        $columnName = '';
        $scriptName = '';
        $isCategorical = false;

        if ($dataType == 'categorical') {
            $tableName = 'respuestas';
            $columnName = 'opcion_elegida';
            $scriptName = 'analisis.py';
            $isCategorical = true;
        } elseif ($dataType == 'quantitative') {
            $tableName = 'respuestas_cuantitativas'; 
            $columnName = 'horas_sueno';
            $scriptName = 'analisis_cuantitativo.py';
            $isCategorical = false;
        } else {
            return [
                'error' => 'Tipo de dato no soportado: ' . $dataType,
                'analisis' => ['total' => 0, 'resultados_tabla' => []], // CLAVE: Añadida 'resultados_tabla'
                'titulo_encuesta' => $encuesta->titulo,
                'decision_simulada' => 'N/A',
                'is_categorical' => false,
                'datos_chart_json' => [],
            ];
        }

        // 3. Obtener los datos de la DB
        $respuestasDB = DB::table($tableName)
                            ->where('encuesta_id', $encuestaId)
                            ->pluck($columnName)
                            ->toArray();

        // Codificar los datos de la DB a formato JSON para Python
        $respuestasJson = json_encode($respuestasDB);
        
        // 4. Configurar y ejecutar el proceso de Python
        $pythonExecutablePath = 'C:\Users\Josué Castillo\AppData\Local\Programs\Python\Python314\python.exe'; 
        $pythonScriptPath = base_path("scripts/{$scriptName}"); 

        $process = new Process([$pythonExecutablePath, $pythonScriptPath, $respuestasJson]);
        $process->setTimeout(60); 

        try {
            $process->run();

            if (!$process->isSuccessful()) {
                return [
                    'error' => 'Error de Python: Proceso fallido. Verifique log de error de Python: ' . $process->getErrorOutput(),
                    'output_raw' => $process->getOutput(),
                    'analisis' => ['total' => 0, 'resultados_tabla' => []], // CLAVE: Añadida 'resultados_tabla'
                    'titulo_encuesta' => 'ERROR DE PYTHON ID: ' . $encuestaId,
                    'decision_simulada' => 'N/A',
                    'is_categorical' => $isCategorical,
                    'datos_chart_json' => [],
                ];
            }
            
            // Obtener y decodificar la salida de JSON de Python
            $output = $process->getOutput();
            $analisis = json_decode($output, true) ?? []; // Decodificación segura

            // 🚀 CORRECCIÓN CLAVE 1: Inicializar 'resultados_tabla' si no existe en el resultado de Python
            if (!isset($analisis['resultados_tabla'])) {
                $analisis['resultados_tabla'] = [];
            }
            
            // Si la decodificación JSON falla (Python no devolvió JSON válido)
            if (json_last_error() !== JSON_ERROR_NONE) {
                return [
                    'error' => 'El script de Python no devolvió JSON válido. Salida: ' . $output,
                    'analisis' => ['total' => 0, 'resultados_tabla' => []], // CLAVE: Añadida 'resultados_tabla'
                    'titulo_encuesta' => 'ERROR DE JSON ID: ' . $encuestaId,
                    'decision_simulada' => 'N/A',
                    'is_categorical' => $isCategorical,
                    'datos_chart_json' => [],
                ];
            }

        } catch (\Exception $e) {
            return [
                'error' => 'Error fatal de PHP al ejecutar Python: ' . $e->getMessage(),
                'analisis' => ['total' => 0, 'resultados_tabla' => []], // CLAVE: Añadida 'resultados_tabla'
                'titulo_encuesta' => 'ERROR FATAL ID: ' . $encuestaId,
                'decision_simulada' => 'N/A',
                'is_categorical' => $isCategorical,
                'datos_chart_json' => [],
            ];
        }
        
        // 5. Formatear la salida final para la vista/API
$datos_chart = $analisis['resultados_tabla']; 

return [
    'analisis' => $analisis,
    'titulo_encuesta' => $encuesta->titulo,
    'decision_simulada' => $analisis['decision_simulada'] ?? 'N/A',
    'is_categorical' => $isCategorical,
    // 🚀 CORRECCIÓN CLAVE EN EL CONTROLADOR: Convertir el array a JSON string aquí
    'datos_chart_json' => json_encode($datos_chart), 
    'error' => null,
];
    }
    // ------------------------------------------------------------------
    // Métodos Públicos
    // ------------------------------------------------------------------

   public function mostrarResultados($encuestaId)
{
    // 1. Obtener todas las encuestas disponibles (Necesario para el combobox)
    $encuestasDisponibles = DB::table('encuestas')
                                ->select('id', 'titulo') // Selecciona ID y Título
                                ->orderBy('id')
                                ->get(); // Obtiene todos los registros

    $data = $this->runAnalysis($encuestaId);
    
    // 2. Variables esenciales que la vista necesita SIEMPRE
    $data['encuestasDisponibles'] = $encuestasDisponibles; // 🚀 Esto es lo que alimenta el combobox
    $data['encuestaId'] = $encuestaId; 

    // ... (restante del código para manejar errores y retornar la vista) ...

    return view('dashboard', $data);
}
    
    /**
     * Método que devuelve solo los datos en formato JSON para peticiones AJAX.
     */
    public function getJsonData($encuestaId)
    {
        $analisisData = $this->runAnalysis($encuestaId);
        
        // 🚀 Nota: Aquí NO hacemos json_encode, ya que response()->json() lo hace automáticamente.
        return response()->json($analisisData);
    }
}