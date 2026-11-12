# Diagrama de secuencia DS-23: Consultar estado de mis trámites

| Campo | Detalle |
|---|---|
| **ID** | DS-23 |
| **Caso de uso** | [CU-23 Consultar estado de mis trámites](../casos-de-uso/CU-23-consultar-estado-de-mis-tramites.md) |
| **Historias (Alta)** | HU-50 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-23-consultar-estado-de-mis-tramites.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente ve la lista de sus certificaciones y reclamos con número de seguimiento, tipo, fecha y estado, y al abrir uno ve la respuesta o el motivo del rechazo. Solo ve sus propios trámites.

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant TRA_P1 as TRA-P1 Pantallas del docente
  participant TRA_01 as TRA-01 Seguimiento de trámites
  participant TRA_D1 as TRA-D1 Trámites
  DA->>TRA_P1: abre «Mis trámites»
  TRA_P1->>TRA_01: listar(docente de la sesión)
  TRA_01->>TRA_D1: leer los trámites del docente (solo los propios)
  TRA_D1-->>TRA_01: trámites
  alt A1. El docente no tiene trámites
    TRA_01-->>TRA_P1: ninguno
    TRA_P1-->>DA: muestra un mensaje que lo indica
  else Con trámites
    TRA_01-->>TRA_P1: lista de trámites
    TRA_P1-->>DA: muestra número de seguimiento, tipo, fecha y estado (Recibido, En revisión, Resuelto o Rechazado)
    DA->>TRA_P1: abre un trámite
    TRA_P1->>TRA_01: detalle(trámite)
    TRA_01->>TRA_D1: leer el detalle del trámite
    TRA_D1-->>TRA_01: detalle y respuesta
    TRA_01-->>TRA_P1: detalle
    TRA_P1-->>DA: muestra el detalle y, si está resuelto o rechazado, la respuesta o el motivo
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| TRA-P1 Pantallas del docente | Pantalla | DC-06 |
| TRA-01 Seguimiento de trámites | Componente | DC-06 |
| TRA-D1 Trámites | Datos | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-50: número, tipo, fecha y estado) | Primeros 7 mensajes |
| HU-50 y CU: cada docente solo ve sus propios trámites | Mensaje «leer los trámites del docente (solo los propios)» |
| Pasos 3 y 4 (HU-50: al abrir uno veo la respuesta o el motivo del rechazo) | Últimos mensajes de la rama «Con trámites» |
| A1. Sin trámites | Bloque alt «A1» |

## Supuestos y puntos a confirmar

1. El estado «Rechazado» depende de HU-54 (Media). En V1 ningún caso de uso deja un trámite en ese estado.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-23-consultar-estado-de-mis-tramites.md y docs/secuencia/DS-23-consultar-estado-de-mis-tramites.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
