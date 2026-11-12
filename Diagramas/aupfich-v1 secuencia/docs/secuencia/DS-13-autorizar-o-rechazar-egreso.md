# Diagrama de secuencia DS-13: Autorizar o rechazar egreso

| Campo | Detalle |
|---|---|
| **ID** | DS-13 |
| **Caso de uso** | [CU-13 Autorizar o rechazar egreso](../casos-de-uso/CU-13-autorizar-o-rechazar-egreso.md) |
| **Historias (Alta)** | HU-22, HU-23 |
| **Actor(es)** | Presidente |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-13-autorizar-o-rechazar-egreso.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Presidente revisa una solicitud de egreso pendiente y la autoriza (descuenta del saldo y queda bloqueada) o la rechaza con motivo obligatorio. Ambas decisiones quedan en auditoría. Otro cargo no puede decidir.

## Diagrama

```mermaid
sequenceDiagram
  actor P as Presidente
  actor SH as Secretario/a de Hacienda
  participant FIN_P2 as FIN-P2 Pantallas de Presidente
  participant FIN_07 as FIN-07 Autorización de egresos
  participant FIN_D4 as FIN-D4 Egresos
  participant FIN_D5 as FIN-D5 Saldo
  participant SRV_01 as SRV-01 Auditoría
  P->>FIN_P2: ve el aviso y abre las solicitudes pendientes
  FIN_P2->>FIN_07: listarPendientes()
  FIN_07->>FIN_D4: leer las solicitudes «Pendiente de autorización»
  FIN_D4-->>FIN_07: solicitudes
  FIN_07-->>FIN_P2: lista
  P->>FIN_P2: selecciona una solicitud y revisa sus datos y el comprobante
  alt Autorizar
    P->>FIN_P2: elige «Autorizar»
    FIN_P2->>FIN_07: autorizar(solicitud)
    FIN_07->>FIN_D4: estado «Autorizado» y bloquear la solicitud
    FIN_07->>FIN_D5: descontar el monto del saldo
    FIN_07->>SRV_01: registrar la decisión con fecha y cargo responsable
    FIN_07-->>FIN_P2: solicitud autorizada y bloqueada
  else A1. Rechazar
    P->>FIN_P2: elige «Rechazar» y escribe el motivo
    FIN_P2->>FIN_07: rechazar(solicitud, motivo)
    alt A2. Rechazo sin motivo
      FIN_07-->>FIN_P2: no permite rechazar
    else Con motivo
      FIN_07->>FIN_D4: estado «Rechazado» y guardar el motivo (no descuenta del saldo)
      FIN_07->>SRV_01: registrar la decisión
      FIN_07-->>FIN_P2: rechazo registrado
    end
  end
  opt A3. Otro cargo intenta autorizar o rechazar
    SH->>FIN_P2: intenta autorizar o rechazar
    FIN_P2->>FIN_07: autorizar(solicitud)
    FIN_07-->>FIN_P2: acceso denegado (solo Presidente)
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Presidente | Actor | — |
| Secretario/a de Hacienda | Actor | — |
| FIN-P2 Pantallas de Presidente | Pantalla | DC-03 |
| FIN-07 Autorización de egresos | Componente | DC-03 |
| FIN-D4 Egresos | Datos | DC-03 |
| FIN-D5 Saldo | Datos | DC-03 |
| SRV-01 Auditoría | Servicio | DC-07 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3: ver pendientes, seleccionar y revisar | Primeros 6 mensajes |
| Pasos 4 a 7 (HU-22: «Autorizado», descuenta del saldo, auditoría, no se modifica) | Rama «Autorizar» |
| A1 y A2 (HU-23: el rechazo exige motivo, no descuenta del saldo, auditoría) | Rama «A1. Rechazar» y alt «A2» |
| HU-23: Secretario/a de Hacienda puede ver el motivo | Motivo guardado en FIN-D4 (la consulta del motivo no tiene CU en V1) |
| A3 (HU-22: Presidente es el único cargo que autoriza) | Bloque opt «A3» |

## Supuestos y puntos a confirmar

1. Que Secretario/a de Hacienda vea el motivo de rechazo (HU-23) se resuelve con los datos de FIN-D4, pero ninguna historia Alta crea una pantalla para consultar egresos. Confirmar dónde lo verá.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-13-autorizar-o-rechazar-egreso.md y docs/secuencia/DS-13-autorizar-o-rechazar-egreso.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
