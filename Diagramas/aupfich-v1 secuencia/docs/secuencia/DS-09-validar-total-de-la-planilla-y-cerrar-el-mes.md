# Diagrama de secuencia DS-09: Validar total de la planilla y cerrar el mes

| Campo | Detalle |
|---|---|
| **ID** | DS-09 |
| **Caso de uso** | [CU-09 Validar total de la planilla y cerrar el mes](../casos-de-uso/CU-09-validar-total-de-la-planilla-y-cerrar-el-mes.md) |
| **Historias (Alta)** | HU-15 |
| **Actor(es)** | Secretario/a de Hacienda |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-09-validar-total-de-la-planilla-y-cerrar-el-mes.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría de Hacienda ingresa el total impreso de la planilla y el sistema lo compara con la suma digitada. Solo si coinciden se puede cerrar el mes, y un mes cerrado no se modifica.

## Diagrama

```mermaid
sequenceDiagram
  actor SH as Secretario/a de Hacienda
  participant FIN_P1 as FIN-P1 Pantallas de Hacienda
  participant FIN_02 as FIN-02 Cierre de mes
  participant FIN_D1 as FIN-D1 Aportes por docente y mes
  participant FIN_D2 as FIN-D2 Meses cerrados
  SH->>FIN_P1: abre el cierre del mes
  FIN_P1->>FIN_02: iniciarCierre(mes)
  FIN_02-->>FIN_P1: pide el total impreso de la planilla
  SH->>FIN_P1: ingresa el total
  FIN_P1->>FIN_02: validar(total)
  FIN_02->>FIN_D1: sumar los aportes digitados del mes
  FIN_D1-->>FIN_02: suma
  alt A1. La suma no coincide
    FIN_02-->>FIN_P1: muestra la diferencia y no permite cerrar el mes
    FIN_P1-->>SH: debe corregir en CU-08 y repetir la validación
  else La suma coincide
    FIN_02-->>FIN_P1: habilita «Cerrar mes»
    SH->>FIN_P1: cierra el mes
    FIN_P1->>FIN_02: cerrarMes(mes)
    FIN_02->>FIN_D2: marcar el mes como cerrado (total y fecha de cierre)
    FIN_02-->>FIN_P1: mes cerrado, sin posibilidad de modificarlo
    FIN_P1-->>SH: confirma el cierre
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a de Hacienda | Actor | — |
| FIN-P1 Pantallas de Hacienda | Pantalla | DC-03 |
| FIN-02 Cierre de mes | Componente | DC-03 |
| FIN-D1 Aportes por docente y mes | Datos | DC-03 |
| FIN-D2 Meses cerrados | Datos | DC-03 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3 (HU-15: pide el total impreso) | Primeros 4 mensajes |
| Paso 4: suma y comparación | Mensajes a FIN-D1 y bloque alt |
| A1 (HU-15: muestra la diferencia y no permite cerrar) | Rama «A1» |
| Pasos 5 a 7 (HU-15: una vez cerrado no se modifica) | Rama «La suma coincide» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-09-validar-total-de-la-planilla-y-cerrar-el-mes.md y docs/secuencia/DS-09-validar-total-de-la-planilla-y-cerrar-el-mes.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
