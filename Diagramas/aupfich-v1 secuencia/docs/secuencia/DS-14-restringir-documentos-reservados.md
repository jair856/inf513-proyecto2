# Diagrama de secuencia DS-14: Restringir documentos reservados

| Campo | Detalle |
|---|---|
| **ID** | DS-14 |
| **Caso de uso** | [CU-14 Restringir documentos reservados](../casos-de-uso/CU-14-restringir-documentos-reservados.md) |
| **Historias (Alta)** | HU-32 |
| **Actor(es)** | Presidente |
| **Diagrama de componentes** | DC-04 ([04-gestion-documental.md](../componentes/04-gestion-documental.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-14-restringir-documentos-reservados.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Presidente marca un documento como reservado (y opcionalmente habilita cargos) o le quita esa condición. Los reservados desaparecen de los listados y búsquedas del Docente Afiliado y cada cambio queda en auditoría.

## Diagrama

```mermaid
sequenceDiagram
  actor P as Presidente
  participant DOC_P2 as DOC-P2 Pantalla de documentos reservados
  participant DOC_04 as DOC-04 Restricción de documentos reservados
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant DOC_01 as DOC-01 Repositorio documental
  participant DOC_D1 as DOC-D1 Datos de los documentos
  participant SRV_01 as SRV-01 Auditoría
  P->>DOC_P2: abre la lista de documentos y selecciona uno
  P->>DOC_P2: marca la opción «Reservado»
  P->>DOC_P2: habilita, si quiere, los cargos que podrán abrirlo
  DOC_P2->>DOC_04: marcarReservado(documento, cargos habilitados)
  DOC_04->>SEG_04: IControlAcceso (¿el rol es Presidente?)
  alt A2. Otro rol intenta marcar o quitar la condición
    SEG_04-->>DOC_04: no permitido
    DOC_04-->>DOC_P2: niega el acceso
  else Es Presidente (RN-05)
    SEG_04-->>DOC_04: permitido
    DOC_04->>DOC_01: IRepositorio (marcar el documento como reservado)
    DOC_01->>DOC_D1: guardar la condición y los cargos habilitados
    DOC_01-->>DOC_04: documento oculto en listados y búsquedas del Docente Afiliado
    DOC_04->>SRV_01: registrar el cambio
    DOC_04-->>DOC_P2: confirma
  end
  opt A1. Quitar la condición de reservado
    P->>DOC_P2: desmarca «Reservado»
    DOC_P2->>DOC_04: liberar(documento)
    DOC_04->>DOC_01: IRepositorio (marcar el documento como no reservado)
    DOC_01->>DOC_D1: guardar la condición
    DOC_04->>SRV_01: registrar el cambio
    DOC_04-->>DOC_P2: el documento vuelve a su visibilidad normal
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Presidente | Actor | — |
| DOC-P2 Pantalla de documentos reservados | Pantalla | DC-04 |
| DOC-04 Restricción de documentos reservados | Componente | DC-04 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| DOC-01 Repositorio documental | Componente | DC-04 |
| DOC-D1 Datos de los documentos | Datos | DC-04 |
| SRV-01 Auditoría | Servicio | DC-07 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3 (HU-32: cargos que ella habilite expresamente) | Primeros 3 mensajes |
| A2 (HU-32: solo Presidente marca o quita la condición, RN-05) | Bloque alt «A2» / «Es Presidente» |
| Pasos 4 y 5 (HU-32: no aparecen en listados ni búsquedas del Docente Afiliado) | Mensajes a DOC-01 y DOC-D1 |
| Paso 6 (HU-32: auditoría de cada cambio) | Mensaje a SRV-01 |
| A1. Quitar la condición | Bloque opt «A1» |

## Supuestos y puntos a confirmar

1. En V1 la restricción aplica a actas y resoluciones; la correspondencia (HU-29) es Media.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-14-restringir-documentos-reservados.md y docs/secuencia/DS-14-restringir-documentos-reservados.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
