# Diagrama de secuencia DS-18: Redactar comunicado o convocatoria

| Campo | Detalle |
|---|---|
| **ID** | DS-18 |
| **Caso de uso** | [CU-18 Redactar comunicado o convocatoria](../casos-de-uso/CU-18-redactar-comunicado-o-convocatoria.md) |
| **Historias (Alta)** | HU-38, HU-39 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-05 ([05-comunicacion-institucional.md](../componentes/05-comunicacion-institucional.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-18-redactar-comunicado-o-convocatoria.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General redacta un comunicado o una convocatoria y lo envía a aprobación. Queda «Pendiente de aprobación» y no se publica. Un comunicado puede guardarse como borrador y un aviso devuelto se corrige y se reenvía.

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant COM_P1 as COM-P1 Pantalla de redacción
  participant COM_01 as COM-01 Redacción de avisos
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant COM_D1 as COM-D1 Avisos
  SG->>COM_P1: abre «Comunicación > Nuevo aviso»
  SG->>COM_P1: elige el tipo: comunicado o convocatoria
  alt Comunicado
    SG->>COM_P1: ingresa título y contenido
  else Convocatoria
    SG->>COM_P1: ingresa fecha, hora, lugar y orden del día
  end
  opt A1. Guardar como borrador (comunicado)
    SG->>COM_P1: guarda como borrador
    COM_P1->>COM_01: guardarBorrador(aviso)
    COM_01->>COM_D1: guardar con estado «Borrador»
    COM_01-->>COM_P1: borrador guardado, se puede enviar después
  end
  SG->>COM_P1: presiona «Enviar a aprobación»
  COM_P1->>COM_01: enviar(aviso)
  COM_01->>SEG_04: IControlAcceso (¿el cargo es Secretario/a General?)
  SEG_04-->>COM_01: permitido
  COM_01->>COM_01: validar los campos obligatorios
  alt A2. Faltan campos obligatorios
    COM_01-->>COM_P1: no permite enviar
  else Campos completos
    COM_01->>COM_D1: guardar con estado «Pendiente de aprobación» (no se publica)
    COM_01-->>COM_P1: aviso enviado a aprobación
    COM_P1-->>SG: confirma el envío
  end
  opt A3. El aviso fue devuelto por Presidente (CU-19)
    SG->>COM_P1: abre el aviso devuelto
    COM_P1->>COM_01: leerAviso(aviso devuelto)
    COM_01->>COM_D1: leer el aviso y la observación
    COM_D1-->>COM_01: aviso y observación
    COM_01-->>COM_P1: aviso con la observación
    SG->>COM_P1: corrige y vuelve a enviarlo
    COM_P1->>COM_01: enviar(aviso corregido)
    COM_01->>COM_D1: guardar con estado «Pendiente de aprobación»
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| COM-P1 Pantalla de redacción | Pantalla | DC-05 |
| COM-01 Redacción de avisos | Componente | DC-05 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| COM-D1 Avisos | Datos | DC-05 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3 (HU-38: título y contenido; HU-39: fecha, hora, lugar y orden del día) | Primeros mensajes y bloque alt «Comunicado» / «Convocatoria» |
| A1 (HU-38: puede guardarse como borrador) | Bloque opt «A1» |
| Pasos 4 a 6 y A2 (HU-38 y HU-39: queda «Pendiente de aprobación» y no se publica) | Mensaje «enviar» y alt «A2» |
| A3 (el aviso devuelto se corrige y se vuelve a enviar) | Bloque opt «A3» |

## Supuestos y puntos a confirmar

1. HU-39 dice que, una vez aprobada, la convocatoria aparece en el calendario: eso se ve en DS-19 y DS-20.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-18-redactar-comunicado-o-convocatoria.md y docs/secuencia/DS-18-redactar-comunicado-o-convocatoria.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
