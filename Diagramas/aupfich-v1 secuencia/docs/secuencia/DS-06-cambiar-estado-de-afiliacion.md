# Diagrama de secuencia DS-06: Cambiar estado de afiliación

| Campo | Detalle |
|---|---|
| **ID** | DS-06 |
| **Caso de uso** | [CU-06 Cambiar estado de afiliación](../casos-de-uso/CU-06-cambiar-estado-de-afiliacion.md) |
| **Historias (Alta)** | HU-08 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-02 ([02-padron-de-afiliados.md](../componentes/02-padron-de-afiliados.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-06-cambiar-estado-de-afiliacion.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General cambia el estado de afiliación de un docente elegido con la búsqueda (CU-07), con confirmación y con historial de fecha, estado anterior, nuevo estado y responsable.

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant PAD_P1 as PAD-P1 Pantallas del padrón
  participant PAD_02 as PAD-02 Estado de afiliación
  participant PAD_03 as PAD-03 Búsqueda de docentes
  participant PAD_D1 as PAD-D1 Padrón de afiliados
  participant PAD_D2 as PAD-D2 Historial de estado
  SG->>PAD_P1: abre «Cambiar estado de afiliación»
  PAD_P1->>PAD_02: iniciarCambio()
  PAD_02->>PAD_03: IBuscarDocente (CU-07)
  Note over PAD_02,PAD_03: El detalle de la búsqueda está en DS-07
  PAD_03-->>PAD_02: docente seleccionado
  PAD_02->>PAD_D1: leer el estado actual del docente
  PAD_D1-->>PAD_02: estado actual
  PAD_02-->>PAD_P1: muestra el estado actual
  SG->>PAD_P1: elige el nuevo estado (Activo o Inactivo)
  PAD_P1->>PAD_02: cambiarEstado(nuevo estado)
  alt A2. El docente ya tiene el estado elegido
    PAD_02-->>PAD_P1: lo informa y no registra cambio
  else Estado distinto
    PAD_02-->>PAD_P1: pide confirmación
    SG->>PAD_P1: confirma o cancela
    alt A1. Cancela la confirmación
      PAD_P1-->>SG: no se aplica ningún cambio
    else Confirma
      PAD_P1->>PAD_02: aplicar(nuevo estado)
      PAD_02->>PAD_D1: actualizar el estado del docente
      PAD_02->>PAD_D2: guardar fecha, estado anterior, nuevo estado y responsable
      PAD_02-->>PAD_P1: cambio aplicado
      PAD_P1-->>SG: confirma el cambio
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| PAD-P1 Pantallas del padrón | Pantalla | DC-02 |
| PAD-02 Estado de afiliación | Componente | DC-02 |
| PAD-03 Búsqueda de docentes | Componente | DC-02 |
| PAD-D1 Padrón de afiliados | Datos | DC-02 |
| PAD-D2 Historial de estado | Datos | DC-02 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1: abrir la pantalla | Primeros 2 mensajes |
| Paso 2 (HU-08: se elige con la búsqueda rápida) | Mensaje a PAD-03 y nota hacia DS-07 |
| Paso 3: mostrar el estado actual | Mensajes con PAD-D1 y a PAD-P1 |
| Pasos 4 a 6 (HU-08: pide confirmación) | Rama «Estado distinto» |
| A1 y A2 | Bloques alt «A1» y «A2» |
| Paso 7 (HU-08: guarda fecha, estado anterior, nuevo estado y responsable) | Mensaje a PAD-D2 |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-06-cambiar-estado-de-afiliacion.md y docs/secuencia/DS-06-cambiar-estado-de-afiliacion.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
