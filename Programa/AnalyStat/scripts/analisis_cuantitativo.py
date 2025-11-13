# -*- coding: utf-8 -*-
import collections
import json
import sys
import random
import numpy as np

def simular_decision(moda):
    """Simula una elección simple basada en la moda."""
    # En datos cuantitativos, simplemente devolvemos la moda (el valor más común)
    return str(moda) + " horas"

def realizar_analisis(data):
    """Calcula frecuencia, moda, media y rango DIRECTAMENTE sobre los datos numéricos."""
    if not data:
        return {
            "resultados_tabla": [],
            "moda": "N/A",
            "media": "N/A",
            "rango": "N/A",
            "total": 0
        }
        
    total_respuestas = len(data)
    frecuencias = collections.Counter(data) 
    
    # 1. CÁLCULO DE MÉTODOS ESTADÍSTICOS (Cálculo directo, sin codificación)
    moda = frecuencias.most_common(1)[0][0] 
    media = np.mean(data)
    rango = max(data) - min(data)

    # 2. Generación de resultados para la tabla/gráfica
    resultados = []
    for opcion, frecuencia in frecuencias.items():
        porcentaje = (frecuencia / total_respuestas) * 100
        resultados.append({
            "opcion": str(opcion) + " horas", # Añadir etiqueta para la vista
            "frecuencia": frecuencia,
            "porcentaje": round(porcentaje, 2)
        })
        
    return {
        "resultados_tabla": resultados,
        "moda": str(moda) + " horas",
        "media": round(media, 2),
        "rango": rango,
        "total": total_respuestas
    }


if __name__ == "__main__":
    datos_analisis = {}
    
    if len(sys.argv) > 1:
        respuestas_json = sys.argv[1]
        try:
            # Importante: Convertir los datos a enteros (int) para el cálculo de NumPy
            # Los datos llegan como strings dentro del JSON
            datos_respuestas = [int(x) for x in json.loads(respuestas_json)]
        except:
            # En caso de error de decodificación o conversión
            datos_respuestas = []
    else:
        datos_respuestas = []

    analisis_estadistico = realizar_analisis(datos_respuestas)
    
    # Aseguramos que la simulación se haga después del análisis
    if analisis_estadistico['moda'] != 'N/A':
        analisis_estadistico['decision_simulada'] = simular_decision(analisis_estadistico['moda'].replace(' horas', ''))
    
    print(json.dumps(analisis_estadistico))