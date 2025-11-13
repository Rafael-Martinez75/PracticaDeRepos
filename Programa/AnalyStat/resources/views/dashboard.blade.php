<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Estadístico - AnalyStat</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    {{-- Fuentes del nuevo diseño --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;600;700&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    
    <style>
        /* Variables CSS del nuevo diseño AnalyStat */
        :root {
            --color-primary-dark: #2c3e50; /* Azul oscuro */
            --color-primary-blue: #3498db; /* Azul medio */
            --color-primary-green: #2ecc71; /* Verde medio */
            --color-gradient-start: #3498db; 
            --color-gradient-end: #2ecc71;   
            --color-text-dark: #34495e; /* Texto principal */
            --color-text-muted: #7f8c8d; /* Gris para descripciones */
            --color-background-soft: #f8f9fa; /* Fondo general más suave */
            --color-surface: #ffffff; /* Fondo de tarjetas */
            --color-accent-highlight: #ffc107; /* Amarillo para el botón Generar */

            /* Colores de Chart.js */
            --chart-color-1: #3498db; 
            --chart-color-2: #2ecc71; 
            --chart-color-3: #f1c40f; 
            --chart-color-4: #e74c3c; 
            --chart-color-5: #9b59b6; 
            --chart-color-6: #1abc9c;
            --chart-color-7: #e67e22;
        }

        body { 
            font-family: 'Roboto', sans-serif; 
            margin: 0; 
            padding: 30px 10px; 
            background-color: var(--color-background-soft); 
            color: var(--color-text-dark);
        }
        
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: var(--color-surface); 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        h1 { 
            font-family: 'Montserrat', sans-serif;
            color: var(--color-primary-dark); 
            font-size: 2.2em; 
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        h2 { 
            font-family: 'Montserrat', sans-serif;
            color: var(--color-primary-blue); 
            font-size: 1.6em; 
            border-bottom: 2px solid var(--color-primary-green); 
            padding-bottom: 8px;
            margin-top: 30px;
            font-weight: 600;
        }
        
        h3 {
            font-family: 'Montserrat', sans-serif;
            color: var(--color-primary-dark);
            font-size: 1.4em;
            margin-top: 0;
            font-weight: 600;
        }

        /* Estilo para el encabezado con el botón de regreso */
        .header-controls {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--color-primary-dark); 
            text-decoration: none; 
            font-weight: 600; 
            padding: 8px 15px; 
            border: 1px solid var(--color-text-muted); 
            border-radius: 8px; 
            transition: all 0.3s;
        }
        .back-link:hover {
            color: var(--color-primary-blue);
            border-color: var(--color-primary-blue);
            background-color: #f0f8ff;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }

        .data-box { 
            padding: 20px; 
            border-radius: 10px; 
            background-color: var(--color-surface);
            border: 1px solid #e9ecef;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .data-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        .data-box p {
            margin: 8px 0;
            color: var(--color-text-dark);
            font-size: 1.05em;
        }

        .data-box strong { 
            font-size: 1.3em; 
            font-weight: 700;
        }

        /* Colores específicos para métricas */
        .moda-result strong {
            color: var(--color-primary-green); /* Verde */
        }

        .decision-result strong {
            color: var(--color-primary-blue); /* Azul */
        }

        .total-result strong {
            color: var(--color-primary-dark);
        }

        /* Estilos de las áreas principales */
        .table-area, .chart-area {
            grid-column: 1 / 3;
            margin-top: 15px;
            padding: 30px;
            background: var(--color-surface);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Estilos de la tabla de frecuencias */
        .data-table {
            width: 100%;
            border-collapse: separate; 
            border-spacing: 0;
            margin-top: 15px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
        }
        
        .data-table thead th {
            background-color: var(--color-primary-dark);
            color: white;
            font-weight: 600;
        }
        
        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .data-table tbody tr:hover {
            background-color: #f0f0f0;
        }
        
        .data-table tfoot td {
            background-color: #e9ecef;
            font-weight: bold;
            border-top: 2px solid var(--color-primary-blue);
        }

        /* Estilo de la explicación (alerta amarilla) */
        .explanation-box {
            background-color: #fefce8; 
            border: 1px solid #ffeb8d;
            color: #8a6d3b;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            grid-column: 1 / 3;
            font-size: 0.95em;
        }
        .explanation-box h4 {
            color: #8a6d3b;
            margin-top: 0;
            font-family: 'Montserrat', sans-serif;
        }
        .explanation-box ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .chart-area {
            min-height: 400px; 
            display: flex;
            flex-direction: column;
        }

        /* Controles de Gráfico */
        .chart-controls {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px;
        }
        .chart-controls select {
            padding: 8px 12px; 
            border-radius: 6px; 
            border: 1px solid #ccc; 
            min-width: 180px;
            font-size: 1em;
            cursor: pointer;
        }

        /* Estilos del botón Generar (más moderno) */
        .generate-control {
            display: flex; 
            align-items: center; 
            margin-bottom: 25px; 
            padding: 15px; 
            border: 1px solid #dee2e6; 
            border-radius: 8px; 
            background-color: var(--color-background-soft);
        }
        #generar-aleatorio-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 25px; 
            background: linear-gradient(to right, var(--color-primary-green), #27ae60);
            color: white; 
            border: none; 
            border-radius: 50px; 
            cursor: pointer; 
            font-weight: bold; 
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        #generar-aleatorio-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            background: linear-gradient(to right, #27ae60, var(--color-primary-green));
        }
        #generar-aleatorio-btn svg {
            color: white;
        }
        .generate-control label {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600; 
            color: var(--color-primary-dark); 
            margin-right: 25px;
        }

        /* Mensaje de Error */
        .error-message {
            color: #721c24; 
            padding: 15px; 
            border: 1px solid #f5c6cb; 
            background: #f8d7da;
            border-radius: 8px;
            font-weight: 600;
        }

        /* --- MODAL DE EXPORTACIÓN (NUEVO Y DRAGGABLE) --- */
        .export-modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fefefe; 
            margin: 5% auto; 
            padding: 20px; 
            border: 1px solid #888; 
            width: 90%; 
            max-width: 900px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            position: relative; /* Necesario para arrastrar */
        }
        .modal-header {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #ddd; 
            padding-bottom: 10px;
            cursor: grab; /* Indica que se puede arrastrar */
        }
        .modal-close {
            color: #aaa; 
            font-size: 28px; 
            font-weight: bold; 
            cursor: pointer;
        }
        #previewContent {
            max-height: 60vh; 
            overflow-y: auto; 
            border: 1px solid #ccc; 
            padding: 15px; 
            border-radius: 5px; 
            background-color: #fff;
        }
        /* Estilos para la tabla dentro de la vista previa */
        #previewContent .data-table {
            width: 100%;
            border-collapse: collapse; /* Cambio a collapse para el preview */
            margin-top: 10px;
            border-radius: 0; /* Eliminar borde radio en preview si no es necesario */
            overflow: visible;
            box-shadow: none;
        }
        #previewContent .data-table th, 
        #previewContent .data-table td {
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #eee; /* Borde más suave en preview */
            font-size: 0.9em;
        }
        #previewContent .data-table thead th {
            background-color: #f0f0f0; /* Color más claro para encabezados en preview */
            color: var(--color-text-dark);
            font-weight: bold;
        }
        #previewContent .data-table tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        #previewContent .data-table tfoot td {
            background-color: #eef; /* Fondo de pie más suave */
            font-weight: bold;
            border-top: 1px solid #ccc;
        }


        @media (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .table-area, .chart-area, .explanation-box {
                grid-column: 1 / 2;
            }
            .generate-control {
                flex-direction: column;
                align-items: flex-start;
            }
            .generate-control label {
                margin-bottom: 15px;
            }
            .chart-controls {
                flex-direction: column;
                align-items: flex-start;
            }
            .chart-controls h3 {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="header-controls">
        <h1>Dashboard Estadístico de Encuestas</h1>
        
        {{-- Enlace de Regreso a la Página de Bienvenida --}}
        <a href="{{ url('/') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Volver a Inicio
        </a>
    </div>
    
    {{-- SELECTOR DE ENCUESTAS REEMPLAZADO POR BOTÓN GENERAR --}}
    <div class="generate-control">
        <label>Análisis de Encuesta Aleatoria:</label>
        <button id="generar-aleatorio-btn">
            {{-- Icono de Dado (SVG) --}}
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                <path d="M7 7h.01"/><path d="M17 7h.01"/><path d="M7 17h.01"/><path d="M17 17h.01"/><path d="M12 12h.01"/>
            </svg>
            Generar Nuevo Análisis
        </button>
    </div>
    
    <h2 id="titulo-encuesta">{{ $titulo_encuesta }}</h2>

    @if (isset($error) && $error)
        <div class="error-message">
            <strong>Error de Sistema:</strong> {{ $error }}
        </div>
    @else
        
        <div class="dashboard-grid">
            
            <div class="data-box">
                <h3>Resumen Estadístico</h3>
                <p>Total de Respuestas Analizadas: <strong id="total-respuestas" class="total-result">{{ $analisis['total'] ?? 0 }}</strong></p>
                <p>La Moda (valor más común) es: <strong id="moda-valor" class="moda-result">{{ $analisis['moda'] ?? 'N/A' }}</strong></p>
                <p>La Media (Promedio) es: <strong id="media-valor">{{ $analisis['media'] ?? 'N/A' }}</strong></p>
                <p>El Rango (dispersión) es: <strong id="rango-valor">{{ $analisis['rango'] ?? 'N/A' }}</strong></p>
            </div>

            <div class="data-box">
                <h3>Simulación Probabilística</h3>
                <p>La Decisión Simulada (próximo valor probable): <strong id="simulacion-valor" class="decision-result">{{ $decision_simulada ?? 'N/A' }}</strong></p>
                
                @php
                    // Búsqueda segura de la probabilidad de la moda
                    $probabilidad_moda = collect($analisis['resultados_tabla'] ?? [])->where('opcion', $analisis['moda'] ?? '')->first();
                @endphp
                <p>Probabilidad de elegir la Moda: <strong id="probabilidad-moda-valor" class="moda-result">{{ $probabilidad_moda['porcentaje'] ?? 'N/A' }}%</strong></p>
                
                <p>Tipo de Datos: 
                    {{-- Usando la sintaxis corregida para variables CSS --}}
                    <strong style="color: {{ $is_categorical ? 'var(--chart-color-4)' : 'var(--chart-color-2)' }}">
                        {{ $is_categorical ? 'CATEGÓRICO' : 'CUANTITATIVO' }}
                    </strong>
                </p>
            </div>
            
            <div class="table-area">
                <h3>Tabla de Frecuencias y Distribución</h3>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Opción</th>
                            <th>Frecuencia (Conteo)</th>
                            <th>Porcentaje (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Contenido llenado por PHP --}}
                        @foreach ($analisis['resultados_tabla'] ?? [] as $resultado)
                            <tr>
                                <td>{{ $resultado['opcion'] }}</td>
                                <td>{{ $resultado['frecuencia'] }}</td>
                                <td>{{ $resultado['porcentaje'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                    {{-- Pie de Tabla con el Total --}}
                    <tfoot>
                        <tr>
                            <td>TOTAL</td>
                            <td>{{ $analisis['total'] ?? 0 }}</td>
                            <td>
                                {{ (isset($analisis['total']) && $analisis['total'] > 0) ? '100%' : 'N/A' }}
                            </td>
                        </tr>
                    </tfoot>
                    
                </table>
            </div>

            <div class="explanation-box" id="explicacion-codificacion" style="display: {{ (isset($is_categorical) && $is_categorical) ? 'block' : 'none' }}">
                <h4>Explicación de Métricas Cuantitativas para Datos Categóricos</h4>
                <p>Dado que las respuestas son **datos cualitativos/categóricos**, la **Media** y el **Rango** no son aplicables directamente. Para fines demostrativos, el programa realiza una **Codificación Numérica** (asignando 1, 2, 3... a cada categoría) y luego calcula:</p>
                <ul>
                    <li>**Media:** El promedio de esos códigos numéricos.</li>
                    <li>**Rango:** La diferencia entre el código numérico más alto y el más bajo.</li>
                </ul>
                <p>En el análisis Cuantitativo, esta caja se oculta, y la Media/Rango se calculan sobre los números reales.</p>
            </div>
            
            <div class="chart-area">
                <div class="chart-controls">
                    <h3>Distribución de Preferencias</h3>
                    
                    <div style="display: flex; align-items: center; gap: 20px;">
                        
                        {{-- Botón Exportar SVC --}}
                        <button id="export-svc-btn" style="padding: 10px 25px; background-color: var(--color-primary-dark); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: background-color 0.3s;">
                            Exportar SVC
                        </button>
                        
                        {{-- Selector de Tipo de Gráfico --}}
                        <div>
                            <label for="chart-type-selector" style="font-weight: 600; color: var(--color-primary-dark); margin-right: 15px;">Tipo de Gráfico:</label>
                            <select id="chart-type-selector">
                                <option value="doughnut" selected>Circular (Dona)</option>
                                <option value="bar">Barras Verticales</option>
                                <option value="horizontalBar">Barras Horizontales</option>
                                <option value="pie">Circular (Pastel)</option>
                                <option value="polarArea">Área Polar</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div style="flex-grow: 1; position: relative; max-width: 600px; margin: 0 auto;"> 
                    <canvas id="miGraficoEstadistico"></canvas>
                </div>
            </div>
        </div>

    @endif
</div>

{{-- MODAL DE EXPORTACIÓN (NUEVO Y DRAGGABLE) --}}
<div id="exportModal" class="export-modal">
    <div id="exportModalContent" class="modal-content">
        
        <div id="exportModalHeader" class="modal-header"> {{-- Añadimos ID para el arrastre --}}
            <h2 style="margin: 0; color: var(--color-primary-dark);">Vista Previa de Exportación SVC</h2>
            <span onclick="closeExportModal()" class="modal-close">&times;</span>
        </div>

        {{-- Controles de Formato --}}
        <div style="margin: 20px 0; padding: 15px; background-color: #f0f8ff; border-radius: 8px;">
            <label style="font-weight: bold; margin-right: 15px;">Seleccionar Formato:</label>
            <select id="export-format" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                <option value="pdf">PDF (Recomendado)</option>
                <option value="xlsx">Excel (.xlsx)</option>
                <option value="html">Reporte Web (.html)</option>
                <option value="docx" disabled>Word (.docx - No Disponible)</option>
            </select>
            <button onclick="triggerExport()" style="padding: 10px 20px; background-color: var(--color-primary-green); color: white; border: none; border-radius: 5px; margin-left: 20px; cursor: pointer;">
                Descargar Reporte
            </button>
        </div>

        {{-- Vista Previa (El contenido se llena con JS) --}}
        <div id="previewContent" style="max-height: 60vh; overflow-y: auto; border: 1px solid #ccc; padding: 15px; border-radius: 5px; background-color: #fff;">
            Cargando vista previa...
        </div>

    </div>
</div>


<script>
    // 🚀 OBTENEMOS TODOS LOS IDS DISPONIBLES EN JS
    const ENQUESTA_IDS = [
        @foreach ($encuestasDisponibles ?? [] as $encuesta)
            {{ $encuesta->id }},
        @endforeach
    ];

    // Variables globales
    const BASE_URL = window.location.protocol + '//' + window.location.host; 
    let myChart = null; 
    let currentChartData = {}; 
    
    // ⚠️ ¡CLAVE! Declaramos esta variable global para almacenar los datos crudos de la tabla.
    let initialData = []; 

    // Colores para Chart.js (basados en AnalyStat)
    const CHART_COLORS = [
        '#3498db', // Azul
        '#2ecc71', // Verde
        '#f1c40f', // Amarillo
        '#e74c3c', // Rojo
        '#9b59b6', // Púrpura
        '#1abc9c', // Turquesa
        '#e67e22', // Naranja
        '#34495e', // Azul oscuro
    ];

    // --------------------------------------------------------------------------------
    // 1. Funciones de Gráficos
    // --------------------------------------------------------------------------------

    /**
     * Función centralizada para crear/actualizar el gráfico
     */
    function createChart(chartType, data, isCategorical) {
        const canvasElement = document.getElementById('miGraficoEstadistico');

        if (!canvasElement) {
            console.error("No se encontró el elemento canvas con ID 'miGraficoEstadistico'.");
            return;
        }

        if (myChart) {
            myChart.destroy(); // Destruye la instancia anterior
        }

        const etiquetas = data.labels;
        const valores = data.values;
        const ctx = canvasElement.getContext('2d');

        const datasetLabel = isCategorical ? 'Porcentaje Relativo (%)' : 'Frecuencia (Conteo)';
        
        const chartData = {
            labels: etiquetas,
            datasets: [{
                label: datasetLabel,
                data: valores,
                backgroundColor: CHART_COLORS.slice(0, etiquetas.length), 
                borderColor: 'rgba(255, 255, 255, 1)',
                borderWidth: 2,
                hoverOffset: 10 
            }]
        };
        
        let options = {
            responsive: true,
            maintainAspectRatio: false, 
            plugins: {
                legend: { 
                    position: 'bottom', 
                    labels: { 
                        padding: 15, 
                        font: { size: 12, family: 'Roboto' } 
                    } 
                },
                tooltip: { 
                    callbacks: { 
                        label: function(t) { 
                            const isPercentageDisplay = isCategorical && (chartType === 'doughnut' || chartType === 'pie' || chartType === 'polarArea');
                            
                            const displayValue = isPercentageDisplay 
                                ? `${t.raw}%` 
                                : t.raw;
                            return `${t.label}: ${displayValue}`; 
                        } 
                    } 
                },
                title: { display: false }
            },
            scales: {
                x: {
                    grid: { display: (chartType !== 'doughnut' && chartType !== 'pie' && chartType !== 'polarArea') },
                    ticks: { font: { family: 'Roboto' } }
                },
                y: {
                    grid: { color: '#f0f0f0' },
                    ticks: { font: { family: 'Roboto' } }
                }
            }
        };

        myChart = new Chart(ctx, { 
            type: (chartType === 'horizontalBar' ? 'bar' : chartType),
            data: chartData,
            options: {
                ...options,
                indexAxis: (chartType === 'horizontalBar' ? 'y' : 'x'),
            }
        });
    }


    // --------------------------------------------------------------------------------
    // 2. Funciones de Exportación (Modal y Descarga)
    // --------------------------------------------------------------------------------

    /**
     * Captura el canvas de Chart.js y devuelve la URL de datos (Base64).
     */
    function getChartImage() {
        if (myChart) {
            return myChart.toBase64Image(); 
        }
        return null;
    }

    /**
     * Abre el modal de exportación y carga la vista previa.
     */
    function openExportModal() {
        const modal = document.getElementById('exportModal');
        const previewContent = document.getElementById('previewContent');
        
        // 1. Obtener datos del dashboard
        const titulo = document.getElementById('titulo-encuesta').innerText;
        const totalRespuestas = document.getElementById('total-respuestas').innerText;
        const moda = document.getElementById('moda-valor').innerText;
        const media = document.getElementById('media-valor').innerText;
        const rango = document.getElementById('rango-valor').innerText;
        const simulacion = document.getElementById('simulacion-valor').innerText;
        const probModa = document.getElementById('probabilidad-moda-valor').innerText;
        const chartImageBase64 = getChartImage();
        const currentChartType = document.getElementById('chart-type-selector').options[document.getElementById('chart-type-selector').selectedIndex].text;

        // 🚨 MUY IMPORTANTE: Clonar la tabla HTML para la vista previa y la exportación
        const originalTable = document.querySelector('.data-table');
        let tableHTML = '';
        
        if (originalTable) {
            // Usamos outerHTML para capturar la tabla completa, incluyendo thead, tbody, tfoot
            tableHTML = originalTable.outerHTML;
        }

        // 2. Construir la vista previa HTML
        let previewHTML = `
            <div style="font-family: 'Roboto', sans-serif; padding: 20px;">
                <h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 5px; font-family: 'Montserrat', sans-serif;">Reporte Analítico: ${titulo}</h2>
                
                <h3 style="color: #34495e; font-family: 'Montserrat', sans-serif;">1. Resumen Estadístico</h3>
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 0.95em; border: 1px solid #ddd;">
                    <tr><td style="padding: 8px; border: 1px solid #ddd; width: 50%;">Total de Respuestas Analizadas:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">${totalRespuestas}</td></tr>
                    <tr><td style="padding: 8px; border: 1px solid #ddd;">Moda:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #2ecc71;">${moda}</td></tr>
                    <tr><td style="padding: 8px; border: 1px solid #ddd;">Media:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">${media}</td></tr>
                    <tr><td style="padding: 8px; border: 1px solid #ddd;">Rango:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">${rango}</td></tr>
                    <tr><td style="padding: 8px; border: 1px solid #ddd;">Decisión Simulada:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold; color: #3498db;">${simulacion}</td></tr>
                    <tr><td style="padding: 8px; border: 1px solid #ddd;">Probabilidad de Moda:</td><td style="padding: 8px; border: 1px solid #ddd; font-weight: bold;">${probModa}</td></tr>
                </table>

                <h3 style="color: #34495e; font-family: 'Montserrat', sans-serif;">2. Tabla de Frecuencias</h3>
                ${tableHTML}
                
                <h3 style="color: #34495e; margin-top: 30px; font-family: 'Montserrat', sans-serif;">3. Gráfico de Distribución (${currentChartType})</h3>
        `;

        if (chartImageBase64) {
            previewHTML += `<div style="text-align: center; margin-top: 20px;">
                                <img src="${chartImageBase64}" style="max-width: 90%; height: auto; border: 1px solid #ccc; padding: 10px; border-radius: 8px;">
                            </div>`;
        } else {
            previewHTML += `<p style="color: #e74c3c;">No se pudo capturar la imagen del gráfico.</p>`;
        }
        
        previewHTML += `</div>`;

        previewContent.innerHTML = previewHTML;
        modal.style.display = 'block';
    }

    /**
     * Cierra el modal.
     */
    function closeExportModal() {
        document.getElementById('exportModal').style.display = 'none';
        // Resetear la posición del modal
        const modalContent = document.getElementById('exportModalContent');
        modalContent.style.left = '';
        modalContent.style.top = '';
        modalContent.style.transform = '';
    }

    /**
     * Función que inicia la descarga (ENVÍA DATOS AL BACKEND)
     * * 🚨 CORRECCIÓN CLAVE: Envía la variable global 'initialData' al backend.
     */
    function triggerExport() {
        const format = document.getElementById('export-format').value;
        const chartImageBase64 = getChartImage();
        
        // Obtener el HTML de la tabla para enviarlo al backend (necesario para PDF/HTML)
        const tableHTML = document.querySelector('.data-table').outerHTML;
        
        // Creamos un formulario temporal para enviar todos los datos por POST al backend
        const form = document.createElement('form');
        form.method = 'POST';
        // RUTA A CONFIGURAR EN routes/web.php
        form.action = '{{ url('/export/reporte') }}'; 
        form.target = '_blank'; // CLAVE para no interrumpir la vista actual

        // Añadir el token CSRF de Laravel
        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = '{{ csrf_token() }}';
        form.appendChild(tokenField);

        // Datos del Reporte
        const reportData = {
            titulo: document.getElementById('titulo-encuesta').innerText,
            total: document.getElementById('total-respuestas').innerText,
            moda: document.getElementById('moda-valor').innerText,
            media: document.getElementById('media-valor').innerText,
            rango: document.getElementById('rango-valor').innerText,
            simulacion: document.getElementById('simulacion-valor').innerText,
            probModa: document.getElementById('probabilidad-moda-valor').innerText,
            tableHTML: tableHTML,
            chartImage: chartImageBase64,
            format: format,
            
            // 🚨 CAMBIO CLAVE: Enviamos los datos crudos de la tabla al controlador
            resultados_tabla_raw: initialData 
        };

        const dataField = document.createElement('input');
        dataField.type = 'hidden';
        dataField.name = 'data';
        dataField.value = JSON.stringify(reportData);
        form.appendChild(dataField);

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);

        // Se cierra el modal después de iniciar la descarga
        closeExportModal(); 
    }

    // --------------------------------------------------------------------------------
    // 3. Funcionalidad de Arrastre (Draggable Modal)
    // --------------------------------------------------------------------------------
    
    function makeModalDraggable() {
        const modalContent = document.getElementById('exportModalContent');
        const modalHeader = document.getElementById('exportModalHeader');
        let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;

        if (modalHeader) {
            modalHeader.onmousedown = dragMouseDown;
        }

        function dragMouseDown(e) {
            e = e || window.event;
            e.preventDefault();
            // Obtener la posición inicial del cursor
            pos3 = e.clientX;
            pos4 = e.clientY;
            document.onmouseup = closeDragElement;
            // Llamar a la función cada vez que el cursor se mueva
            document.onmousemove = elementDrag;

            // Cambiar el cursor del encabezado a "grabbing" mientras se arrastra
            modalHeader.style.cursor = 'grabbing';
            // Cambiar la posición del contenido del modal a 'fixed' para arrastrar
            modalContent.style.position = 'fixed';
            modalContent.style.margin = '0'; // Quitar el margin auto
        }

        function elementDrag(e) {
            e = e || window.event;
            e.preventDefault();
            // Calcular la nueva posición del cursor
            pos1 = pos3 - e.clientX;
            pos2 = pos4 - e.clientY;
            pos3 = e.clientX;
            pos4 = e.clientY;
            // Establecer la nueva posición del elemento
            modalContent.style.top = (modalContent.offsetTop - pos2) + "px";
            modalContent.style.left = (modalContent.offsetLeft - pos1) + "px";
        }

        function closeDragElement() {
            // Detener el arrastre cuando se suelta el botón del ratón
            document.onmouseup = null;
            document.onmousemove = null;
            modalHeader.style.cursor = 'grab';
        }
    }


    // --------------------------------------------------------------------------------
    // 4. Controladores de Eventos y Carga Inicial
    // --------------------------------------------------------------------------------

    document.addEventListener('DOMContentLoaded', () => {
        // Inicializar el arrastre del modal
        makeModalDraggable(); 
        
        // Asignar evento al botón de Exportar
        const exportBtn = document.getElementById('export-svc-btn');
        if (exportBtn) {
            exportBtn.addEventListener('click', openExportModal);
        }

        // Evento para generar análisis aleatorio
        const redirectPath = "/analisis/"; 
        document.getElementById('generar-aleatorio-btn').addEventListener('click', function() {
            if (ENQUESTA_IDS.length === 0) {
                console.error("No hay encuestas disponibles para generar.");
                alert("No hay encuestas disponibles para generar."); 
                return;
            }
            const randomIndex = Math.floor(Math.random() * ENQUESTA_IDS.length);
            const selectedId = ENQUESTA_IDS[randomIndex]; 
            const redirectUrl = BASE_URL + redirectPath + selectedId;
            window.location.href = redirectUrl;
        });
        
        // Evento para cambiar tipo de gráfico
        document.getElementById('chart-type-selector').addEventListener('change', function() {
            const selectedChartType = this.value;
            if (currentChartData.labels && currentChartData.labels.length > 0) {
                createChart(selectedChartType, currentChartData, currentChartData.isCategorical);
            } else {
                console.warn("No hay datos cargados para cambiar el tipo de gráfico.");
            }
        });


        // 5. Carga Inicial del Gráfico y Datos de Tabla
        @if (!isset($error) || !$error)
            // 🚨 CLAVE: Asignamos los datos crudos a la variable global 'initialData'
            initialData = {!! $datos_chart_json ?? '[]' !!};
            const initialIsCategorical = {{ $is_categorical ? 'true' : 'false' }};
            
            if (Array.isArray(initialData) && initialData.length > 0) {
                const initialEtiquetas = initialData.map(item => item.opcion);
                
                const initialValores = initialIsCategorical 
                    ? initialData.map(item => item.porcentaje)
                    : initialData.map(item => item.frecuencia);
                
                currentChartData = {
                    labels: initialEtiquetas,
                    values: initialValores,
                    isCategorical: initialIsCategorical
                };

                const chartSelector = document.getElementById('chart-type-selector');
                if(chartSelector) {
                    chartSelector.value = 'doughnut';
                }

                createChart('doughnut', currentChartData, initialIsCategorical);
            } else {
                console.warn("No hay datos válidos para dibujar el gráfico inicial.");
            }
        @endif

    });
</script>
</body>
</html>