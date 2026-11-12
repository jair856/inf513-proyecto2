# Diagrama de secuencia DS-08: Digitar aportes de la planilla mensual DAF

| Campo | Detalle |
|---|---|
| **ID** | DS-08 |
| **Caso de uso** | [CU-08 Digitar aportes de la planilla mensual DAF](../casos-de-uso/CU-08-digitar-aportes-de-la-planilla-mensual-daf.md) |
| **Historias (Alta)** | HU-14 |
| **Actor(es)** | Secretario/a de Hacienda |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-08-digitar-aportes-de-la-planilla-mensual-daf.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría de Hacienda digita, docente por docente, los aportes de la planilla impresa de la DAF. El sistema impide repetir un mes para el mismo docente y modificar un mes cerrado, y deja en auditoría quién digitó cada aporte.

## Diagrama

```mermaid
sequenceDiagram
  actor SH as Secretario/a de Hacienda
  participant FIN_P1 as FIN-P1 Pantallas de Hacienda
  participant FIN_01 as FIN-01 Planilla mensual DAF
  participant FIN_02 as FIN-02 Cierre de mes
  participant PAD_03 as PAD-03 Búsqueda de docentes
  participant FIN_D1 as FIN-D1 Aportes por docente y mes
  participant SRV_01 as SRV-01 Auditoría
  SH->>FIN_P1: abre «Aportes > Planilla mensual» y elige mes y año
  FIN_P1->>FIN_01: abrirPlanilla(mes, año)
  FIN_01->>FIN_02: ¿mes cerrado?
  FIN_02-->>FIN_01: estado del mes
  alt A2. Mes cerrado
    FIN_01-->>FIN_P1: no permite registrar ni modificar aportes de ese mes
  else Mes abierto
    loop Por cada docente de la planilla
      FIN_01->>PAD_03: IBuscarDocente (CU-07)
      PAD_03-->>FIN_01: docente seleccionado
      FIN_01-->>FIN_P1: muestra los datos del docente
      SH->>FIN_P1: registra el monto (cuota fija de 100 Bs/mes)
      FIN_P1->>FIN_01: registrarAporte(docente, mes, monto)
      FIN_01->>FIN_D1: ¿ya existe un aporte de ese docente en ese mes?
      FIN_D1-->>FIN_01: resultado
      alt A1. Mes ya registrado para ese docente
        FIN_01-->>FIN_P1: rechaza el aporte
      else Aporte nuevo
        FIN_01->>FIN_D1: guardar el aporte
        FIN_01->>SRV_01: registrar quién lo digitó y cuándo
        FIN_01-->>FIN_P1: aporte registrado
      end
    end
    Note over FIN_P1,FIN_01: Al terminar la planilla continúa con CU-09 (DS-09)
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a de Hacienda | Actor | — |
| FIN-P1 Pantallas de Hacienda | Pantalla | DC-03 |
| FIN-01 Planilla mensual DAF | Componente | DC-03 |
| FIN-02 Cierre de mes | Componente | DC-03 |
| PAD-03 Búsqueda de docentes | Componente | DC-02 |
| FIN-D1 Aportes por docente y mes | Datos | DC-03 |
| SRV-01 Auditoría | Servicio | DC-07 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1 y A2 (mes cerrado) | Primeros mensajes y bloque alt «A2» |
| Paso 2 (HU-14: selecciona al docente con la búsqueda rápida) | Mensaje a PAD-03 |
| Pasos 3 y 4 (HU-14: cuota fija de 100 Bs/mes, RN-08) | Mensajes «muestra los datos» y «registra el monto» |
| Paso 5 y A1 (HU-14: no repetir mes para el mismo docente) | Mensaje a FIN-D1 y bloque alt «A1» |
| Paso 6 (HU-14: auditoría de quién digitó y cuándo) | Mensaje a SRV-01 |
| Paso 7: repetir por cada docente | Bloque loop y nota |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-08-digitar-aportes-de-la-planilla-mensual-daf.md y docs/secuencia/DS-08-digitar-aportes-de-la-planilla-mensual-daf.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
