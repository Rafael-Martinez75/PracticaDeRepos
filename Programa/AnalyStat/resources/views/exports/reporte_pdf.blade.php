{{-- resources/views/exports/reporte_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reporte: {{ $titulo ?? 'Análisis Estadístico' }}</title>
    
    {{-- BLOQUE DE ESTILOS CSS PARA DOMPDF --}}
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            font-size: 10px; 
            margin: 0; 
            padding: 20px;
        }
        h1, h2, h3 { 
            color: #2c3e50; 
            font-family: 'Arial', sans-serif; 
            margin-top: 20px; 
        }
        h1 { 
            font-size: 18px; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 5px; 
        }
        h3 { 
            font-size: 14px; 
            color: #34495e; 
            margin-top: 15px; 
        }
        /* Estilos generales de la tabla de resumen */
        .summary-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px; 
            font-size: 10px;
        }
        .summary-table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        .moda-result { 
            color: #2ecc71; 
            font-weight: bold; 
        }
        .decision-result { 
            color: #3498db; 
            font-weight: bold; 
        }
        /* Estilos para la tabla de frecuencias (tableHTML) */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
        }
        .data-table thead th {
            background-color: #34495e;
            color: white;
            font-weight: bold;
        }
        .data-table tfoot td {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .chart-container { 
            text-align: center; 
            margin-top: 25px; 
        }
        /* CLAVE para Base64: Asegúrate de que la URL de datos sea interpretada correctamente */
        .chart-container img {
            max-width: 90%; 
            height: auto; 
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

    <h1>Reporte Analítico: {{ $titulo ?? 'N/A' }}</h1>

    <h3>1. Resumen Estadístico</h3>
    <table class="summary-table">
        <tr><td style="width: 50%;">Total de Respuestas Analizadas:</td><td><strong>{{ $total ?? 'N/A' }}</strong></td></tr>
        <tr><td>La Moda (valor más común) es:</td><td class="moda-result">{{ $moda ?? 'N/A' }}</td></tr>
        <tr><td>La Media (Promedio) es:</td><td>{{ $media ?? 'N/A' }}</td></tr>
        <tr><td>El Rango (dispersión) es:</td><td>{{ $rango ?? 'N/A' }}</td></tr>
        <tr><td>Decisión Simulada (próximo valor probable):</td><td class="decision-result">{{ $simulacion ?? 'N/A' }}</td></tr>
        <tr><td>Probabilidad de elegir la Moda:</td><td class="moda-result">{{ $probModa ?? 'N/A' }}</td></tr>
    </table>

    <h3>2. Tabla de Frecuencias y Distribución</h3>
    {{-- 🚨 IMPORTANTE: Se inyecta la tabla HTML tal como viene del frontend --}}
    {!! $tableHTML ?? '<p>Sin datos de tabla disponibles.</p>' !!}

    <h3>3. Gráfico de Distribución</h3>
    @if ($chartImage)
        <div class="chart-container">
            {{-- La imagen Base64 del gráfico. DomPDF necesita esta estructura para Base64 --}}
            <img src="{{ $chartImage }}" alt="Gráfico de Distribución del Reporte">
        </div>
    @else
        <p>No se pudo incluir la imagen del gráfico.</p>
    @endif

</body>
</html>