{{-- resources/views/exports/reporte_html.blade.php --}}
<div>
    {{-- Título --}}
    <h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; font-family: Arial, sans-serif;">
        Reporte Analítico: {{ $titulo ?? 'N/A' }}
    </h2>

    {{-- 1. Resumen Estadístico --}}
    <h3 style="color: #34495e; font-family: Arial, sans-serif; margin-top: 20px;">1. Resumen Estadístico</h3>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; border: 1px solid #ddd;">
        <tr><td style="padding: 8px; border: 1px solid #ddd; width: 50%;">Total de Respuestas Analizadas:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">{{ $total ?? 'N/A' }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;">La Moda (valor más común) es:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #2ecc71;">{{ $moda ?? 'N/A' }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;">La Media (Promedio) es:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">{{ $media ?? 'N/A' }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;">Rango:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">{{ $rango ?? 'N/A' }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;">Decisión Simulada:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #3498db;">{{ $simulacion ?? 'N/A' }}</td></tr>
        <tr><td style="padding: 8px; border: 1px solid #ddd;">Probabilidad de elegir la Moda:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #2ecc71;">{{ $probModa ?? 'N/A' }}</td></tr>
    </table>

    {{-- 2. Tabla de Frecuencias --}}
    <h3 style="color: #34495e; font-family: Arial, sans-serif;">2. Tabla de Frecuencias</h3>
    {{-- Se inyecta la tabla HTML capturada desde el frontend. --}}
    {!! $tableHTML ?? '<p>Sin datos de tabla disponibles.</p>' !!}

    {{-- 3. Gráfico de Distribución --}}
    <h3 style="color: #34495e; font-family: Arial, sans-serif; margin-top: 30px;">3. Gráfico de Distribución</h3>
    @if ($chartImage)
        <div style="text-align: center; margin-top: 20px;">
            {{-- La imagen Base64 del gráfico (se mostrará directamente en el navegador) --}}
            <img src="{{ $chartImage }}" alt="Gráfico de Distribución" style="max-width: 90%; height: auto; border: 1px solid #ccc; padding: 10px; border-radius: 8px;">
        </div>
    @else
        <p>No se pudo incluir la imagen del gráfico.</p>
    @endif
</div>