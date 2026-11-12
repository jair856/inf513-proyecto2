# Diagrama de secuencia DS-10: Consultar mis aportes

| Campo | Detalle |
|---|---|
| **ID** | DS-10 |
| **Caso de uso** | [CU-10 Consultar mis aportes](../casos-de-uso/CU-10-consultar-mis-aportes.md) |
| **Historias (Alta)** | HU-17 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-10-consultar-mis-aportes.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente ve, mes a mes, los aportes registrados a su nombre, con monto y estado, y puede filtrar por año. Solo ve sus propios aportes.

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant FIN_P3 as FIN-P3 Pantallas del docente
  participant FIN_03 as FIN-03 Consulta de aportes
  participant FIN_D1 as FIN-D1 Aportes por docente y mes
  DA->>FIN_P3: abre «Mis aportes»
  FIN_P3->>FIN_03: consultar(docente de la sesión)
  FIN_03->>FIN_D1: leer los aportes del docente (solo los propios)
  FIN_D1-->>FIN_03: aportes
  FIN_03-->>FIN_P3: aportes con mes, monto y estado
  FIN_P3-->>DA: muestra la tabla con mes, monto y estado (conciliado o pendiente)
  opt Filtrar por año
    DA->>FIN_P3: elige un año
    FIN_P3->>FIN_03: consultar(docente de la sesión, año)
    FIN_03->>FIN_D1: leer los aportes de ese año
    FIN_D1-->>FIN_03: aportes
    alt A1. Sin aportes en el año elegido
      FIN_03-->>FIN_P3: sin aportes
      FIN_P3-->>DA: muestra un mensaje que lo indica
    else Con aportes
      FIN_03-->>FIN_P3: aportes del año
      FIN_P3-->>DA: actualiza la tabla
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| FIN-P3 Pantallas del docente | Pantalla | DC-03 |
| FIN-03 Consulta de aportes | Componente | DC-03 |
| FIN-D1 Aportes por docente y mes | Datos | DC-03 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-17: tabla con mes, monto y estado) | Primeros 6 mensajes |
| HU-17: solo veo mis propios aportes | Mensaje «leer los aportes del docente (solo los propios)» |
| Pasos 3 y 4 (HU-17: filtrar por año) | Bloque opt «Filtrar por año» |
| A1. Sin aportes en el año | Bloque alt «A1» |

## Supuestos y puntos a confirmar

1. Se asume que un aporte pasa a «conciliado» cuando se cierra el mes (CU-09). Confirmar.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-10-consultar-mis-aportes.md y docs/secuencia/DS-10-consultar-mis-aportes.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
