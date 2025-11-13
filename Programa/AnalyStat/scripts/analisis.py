# -*- coding: utf-8 -*-
import collections
import json
import sys
import random
import numpy as np # Necesario para el cálculo de la Media

# --- Funciones de Análisis ---

def simular_decision(analisis):
    """Simula una elección aleatoria basada en las probabilidades (porcentajes)."""
    
    opciones = [item['opcion'] for item in analisis['resultados_tabla']]
    probabilidades = [item['porcentaje'] for item in analisis['resultados_tabla']] 
    
    if opciones:
        eleccion_simulada = random.choices(opciones, weights=probabilidades, k=1)[0]
    else:
        eleccion_simulada = "N/A"
        
    return eleccion_simulada

def realizar_analisis(data):
    """Calcula frecuencia, porcentaje, moda, media y rango."""
    if not data:
        return {
            "resultados_tabla": [],
            "moda": "N/A",
            "media": "N/A",  # Nueva clave
            "rango": "N/A",  # Nueva clave
            "total": 0
        }
        
    total_respuestas = len(data)
    frecuencias = collections.Counter(data) 
    
    # 1. Codificación Numérica (Necesaria para Media y Rango)
    opciones_unicas = sorted(list(set(data)))
    # Asigna 1, 2, 3... a cada opción única (ej. 'Descansar': 1, 'Practicar deporte': 2)
    codificacion = {opcion: i + 1 for i, opcion in enumerate(opciones_unicas)}
    datos_codificados = [codificacion[opcion] for opcion in data]
    
    # 2. Cálculo de MÉTODOS ESTADÍSTICOS
    moda = frecuencias.most_common(1)[0][0] 
    media = np.mean(datos_codificados) # Calcula el promedio de los códigos (Media)
    rango = max(datos_codificados) - min(datos_codificados) # Max Código - Min Código (Rango)

    # 3. Generación de resultados para la tabla/gráfica
    resultados = []
    for opcion, frecuencia in frecuencias.items():
        porcentaje = (frecuencia / total_respuestas) * 100
        resultados.append({
            "opcion": opcion,
            "frecuencia": frecuencia,
            "porcentaje": round(porcentaje, 2)
        })
        
    return {
        "resultados_tabla": resultados,
        "moda": moda,
        "media": round(media, 2),  # Media calculada sobre los códigos
        "rango": rango,            # Rango calculado sobre los códigos
        "total": total_respuestas
    }


if __name__ == "__main__":
    # 1. Leer el JSON de respuestas del argumento de la línea de comandos
    datos_analisis = {}
    
    if len(sys.argv) > 1:
        respuestas_json = sys.argv[1]
        try:
            datos_respuestas = json.loads(respuestas_json)
        except json.JSONDecodeError:
            datos_respuestas = []
    else:
        datos_respuestas = []

    # 2. Realizar el análisis estadístico
    analisis_estadistico = realizar_analisis(datos_respuestas)
    
    # 3. Realizar la simulación probabilística
    analisis_estadistico['decision_simulada'] = simular_decision(analisis_estadistico)
    
    # 4. Imprimir el resultado final como JSON para que Laravel lo capture
    print(json.dumps(analisis_estadistico))