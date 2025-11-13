<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ReporteAnalisisExport implements 
    FromCollection, 
    WithHeadings, // Requerida para generar headings()
    ShouldAutoSize,
    WithTitle,    // Requerida para generar title()
    WithEvents
{
    protected $data;
    
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Mapea los datos del reporte a una colección para la hoja de cálculo.
     */
    public function collection()
    {
        // --- 1. DATOS DEL RESUMEN (Fila 1 a 9) ---
        $resumen = [
            ['RESUMEN ESTADÍSTICO'], // Fila 1 (Título)
            ['Métrica', 'Valor'],    // Fila 2 (Encabezados)
            ['Encuesta Analizada', $this->data['titulo'] ?? 'N/A'], // Fila 3
            ['Total de Respuestas', $this->data['total'] ?? 'N/A'], // Fila 4
            ['Moda', $this->data['moda'] ?? 'N/A'], // Fila 5
            ['Media', $this->data['media'] ?? 'N/A'], // Fila 6
            ['Rango', $this->data['rango'] ?? 'N/A'], // Fila 7
            ['Decisión Simulada', $this->data['simulacion'] ?? 'N/A'], // Fila 8
            ['Probabilidad de Moda', $this->data['probModa'] ?? 'N/A'], // Fila 9
        ];
        
        // --- 2. SEPARACIÓN Y TÍTULO DE TABLA (Fila 10 a 13) ---
        $frecuencias_inicio = [
            [''], // Fila 10
            [''], // Fila 11
            ['TABLA DE FRECUENCIAS'], // Fila 12 (Título)
            ['Opción', 'Frecuencia', 'Porcentaje (%)'], // Fila 13 (Encabezados)
        ];

        // --- 3. DATOS DE LA TABLA REALES (Mapeo) ---
        // CLAVE: Usa los datos reales de la tabla pasados por el controlador.
        $datos_reales = $this->data['resultados_tabla'] ?? []; 
        
        $tableData = collect($datos_reales)->map(function ($item) {
            // Asegúrate que estas claves ('opcion', 'frecuencia', 'porcentaje') 
            // coincidan con las claves reales de tu array de datos.
            return [
                $item['opcion'] ?? '',
                $item['frecuencia'] ?? 0,
                $item['porcentaje'] ?? '0.0%',
            ];
        })->toArray();

        // Une el resumen, los encabezados de la tabla y los datos reales
        return new Collection(array_merge($resumen, $frecuencias_inicio, $tableData));
    }


    /**
     * Implementación requerida por WithHeadings.
     * Devolvemos un array vacío para mantener la estructura personalizada.
     */
    public function headings(): array
    {
        return []; 
    }

    /**
     * Implementación requerida por WithTitle.
     */
    public function title(): string
    {
        return 'Reporte Análisis SVC';
    }


    /**
     * Define los estilos y formatos después de que la hoja ha sido cargada.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // --- 1. CONFIGURACIÓN GENERAL ---
                $sheet->getDefaultRowDimension()->setRowHeight(18);
                $sheet->getStyle('A:C')->getFont()->setName('Arial');
                $sheet->getStyle('A:C')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A:C')->getAlignment()->setWrapText(true);
                
                // --- 2. ESTILOS DE TÍTULOS DE SECCIÓN (A1 y A12) ---
                $sheet->getStyle('A1:C1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FFFFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF2C3E50']], 
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->mergeCells('A1:C1');

                $sheet->getStyle('A12:C12')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FFFFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FF2C3E50']], 
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->mergeCells('A12:C12');

                // --- 3. ESTILOS DE ENCABEZADOS Y BORDES DEL RESUMEN (Filas 2-9) ---
                $sheet->getStyle('A2:B2')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FF34495E']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFE9ECEF']], 
                ]);
                $sheet->getStyle('A2:B9')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFD3D3D3'));

                // --- 4. DESTACAR VALORES CLAVE EN EL RESUMEN ---
                $sheet->getStyle('B4')->getFont()->setBold(true)->setSize(11); // Total
                $sheet->getStyle('B5')->applyFromArray([ 'font' => ['bold' => true, 'color' => ['argb' => 'FF2ECC71'], 'size' => 11] ]); // Moda
                $sheet->getStyle('B8')->applyFromArray([ 'font' => ['bold' => true, 'color' => ['argb' => 'FF3498DB'], 'size' => 11] ]); // Decisión Simulada
                $sheet->getStyle('B9')->getFont()->setBold(true)->setSize(11); // Probabilidad

                // --- 5. ESTILOS DE TABLA DE FRECUENCIAS (Fila 13 en adelante) ---
                // Encabezados de la Tabla de Frecuencias (Fila 13)
                $sheet->getStyle('A13:C13')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => 'FF34495E']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFD7E4BC']], 
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
                ]);

                // Asume la última fila de datos (ajusta si es necesario)
                // Se debe calcular dinámicamente: 14 (inicio de datos) + count($tableData) - 1
                $countTableData = count($this->data['resultados_tabla'] ?? []);
                $lastDataRow = 13 + $countTableData; 

                // Bordes del cuerpo de la tabla
                $sheet->getStyle("A14:C{$lastDataRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFD3D3D3'));
                
                // Alternar colores de filas
                for ($i = 14; $i <= $lastDataRow; $i++) {
                    if ($i % 2 != 0) { 
                        $sheet->getStyle("A{$i}:C{$i}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF0F0F0');
                    }
                }
                
                // --- 6. Autoajuste de Columnas ---
                $sheet->getColumnDimension('A')->setAutoSize(true);
                $sheet->getColumnDimension('B')->setAutoSize(true);
                $sheet->getColumnDimension('C')->setAutoSize(true);
            },
        ];
    }
}