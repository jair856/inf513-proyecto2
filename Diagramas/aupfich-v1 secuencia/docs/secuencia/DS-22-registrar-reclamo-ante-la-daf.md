# Diagrama de secuencia DS-22: Registrar reclamo ante la DAF

| Campo | Detalle |
|---|---|
| **ID** | DS-22 |
| **Caso de uso** | [CU-22 Registrar reclamo ante la DAF](../casos-de-uso/CU-22-registrar-reclamo-ante-la-daf.md) |
| **Historias (Alta)** | HU-49 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-22-registrar-reclamo-ante-la-daf.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente registra un reclamo por un descuento omitido o incorrecto. Elige los meses afectados desde su historial de aportes (CU-10), describe el problema y recibe un número de seguimiento con estado «Recibido».

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant TRA_P1 as TRA-P1 Pantallas del docente
  participant TRA_03 as TRA-03 Registro de reclamo ante la DAF
  participant FIN_03 as FIN-03 Consulta de aportes
  participant SRV_03 as SRV-03 Gestión de archivos
  participant TRA_D1 as TRA-D1 Trámites
  DA->>TRA_P1: abre «Trámites > Reclamo DAF»
  TRA_P1->>TRA_03: iniciar(docente de la sesión)
  TRA_03->>FIN_03: IHistorialAportes (CU-10)
  FIN_03-->>TRA_03: aportes del docente
  TRA_03-->>TRA_P1: historial de aportes
  TRA_P1-->>DA: muestra el historial de aportes
  DA->>TRA_P1: selecciona el o los meses afectados
  DA->>TRA_P1: escribe la descripción del problema
  DA->>TRA_P1: adjunta un respaldo (opcional)
  DA->>TRA_P1: envía el reclamo
  TRA_P1->>TRA_03: enviar(meses, descripción, respaldo)
  TRA_03->>TRA_03: validar meses y descripción
  alt A1. No elige ningún mes o la descripción está vacía
    TRA_03-->>TRA_P1: no envía el reclamo
  else Datos completos
    opt Hay respaldo
      TRA_03->>SRV_03: IGuardarArchivo (guardar el respaldo)
    end
    TRA_03->>TRA_D1: guardar el reclamo con nombre y código, número de seguimiento y estado «Recibido»
    TRA_03-->>TRA_P1: número de seguimiento
    TRA_P1-->>DA: muestra el número de seguimiento
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| TRA-P1 Pantallas del docente | Pantalla | DC-06 |
| TRA-03 Registro de reclamo ante la DAF | Componente | DC-06 |
| FIN-03 Consulta de aportes | Componente | DC-03 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| TRA-D1 Trámites | Datos | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-49: meses desde mi historial de aportes, HU-17) | Mensajes a FIN-03 y «muestra el historial de aportes» |
| Pasos 3 a 5 (HU-49: meses, descripción y respaldo opcional) | Mensajes de DA |
| Pasos 6 y 7 (HU-49 y RN-03: identificado con nombre y código; número de seguimiento «Recibido») | Rama «Datos completos» |
| A1. Sin mes o sin descripción | Bloque alt «A1» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-22-registrar-reclamo-ante-la-daf.md y docs/secuencia/DS-22-registrar-reclamo-ante-la-daf.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
