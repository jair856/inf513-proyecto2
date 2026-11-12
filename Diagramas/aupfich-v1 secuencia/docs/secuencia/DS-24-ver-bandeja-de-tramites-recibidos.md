# Diagrama de secuencia DS-24: Ver bandeja de trámites recibidos

| Campo | Detalle |
|---|---|
| **ID** | DS-24 |
| **Caso de uso** | [CU-24 Ver bandeja de trámites recibidos](../casos-de-uso/CU-24-ver-bandeja-de-tramites-recibidos.md) |
| **Historias (Alta)** | HU-51 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-24-ver-bandeja-de-tramites-recibidos.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General ve los trámites recibidos del más antiguo al más reciente, los filtra por tipo y estado y, al abrir uno nuevo, lo pasa a «En revisión». Luego continúa con CU-25 (certificación) o CU-26 (reclamo).

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant TRA_P2 as TRA-P2 Pantallas de Secretaría General
  participant TRA_04 as TRA-04 Bandeja de trámites
  participant TRA_D1 as TRA-D1 Trámites
  participant TRA_05 as TRA-05 Resolución de certificaciones
  participant TRA_06 as TRA-06 Resolución de reclamos
  SG->>TRA_P2: abre «Bandeja de trámites»
  TRA_P2->>TRA_04: listar()
  TRA_04->>TRA_D1: leer los trámites del más antiguo al más reciente
  TRA_D1-->>TRA_04: trámites
  TRA_04-->>TRA_P2: lista ordenada por antigüedad
  SG->>TRA_P2: filtra por tipo y por estado
  TRA_P2->>TRA_04: filtrar(tipo, estado)
  TRA_04->>TRA_D1: leer los trámites con ese filtro
  TRA_D1-->>TRA_04: trámites
  alt A1. Sin trámites con el filtro elegido
    TRA_04-->>TRA_P2: ninguno
    TRA_P2-->>SG: muestra un mensaje que lo indica
  else Con trámites
    TRA_04-->>TRA_P2: lista filtrada
    SG->>TRA_P2: abre un trámite
    TRA_P2->>TRA_04: abrir(trámite)
    opt El trámite estaba en «Recibido»
      TRA_04->>TRA_D1: cambiar el estado a «En revisión»
    end
    TRA_04-->>TRA_P2: detalle del trámite
    alt Es una certificación
      TRA_04->>TRA_05: continúa con CU-25
    else Es un reclamo
      TRA_04->>TRA_06: continúa con CU-26
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| TRA-P2 Pantallas de Secretaría General | Pantalla | DC-06 |
| TRA-04 Bandeja de trámites | Componente | DC-06 |
| TRA-D1 Trámites | Datos | DC-06 |
| TRA-05 Resolución de certificaciones | Componente | DC-06 |
| TRA-06 Resolución de reclamos | Componente | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 2 (HU-51: orden de antigüedad) | Mensajes iniciales de listado |
| Paso 3 (HU-51: filtrar por tipo y estado) y A1 | Mensajes de filtro y alt «A1» |
| Paso 5 (HU-51: al abrir un trámite nuevo pasa a «En revisión») | Bloque opt «El trámite estaba en Recibido» |
| Paso 6: continuar con CU-25 o CU-26 | Bloque alt «Es una certificación» / «Es un reclamo» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-24-ver-bandeja-de-tramites-recibidos.md y docs/secuencia/DS-24-ver-bandeja-de-tramites-recibidos.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
