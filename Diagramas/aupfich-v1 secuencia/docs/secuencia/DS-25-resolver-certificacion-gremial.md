# Diagrama de secuencia DS-25: Resolver certificación gremial

| Campo | Detalle |
|---|---|
| **ID** | DS-25 |
| **Caso de uso** | [CU-25 Resolver certificación gremial](../casos-de-uso/CU-25-resolver-certificacion-gremial.md) |
| **Historias (Alta)** | HU-52 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-25-resolver-certificacion-gremial.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General resuelve una certificación adjuntando el PDF obligatorio. El trámite pasa a «Resuelto», el docente puede descargar el PDF y se ejecuta la notificación (CU-27).

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant TRA_P2 as TRA-P2 Pantallas de Secretaría General
  participant TRA_05 as TRA-05 Resolución de certificaciones
  participant SRV_03 as SRV-03 Gestión de archivos
  participant TRA_D1 as TRA-D1 Trámites
  participant TRA_07 as TRA-07 Notificación de resolución
  SG->>TRA_P2: revisa la solicitud de certificación
  SG->>TRA_P2: adjunta el PDF de la certificación
  SG->>TRA_P2: presiona «Resolver»
  TRA_P2->>TRA_05: resolver(trámite, PDF)
  TRA_05->>TRA_05: validar que exista el PDF adjunto
  alt A1. Sin PDF adjunto
    TRA_05-->>TRA_P2: no permite resolver
  else PDF adjunto
    TRA_05->>SRV_03: IGuardarArchivo (guardar el PDF de la certificación)
    TRA_05->>TRA_D1: cambiar el estado a «Resuelto» y asociar el PDF
    Note over TRA_05,TRA_D1: El docente puede descargar el PDF desde su portal
    TRA_05->>TRA_07: notificar la resolución (CU-27, ver DS-27)
    TRA_05-->>TRA_P2: trámite resuelto
    TRA_P2-->>SG: confirma la resolución
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| TRA-P2 Pantallas de Secretaría General | Pantalla | DC-06 |
| TRA-05 Resolución de certificaciones | Componente | DC-06 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| TRA-D1 Trámites | Datos | DC-06 |
| TRA-07 Notificación de resolución | Componente | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1 a 3: revisar, adjuntar y resolver | Primeros 3 mensajes |
| Paso 4 y A1 (HU-52: exige adjuntar el PDF) | Mensaje de validación y alt «A1» |
| Paso 5 (HU-52: cambia el estado a «Resuelto») | Mensaje a TRA-D1 |
| Paso 6 (HU-52: el docente descarga el PDF desde su portal) | Nota sobre TRA-D1 |
| Paso 7: ejecuta CU-27 | Mensaje a TRA-07 |

## Supuestos y puntos a confirmar

1. La pantalla donde el docente descarga el PDF (dentro de «Mis trámites», CU-23) no se detalla en un diagrama propio: usa los mismos componentes de DS-23.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-25-resolver-certificacion-gremial.md y docs/secuencia/DS-25-resolver-certificacion-gremial.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
