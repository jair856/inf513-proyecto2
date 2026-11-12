# Diagrama de secuencia DS-19: Aprobar o devolver aviso

| Campo | Detalle |
|---|---|
| **ID** | DS-19 |
| **Caso de uso** | [CU-19 Aprobar o devolver aviso](../casos-de-uso/CU-19-aprobar-o-devolver-aviso.md) |
| **Historias (Alta)** | HU-44, HU-45 |
| **Actor(es)** | Presidente |
| **Diagrama de componentes** | DC-05 ([05-comunicacion-institucional.md](../componentes/05-comunicacion-institucional.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-19-aprobar-o-devolver-aviso.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Presidente aprueba un aviso pendiente (se publica de inmediato y, si es convocatoria, aparece en el calendario) o lo devuelve con una observación obligatoria. La decisión queda en auditoría. Ningún aviso se publica sin su aprobación.

## Diagrama

```mermaid
sequenceDiagram
  actor P as Presidente
  participant COM_P2 as COM-P2 Pantalla de avisos pendientes
  participant COM_02 as COM-02 Aprobación de avisos
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant COM_D1 as COM-D1 Avisos
  participant COM_03 as COM-03 Calendario institucional
  participant SRV_01 as SRV-01 Auditoría
  P->>COM_P2: abre los avisos pendientes
  COM_P2->>COM_02: listarPendientes()
  COM_02->>SEG_04: IControlAcceso (¿el cargo es Presidente?)
  SEG_04-->>COM_02: permitido
  COM_02->>COM_D1: leer los avisos «Pendiente de aprobación»
  COM_D1-->>COM_02: avisos
  COM_02-->>COM_P2: lista
  P->>COM_P2: selecciona un aviso y revisa su contenido
  alt Aprobar (RN-04)
    P->>COM_P2: elige «Aprobar»
    COM_P2->>COM_02: aprobar(aviso)
    COM_02->>COM_D1: estado «Publicado» (publicación inmediata)
    opt El aviso es una convocatoria
      COM_02->>COM_03: INotificarAprobada (convocatoria)
      COM_03-->>COM_02: aparece en el calendario institucional (CU-20)
    end
    COM_02->>SRV_01: registrar la decisión
    COM_02-->>COM_P2: aviso publicado
  else A1. Devolver
    P->>COM_P2: elige «Devolver» y escribe una observación
    COM_P2->>COM_02: devolver(aviso, observación)
    alt A2. Devolución sin observación
      COM_02-->>COM_P2: no permite devolver
    else Con observación
      COM_02->>COM_D1: estado «Devuelto» y guardar la observación
      COM_02->>SRV_01: registrar la decisión
      COM_02-->>COM_P2: aviso devuelto, no se publica hasta ser aprobado
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Presidente | Actor | — |
| COM-P2 Pantalla de avisos pendientes | Pantalla | DC-05 |
| COM-02 Aprobación de avisos | Componente | DC-05 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| COM-D1 Avisos | Datos | DC-05 |
| COM-03 Calendario institucional | Componente | DC-05 |
| SRV-01 Auditoría | Servicio | DC-07 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3: abrir pendientes, seleccionar y revisar | Primeros 8 mensajes |
| Pasos 4 a 7 (HU-44: se publica de inmediato, auditoría; RN-04) | Rama «Aprobar» |
| Paso 6 (HU-39 y HU-46: la convocatoria aprobada aparece en el calendario) | Bloque opt «convocatoria» y mensaje a COM-03 |
| A1 y A2 (HU-45: la devolución exige observación y no se publica hasta aprobarse) | Rama «A1. Devolver» y alt «A2» |
| HU-45: Secretario/a General ve la observación | Observación guardada en COM-D1 y leída en DS-18, bloque «A3» |

## Supuestos y puntos a confirmar

1. En V1 la publicación es inmediata. Los avisos programados (HU-41) quedan fuera.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-19-aprobar-o-devolver-aviso.md y docs/secuencia/DS-19-aprobar-o-devolver-aviso.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
