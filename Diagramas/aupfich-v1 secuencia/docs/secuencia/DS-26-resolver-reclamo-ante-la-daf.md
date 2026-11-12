# Diagrama de secuencia DS-26: Resolver reclamo ante la DAF

| Campo | Detalle |
|---|---|
| **ID** | DS-26 |
| **Caso de uso** | [CU-26 Resolver reclamo ante la DAF](../casos-de-uso/CU-26-resolver-reclamo-ante-la-daf.md) |
| **Historias (Alta)** | HU-53 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-26-resolver-reclamo-ante-la-daf.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General resuelve un reclamo eligiendo el resultado (corregido o no procede) y escribiendo la respuesta. El trámite pasa a «Resuelto» y se ejecuta la notificación (CU-27).

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant TRA_P2 as TRA-P2 Pantallas de Secretaría General
  participant TRA_06 as TRA-06 Resolución de reclamos
  participant TRA_D1 as TRA-D1 Trámites
  participant TRA_07 as TRA-07 Notificación de resolución
  SG->>TRA_P2: revisa el reclamo
  SG->>TRA_P2: elige el resultado: corregido o no procede
  SG->>TRA_P2: escribe la respuesta para el docente
  SG->>TRA_P2: presiona «Resolver»
  TRA_P2->>TRA_06: resolver(trámite, resultado, respuesta)
  TRA_06->>TRA_06: validar que haya resultado y respuesta
  alt A1. Falta el resultado o la respuesta
    TRA_06-->>TRA_P2: no permite resolver
  else Resultado y respuesta completos
    TRA_06->>TRA_D1: cambiar el estado a «Resuelto» y guardar resultado y respuesta
    TRA_06->>TRA_07: notificar la resolución (CU-27, ver DS-27)
    TRA_06-->>TRA_P2: reclamo resuelto
    TRA_P2-->>SG: confirma la resolución
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| TRA-P2 Pantallas de Secretaría General | Pantalla | DC-06 |
| TRA-06 Resolución de reclamos | Componente | DC-06 |
| TRA-D1 Trámites | Datos | DC-06 |
| TRA-07 Notificación de resolución | Componente | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 4 (HU-53: resultado y respuesta) | Primeros 4 mensajes |
| Paso 5 y A1 (HU-53: exige resultado y respuesta) | Mensaje de validación y alt «A1» |
| Paso 6 (HU-53: cambia el estado a «Resuelto») | Mensaje a TRA-D1 |
| Paso 7: ejecuta CU-27 | Mensaje a TRA-07 |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-26-resolver-reclamo-ante-la-daf.md y docs/secuencia/DS-26-resolver-reclamo-ante-la-daf.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
