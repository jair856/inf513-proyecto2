# Diagrama de secuencia DS-17: Buscar documentos publicados

| Campo | Detalle |
|---|---|
| **ID** | DS-17 |
| **Caso de uso** | [CU-17 Buscar documentos publicados](../casos-de-uso/CU-17-buscar-documentos-publicados.md) |
| **Historias (Alta)** | HU-35 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-04 ([04-gestion-documental.md](../componentes/04-gestion-documental.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-17-buscar-documentos-publicados.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente busca actas, resoluciones y balances por palabra, tipo, fecha o etiqueta. El sistema busca solo entre los publicados y no reservados y los ordena del más reciente al más antiguo.

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant DOC_P3 as DOC-P3 Buscador de documentos
  participant DOC_05 as DOC-05 Búsqueda de documentos públicos
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant DOC_01 as DOC-01 Repositorio documental
  participant DOC_D1 as DOC-D1 Datos de los documentos
  DA->>DOC_P3: abre «Documentos»
  DA->>DOC_P3: escribe una palabra y aplica filtros de tipo, fecha o etiqueta
  DOC_P3->>DOC_05: buscar(palabra, filtros)
  DOC_05->>SEG_04: IControlAcceso (rol Docente Afiliado)
  SEG_04-->>DOC_05: permitido
  DOC_05->>DOC_01: IRepositorio (buscar solo entre documentos públicos)
  DOC_01->>DOC_D1: filtrar los publicados y no reservados
  DOC_D1-->>DOC_01: documentos
  alt A1. Sin resultados
    DOC_01-->>DOC_05: ninguno
    DOC_05-->>DOC_P3: sin resultados
    DOC_P3-->>DA: muestra un mensaje que lo indica
  else Con resultados
    DOC_01-->>DOC_05: documentos
    DOC_05-->>DOC_P3: resultados del más reciente al más antiguo
    DOC_P3-->>DA: muestra la lista
    DA->>DOC_P3: abre un documento
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| DOC-P3 Buscador de documentos | Pantalla | DC-04 |
| DOC-05 Búsqueda de documentos públicos | Componente | DC-04 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| DOC-01 Repositorio documental | Componente | DC-04 |
| DOC-D1 Datos de los documentos | Datos | DC-04 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-35: palabra, tipo, fecha o etiqueta) | Primeros 3 mensajes |
| Paso 3 (HU-35: solo documentos públicos, nunca los reservados) | Mensajes a DOC-01 y DOC-D1 |
| Paso 4 (HU-35: orden del más reciente al más antiguo) | Mensaje «resultados del más reciente al más antiguo» |
| Paso 5: abrir un documento | Último mensaje |
| A1. Sin resultados | Bloque alt «A1» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-17-buscar-documentos-publicados.md y docs/secuencia/DS-17-buscar-documentos-publicados.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
