# Diagrama de secuencia DS-07: Buscar docente

| Campo | Detalle |
|---|---|
| **ID** | DS-07 |
| **Caso de uso** | [CU-07 Buscar docente](../casos-de-uso/CU-07-buscar-docente.md) |
| **Historias (Alta)** | HU-10 |
| **Actor(es)** | Secretario/a General, Secretario/a de Hacienda, Presidente |
| **Diagrama de componentes** | DC-02 ([02-padron-de-afiliados.md](../componentes/02-padron-de-afiliados.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-07-buscar-docente.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Un actor de la directiva escribe un nombre, apellido o CI y el sistema sugiere docentes desde el tercer carácter. El docente elegido se devuelve al caso de uso que lo invocó (CU-06 o CU-08). El Docente Afiliado no puede usar esta búsqueda.

## Diagrama

```mermaid
sequenceDiagram
  actor D as Secretario/a General, Secretario/a de Hacienda o Presidente
  actor DA as Docente Afiliado
  participant PAD_P2 as PAD-P2 Buscador de docentes
  participant PAD_03 as PAD-03 Búsqueda de docentes
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant PAD_D1 as PAD-D1 Padrón de afiliados
  D->>PAD_P2: escribe un nombre, apellido o CI
  PAD_P2->>PAD_03: buscar(texto)
  alt Menos de 3 caracteres
    PAD_03-->>PAD_P2: sin sugerencias todavía
  else Desde el tercer carácter
    PAD_03->>PAD_D1: buscar coincidencias por nombre, apellido o CI
    PAD_D1-->>PAD_03: docentes
    alt A1. Sin resultados
      PAD_03-->>PAD_P2: «No se encontraron docentes»
    else Con resultados
      PAD_03-->>PAD_P2: sugerencias
      PAD_P2-->>D: muestra las sugerencias
      D->>PAD_P2: selecciona un resultado
      Note over PAD_P2,PAD_03: El docente seleccionado se devuelve al caso de uso que lo invocó (CU-06 o CU-08)
    end
  end
  opt A2. Un Docente Afiliado intenta usar la búsqueda
    DA->>PAD_P2: intenta buscar
    PAD_P2->>PAD_03: buscar(texto)
    PAD_03->>SEG_04: IControlAcceso (¿el rol puede buscar?)
    SEG_04-->>PAD_03: no permitido
    PAD_03-->>PAD_P2: niega el acceso
    PAD_P2-->>DA: acceso denegado (solo ve su propio perfil)
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General, Secretario/a de Hacienda o Presidente | Actor | — |
| Docente Afiliado | Actor | — |
| PAD-P2 Buscador de docentes | Pantalla | DC-02 |
| PAD-03 Búsqueda de docentes | Componente | DC-02 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| PAD-D1 Padrón de afiliados | Datos | DC-02 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1: el actor escribe | Primer mensaje |
| Paso 2 (HU-10: autocompletado desde el tercer carácter) | Bloque alt «Menos de 3 caracteres» / «Desde el tercer carácter» |
| Pasos 3 y 4: elegir y devolver el docente | Mensajes finales y nota |
| A1. Sin resultados | Bloque alt «A1» |
| A2 (HU-10: el Docente Afiliado no accede a la búsqueda) | Bloque opt «A2» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-07-buscar-docente.md y docs/secuencia/DS-07-buscar-docente.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
