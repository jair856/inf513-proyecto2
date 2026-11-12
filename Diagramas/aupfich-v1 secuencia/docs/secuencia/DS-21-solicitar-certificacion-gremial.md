# Diagrama de secuencia DS-21: Solicitar certificación gremial

| Campo | Detalle |
|---|---|
| **ID** | DS-21 |
| **Caso de uso** | [CU-21 Solicitar certificación gremial](../casos-de-uso/CU-21-solicitar-certificacion-gremial.md) |
| **Historias (Alta)** | HU-48 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-21-solicitar-certificacion-gremial.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente solicita una certificación gremial. Nombre y código salen de la sesión (sin opción anónima). Si solo necesita acreditar aportes al día, el sistema sugiere el certificado automático (CU-11). La solicitud recibe un número de seguimiento y estado «Recibido».

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant TRA_P1 as TRA-P1 Pantallas del docente
  participant TRA_02 as TRA-02 Solicitud de certificación
  participant FIN_04 as FIN-04 Emisión de certificado con QR
  participant SRV_03 as SRV-03 Gestión de archivos
  participant TRA_D1 as TRA-D1 Trámites
  DA->>TRA_P1: abre «Trámites > Certificación gremial»
  TRA_P1->>TRA_02: iniciar(docente de la sesión)
  TRA_02-->>TRA_P1: formulario con nombre y código tomados de la sesión
  DA->>TRA_P1: elige el tipo de certificación y escribe el motivo
  DA->>TRA_P1: adjunta un respaldo (opcional)
  opt El motivo es solo acreditar aportes al día
    TRA_P1->>TRA_02: validarMotivo(motivo)
    TRA_02->>FIN_04: ICertificado (sugerir el certificado automático)
    FIN_04-->>TRA_02: certificado disponible
    TRA_02-->>TRA_P1: sugerencia
    TRA_P1-->>DA: sugiere el certificado automático
    opt A1. El docente acepta la sugerencia
      DA->>TRA_P1: acepta
      TRA_P1-->>DA: lo lleva a CU-11 (termina este caso de uso)
    end
  end
  DA->>TRA_P1: envía la solicitud
  TRA_P1->>TRA_02: enviar(tipo, motivo, respaldo)
  TRA_02->>TRA_02: validar tipo y motivo
  alt A2. Falta el tipo o el motivo
    TRA_02-->>TRA_P1: no envía la solicitud
  else Datos completos
    opt Hay respaldo
      TRA_02->>SRV_03: IGuardarArchivo (guardar el respaldo)
    end
    TRA_02->>TRA_D1: guardar el trámite con número de seguimiento y estado «Recibido»
    TRA_02-->>TRA_P1: número de seguimiento
    TRA_P1-->>DA: muestra el número de seguimiento
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| TRA-P1 Pantallas del docente | Pantalla | DC-06 |
| TRA-02 Solicitud de certificación | Componente | DC-06 |
| FIN-04 Emisión de certificado con QR | Componente | DC-03 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| TRA-D1 Trámites | Datos | DC-06 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-48 y RN-03: nombre y código de la sesión, sin opción anónima) | Primeros 3 mensajes |
| Pasos 3 y 4 (HU-48: tipo, motivo y respaldo opcional) | Mensajes de DA con el formulario |
| Paso 5 y A1 (HU-48: sugiere el certificado automático) | Bloque opt «El motivo es solo acreditar aportes al día» |
| Pasos 6 y 7 y A2 (HU-48: número de seguimiento con estado «Recibido») | Mensajes finales y alt «A2» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-21-solicitar-certificacion-gremial.md y docs/secuencia/DS-21-solicitar-certificacion-gremial.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
