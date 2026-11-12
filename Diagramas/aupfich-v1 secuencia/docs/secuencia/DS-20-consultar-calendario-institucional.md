# Diagrama de secuencia DS-20: Consultar calendario institucional

| Campo | Detalle |
|---|---|
| **ID** | DS-20 |
| **Caso de uso** | [CU-20 Consultar calendario institucional](../casos-de-uso/CU-20-consultar-calendario-institucional.md) |
| **Historias (Alta)** | HU-46 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-05 ([05-comunicacion-institucional.md](../componentes/05-comunicacion-institucional.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-20-consultar-calendario-institucional.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente ve un calendario mensual con las convocatorias aprobadas y, al elegir una fecha, su hora, lugar y orden del día.

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant COM_P3 as COM-P3 Calendario institucional
  participant COM_03 as COM-03 Calendario institucional
  participant COM_D1 as COM-D1 Avisos
  DA->>COM_P3: abre «Calendario»
  COM_P3->>COM_03: obtenerMes(mes actual)
  COM_03->>COM_D1: leer las convocatorias aprobadas del mes
  COM_D1-->>COM_03: convocatorias
  COM_03-->>COM_P3: convocatorias del mes
  COM_P3-->>DA: muestra la vista mensual (adaptable al celular)
  DA->>COM_P3: selecciona una fecha
  COM_P3->>COM_03: obtenerDia(fecha)
  alt A1. Fecha sin actividades
    COM_03-->>COM_P3: sin actividades
    COM_P3-->>DA: indica que no hay actividades ese día
  else Fecha con convocatoria
    COM_03-->>COM_P3: hora, lugar y orden del día
    COM_P3-->>DA: muestra el detalle
  end
  opt Cambiar de mes
    DA->>COM_P3: cambia de mes
    COM_P3->>COM_03: obtenerMes(otro mes)
    COM_03->>COM_D1: leer las convocatorias aprobadas de ese mes
    COM_D1-->>COM_03: convocatorias
    COM_03-->>COM_P3: convocatorias del mes
    COM_P3-->>DA: actualiza la vista
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| COM-P3 Calendario institucional | Pantalla | DC-05 |
| COM-03 Calendario institucional | Componente | DC-05 |
| COM-D1 Avisos | Datos | DC-05 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-46: aparecen automáticamente las convocatorias aprobadas) | Primeros 6 mensajes |
| Pasos 3 y 4 (HU-46: al elegir una fecha muestra hora, lugar y orden del día) | Bloque alt «Fecha con convocatoria» |
| A1. Fecha sin actividades | Bloque alt «A1» |
| Paso 5: cambiar de mes | Bloque opt «Cambiar de mes» |
| HU-46: la vista se adapta al celular | Mensaje «muestra la vista mensual (adaptable al celular)» |

## Supuestos y puntos a confirmar

1. En V1 el calendario muestra solo convocatorias; los eventos (HU-40) son Media.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-20-consultar-calendario-institucional.md y docs/secuencia/DS-20-consultar-calendario-institucional.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
