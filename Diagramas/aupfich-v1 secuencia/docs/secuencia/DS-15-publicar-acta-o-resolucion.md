# Diagrama de secuencia DS-15: Publicar acta o resolución

| Campo | Detalle |
|---|---|
| **ID** | DS-15 |
| **Caso de uso** | [CU-15 Publicar acta o resolución](../casos-de-uso/CU-15-publicar-acta-o-resolucion.md) |
| **Historias (Alta)** | HU-33 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-04 ([04-gestion-documental.md](../componentes/04-gestion-documental.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-15-publicar-acta-o-resolucion.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General sube un acta o resolución en PDF con sus datos y etiquetas. El documento solo se hace visible para los docentes cuando la Secretaría General confirma la publicación (y si no es reservado).

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant DOC_P1 as DOC-P1 Pantalla de publicación
  participant DOC_02 as DOC-02 Publicación de actas y resoluciones
  participant DOC_01 as DOC-01 Repositorio documental
  participant SRV_03 as SRV-03 Gestión de archivos
  participant DOC_D1 as DOC-D1 Datos de los documentos
  SG->>DOC_P1: abre «Documentos > Publicar»
  SG->>DOC_P1: elige el tipo: acta o resolución
  SG->>DOC_P1: completa título, fecha, gestión y etiquetas
  SG->>DOC_P1: sube el archivo PDF
  DOC_P1->>DOC_02: preparar(documento, PDF)
  DOC_02->>DOC_02: validar los campos
  DOC_02->>DOC_01: IRepositorio (guardar el documento sin publicar)
  DOC_01->>SRV_03: IGuardarArchivo (validar el formato y guardar el PDF)
  SRV_03-->>DOC_01: resultado
  alt A1. El archivo no es PDF
    DOC_01-->>DOC_02: archivo rechazado
    DOC_02-->>DOC_P1: lo rechaza
  else PDF válido
    DOC_01->>DOC_D1: guardar los datos del documento (aún no publicado)
    DOC_02-->>DOC_P1: pide revisar y confirmar la publicación
    SG->>DOC_P1: confirma o cancela
    alt A3. Cancela antes de confirmar
      DOC_P1-->>SG: el documento no se publica y no es visible
    else Confirma
      DOC_P1->>DOC_02: confirmarPublicacion(documento)
      DOC_02->>DOC_01: IRepositorio (publicar)
      DOC_01->>DOC_D1: marcar como publicado
      Note over DOC_01,DOC_D1: A2. Si es reservado (CU-14) no se muestra a los docentes
      DOC_01-->>DOC_02: publicado
      DOC_02-->>DOC_P1: documento publicado
      DOC_P1-->>SG: confirma la publicación
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| DOC-P1 Pantalla de publicación | Pantalla | DC-04 |
| DOC-02 Publicación de actas y resoluciones | Componente | DC-04 |
| DOC-01 Repositorio documental | Componente | DC-04 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| DOC-D1 Datos de los documentos | Datos | DC-04 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 4 (HU-33: título, tipo, fecha y gestión; etiquetas, sin carpetas) | Primeros 4 mensajes |
| Paso 5 y A1 (solo PDF) | Mensajes de validación y alt «A1» |
| Paso 6 y A3 (HU-33: visible solo tras confirmar) | Mensaje «pide revisar y confirmar» y alt «A3» |
| Paso 7 (HU-33: repositorio único) | Mensajes a DOC-01 y DOC-D1 en la rama «Confirma» |
| A2 (HU-33: los reservados no se muestran a los docentes) | Nota «A2» |

## Supuestos y puntos a confirmar

1. El PDF se guarda sin publicar hasta que la Secretaría General confirma. El caso de uso no dice dónde queda el archivo entre la validación y la confirmación; esta es una decisión de diseño.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-15-publicar-acta-o-resolucion.md y docs/secuencia/DS-15-publicar-acta-o-resolucion.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
