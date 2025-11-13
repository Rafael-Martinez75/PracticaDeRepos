<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; // Para XLSX
use Barryvdh\DomPDF\Facade\Pdf; // Para PDF
use App\Exports\ReporteAnalisisExport; // Clase de exportación

class ExportController extends Controller
{
    /**
     * Procesa la solicitud POST para exportar datos del reporte.
     */
    public function exportReporte(Request $request)
    {
        // 1. Decodificar y estructurar los datos enviados desde el dashboard.blade.php
        $data = json_decode($request->input('data'), true);
        $format = $data['format'] ?? 'pdf';

        // CLAVE: Se intenta obtener los datos de la tabla de frecuencias del frontend.
        // Si no se envían, se usa un array vacío.
        $datos_reales_de_la_tabla = $data['resultados_tabla_raw'] ?? []; 
        
        // Estructura de datos limpia y mapeada para todas las exportaciones
        $reporteData = [
            'titulo' => $data['titulo'] ?? '',
            'total' => $data['total'] ?? '0',
            'moda' => $data['moda'] ?? 'N/A',
            'media' => $data['media'] ?? 'N/A',
            'rango' => $data['rango'] ?? 'N/A',
            'simulacion' => $data['simulacion'] ?? 'N/A',
            'probModa' => $data['probModa'] ?? 'N/A',
            
            // Datos para PDF/HTML:
            'tableHTML' => $data['tableHTML'] ?? '',
            'chartImage' => $data['chartImage'] ?? null,

            // Datos para XLSX:
            'resultados_tabla' => $datos_reales_de_la_tabla, // CLAVE para la exportación a Excel
        ];
        
        $filename = 'reporte_analisis_' . now()->format('Ymd_His');

        switch ($format) {
            case 'pdf':
                try {
                    $pdf = Pdf::loadView('exports.reporte_pdf', $reporteData);
                    return $pdf->download("{$filename}.pdf");
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Error al generar PDF.', 'details' => $e->getMessage()], 500);
                }

            case 'xlsx':
                try {
                    // Usa la clase ReporteAnalisisExport con los datos reales de la tabla
                    return Excel::download(new ReporteAnalisisExport($reporteData), "{$filename}.xlsx");
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Error al generar XLSX.', 'details' => $e->getMessage()], 500);
                }

            case 'html':
                $htmlContent = view('exports.reporte_html', $reporteData)->render(); 
                $styledHtml = $this->wrapHtmlWithStyles($htmlContent);

                return response($styledHtml)
                    ->header('Content-Type', 'text/html')
                    ->header('Content-Disposition', "attachment; filename=\"{$filename}.html\"");
            
            default:
                return response()->json(['error' => 'Formato de exportación no soportado.'], 400);
        }
    }
    
    /**
     * Helper para envolver el HTML del reporte con estilos CSS incrustados para la descarga HTML.
     */
    private function wrapHtmlWithStyles($content)
    {
        $css = '
            body { font-family: Arial, sans-serif; margin: 20px; color: #34495e; }
            h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; }
            h3 { color: #34495e; margin-top: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            table td, table th { border: 1px solid #ddd; padding: 10px; text-align: left; }
            table th { background-color: #f0f0f0; }
            img { max-width: 100%; height: auto; display: block; margin: 15px auto; border: 1px solid #ccc; }
        ';

        return "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <title>Reporte Analítico Exportado</title>
                <style>{$css}</style>
            </head>
            <body>
                {$content}
            </body>
            </html>
        ";
    }
}