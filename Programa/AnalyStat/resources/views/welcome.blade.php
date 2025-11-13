<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a AnalyStat</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    
    <style>
        /* Variables CSS basadas en el logo */
        :root {
            --color-primary-dark: #2c3e50; /* Azul oscuro para texto principal */
            --color-primary-blue: #3498db; /* Azul medio */
            --color-primary-green: #2ecc71; /* Verde medio */
            --color-gradient-start: #3498db; /* Azul del logo */
            --color-gradient-end: #2ecc71;   /* Verde del logo */
            --color-text-light: #ecf0f1;     /* Gris claro para texto en fondos oscuros */
            --color-background-soft: #f8f9fa; /* Fondo general más suave */
            --color-card-background: #ffffff; /* Fondo para tarjetas de contenido */
            --color-accent-hover: #e74c3c;   /* Un toque de rojo para interacción si se desea */
            --color-text-muted: #7f8c8d;     /* Gris para descripciones secundarias */
        }

        body { 
            font-family: 'Roboto', sans-serif; /* Fuente más legible para el cuerpo */
            margin: 0; 
            padding: 0;
            background-color: var(--color-background-soft); 
            color: var(--color-primary-dark);
            line-height: 1.6;
            overflow-x: hidden; /* Evita scroll horizontal por animaciones */
        }

        .animated-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1; /* Envía el fondo detrás de todo */
            background: linear-gradient(45deg, #e0f2f7, #e8f5e9); /* Degradado suave de fondo */
        }

        .math-symbol {
            position: absolute;
            color: rgba(var(--color-primary-blue), 0.1); /* Símbolos translúcidos */
            font-size: clamp(2rem, 5vw, 6rem); /* Tamaño responsivo */
            pointer-events: none; /* No interactúan con el ratón */
            animation: float 15s infinite ease-in-out; /* Animación de flotar */
            opacity: 0; /* Empieza invisible */
        }

        /* Retrasos para que aparezcan en diferentes momentos */
        .math-symbol:nth-child(1) { top: 10%; left: 5%; animation-delay: 0s; }
        .math-symbol:nth-child(2) { top: 40%; left: 20%; animation-delay: 3s; font-size: clamp(3rem, 6vw, 7rem); }
        .math-symbol:nth-child(3) { top: 70%; left: 10%; animation-delay: 6s; }
        .math-symbol:nth-child(4) { top: 20%; left: 70%; animation-delay: 9s; font-size: clamp(2.5rem, 5.5vw, 6.5rem); }
        .math-symbol:nth-child(5) { top: 80%; left: 80%; animation-delay: 12s; }
        .math-symbol:nth-child(6) { top: 50%; left: 90%; animation-delay: 15s; font-size: clamp(3.5rem, 7vw, 8rem); }
        .math-symbol:nth-child(7) { top: 30%; left: 40%; animation-delay: 2s; }
        .math-symbol:nth-child(8) { top: 60%; left: 60%; animation-delay: 7s; }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            20% { opacity: 0.5; }
            50% { transform: translateY(-50px) rotate(10deg); opacity: 0.7; }
            80% { opacity: 0.5; }
            100% { transform: translateY(0) rotate(0deg); opacity: 0; }
        }

        .header {
            background: linear-gradient(to right, var(--color-gradient-start), var(--color-gradient-end));
            color: white;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1; /* Para que esté por encima del fondo animado */
        }

        .header .logo {
            width: 150px; /* Tamaño de tu logo */
            height: auto;
            margin-bottom: 20px;
            filter: drop-shadow(0 0 5px rgba(0,0,0,0.2)); /* Sombra suave para el logo */
        }

        .header h1 { 
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2.5em, 5vw, 4em); /* Fuente y tamaño responsivo */
            margin: 0 0 10px;
            font-weight: 700;
        }

        .header p {
            font-family: 'Roboto', sans-serif;
            font-size: clamp(1em, 2vw, 1.3em);
            margin-bottom: 30px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 40px; 
            background-color: var(--color-primary-dark); /* Botón con color oscuro del logo */
            color: var(--color-text-light); 
            border: none; 
            border-radius: 50px; 
            cursor: pointer; 
            font-weight: 600; 
            font-size: 1.1em;
            text-decoration: none; 
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-primary:hover {
            background-color: var(--color-primary-blue); /* Cambia a azul del logo al hover */
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        .content-section {
            padding: 60px 20px;
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            gap: 40px;
            grid-template-columns: 1fr; /* Una columna por defecto */
            position: relative;
            z-index: 1;
        }

        @media (min-width: 768px) {
            .content-section {
                grid-template-columns: 1fr 1fr; /* Dos columnas en pantallas grandes */
            }
        }

        .article-card {
            background: var(--color-card-background);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: left;
            border-left: 5px solid var(--color-gradient-start); /* Borde acentuado */
        }

        .article-card:nth-child(even) {
            border-left-color: var(--color-gradient-end); /* Color alterno para el borde */
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .article-card h3 {
            font-family: 'Montserrat', sans-serif;
            color: var(--color-primary-blue);
            font-size: 1.8em;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid var(--color-gradient-end);
            padding-bottom: 10px;
        }

        .article-card p {
            color: var(--color-text-dark);
            font-size: 1.05em;
            margin-bottom: 15px;
        }

        .article-card ul {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .article-card ul li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 10px;
            color: var(--color-text-dark);
        }

        .article-card ul li::before {
            content: '✓'; /* O un SVG de checkmark */
            position: absolute;
            left: 0;
            color: var(--color-primary-green); /* Verde del logo */
            font-weight: bold;
        }

        .footer {
            background-color: var(--color-primary-dark);
            color: var(--color-text-light);
            text-align: center;
            padding: 30px 20px;
            font-size: 0.9em;
            margin-top: 60px;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>

    <div class="animated-background">
        <span class="math-symbol">Σ</span>
        <span class="math-symbol">∫</span>
        <span class="math-symbol">µ</span>
        <span class="math-symbol">∂</span>
        <span class="math-symbol">Δ</span>
        <span class="math-symbol">β</span>
        <span class="math-symbol">∞</span>
        <span class="math-symbol">α</span>
    </div>

    <header class="header">
        <img src="{{ asset('img/logo.png') }}" alt="Logo AnalyStat" class="logo" style="width: 350px; height: auto;">
        <h1>Bienvenido a AnalyStat</h1>
        <p>Tu plataforma intuitiva para el análisis de datos y la simulación estadística. Transforma datos crudos en información accionable con herramientas de visualización y modelado probabilístico.</p>
        <a href="{{ url('/analisis/1') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>
            Explorar Dashboard
        </a>
    </header>

    <main class="content-section">
        
        <article class="article-card">
            <h3>¿Qué es AnalyStat?</h3>
            <p>AnalyStat es una herramienta diseñada para la exploración y el análisis de conjuntos de datos, tanto cualitativos como cuantitativos. Permite generar simulaciones, calcular métricas estadísticas clave y visualizar distribuciones de forma interactiva.</p>
            <p>Con un enfoque en la claridad y la facilidad de uso, convertimos la complejidad de los datos en información comprensible para todos.</p>
        </article>

        <article class="article-card">
            <h3>Problemáticas que Resuelve</h3>
            <p>Nuestra plataforma aborda desafíos comunes en el análisis de datos:</p>
            <ul>
                <li>**Interpretación Rápida:** Transforma grandes volúmenes de datos en resúmenes estadísticos claros y gráficos intuitivos.</li>
                <li>**Simulación Predictiva:** Ofrece una perspectiva sobre posibles escenarios futuros o decisiones probables.</li>
                <li>**Manejo de Datos Diversos:** Compatible con datos categóricos y cuantitativos, aplicando las métricas adecuadas para cada tipo.</li>
                <li>**Generación de Datos de Prueba:** Facilita la experimentación y el desarrollo con datasets realistas.</li>
            </ul>
        </article>

        <article class="article-card">
            <h3>Nuestras Características Principales</h3>
            <p>AnalyStat ofrece una gama de funcionalidades para potenciar tu análisis:</p>
            <ul>
                <li>**Análisis Descriptivo:** Cálculo de moda, media, rango y frecuencias.</li>
                <li>**Visualización Dinámica:** Gráficos personalizables (circular, barras, polar) con Chart.js.</li>
                <li>**Simulación Probabilística:** Generación de decisiones futuras basadas en distribuciones.</li>
                <li>**Generación Avanzada de Datos:** Uso de algoritmos como Box-Muller para datos cuantitativos simulados.</li>
                <li>**Interfaz Intuitiva:** Diseño limpio y responsive para una experiencia de usuario óptima.</li>
            </ul>
        </article>

        <article class="article-card">
            <h3>Tecnología de Vanguardia</h3>
            <p>Construido sobre una pila tecnológica robusta, AnalyStat combina lo mejor de:</p>
            <ul>
                <li>**Laravel (PHP):** Para la gestión del backend y el enrutamiento.</li>
                <li>**Python:** Para algoritmos complejos de análisis y generación de datos (integración PHP-Python).</li>
                <li>**JavaScript & Chart.js:** Para una interactividad rica y visualizaciones de datos modernas en el frontend.</li>
                <li>**HTML5 & CSS3:** Para una interfaz de usuario limpia, moderna y responsiva.</li>
            </ul>
            <p>Explora el poder de los datos con AnalyStat.</p>
        </article>

    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} AnalyStat. Todos los derechos reservados.</p>
        <p>Desarrollado con pasión por la estadística y la tecnología.</p>
    </footer>

</body>
</html>