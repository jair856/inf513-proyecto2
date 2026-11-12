# Diagrama de secuencia DS-27: Notificar por correo la resolución de un trámite

| Campo | Detalle |
|---|---|
| **ID** | DS-27 |
| **Caso de uso** | [CU-27 Notificar por correo la resolución de un trámite](../casos-de-uso/CU-27-notificar-por-correo-la-resolucion-de-un-tramite.md) |
| **Historias (Alta)** | HU-55 |
| **Actor(es)** | Docente Afiliado (receptor del aviso) |
| **Diagrama de componentes** | DC-06 ([06-tramites-gremiales.md](../componentes/06-tramites-gremiales.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-27-notificar-por-correo-la-resolucion-de-un-tramite.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Cuando un trámite se resuelve (CU-25 o CU-26), el sistema envía un correo a la dirección registrada del docente y muestra el mismo aviso en el portal. Si el correo falla, el aviso del portal se muestra igual.

## Diagrama

```mermaid
sequenceDiagram
  participant TRA_05 as TRA-05 Resolución de certificaciones
  participant TRA_06 as TRA-06 Resolución de reclamos
  participant TRA_07 as TRA-07 Notificación de resolución
  participant PAD_D1 as PAD-D1 Padrón de afiliados
  participant SRV_02 as SRV-02 Avisos y notificaciones
  participant CORREO as Servidor de correo electrónico (sistema externo)
  actor DA as Docente Afiliado
  alt Resuelto por CU-25 (certificación)
    TRA_05->>TRA_07: notificar la resolución
  else Resuelto por CU-26 (reclamo)
    TRA_06->>TRA_07: notificar la resolución
  end
  TRA_07->>TRA_07: preparar el aviso con número de seguimiento, tipo y nuevo estado
  TRA_07->>PAD_D1: leer el correo registrado en el perfil del docente
  PAD_D1-->>TRA_07: correo del docente
  TRA_07->>SRV_02: IAvisar (correo y aviso en el portal)
  SRV_02->>CORREO: enviar el correo
  alt A1. El correo no se puede enviar
    CORREO-->>SRV_02: error de envío
  else Correo enviado
    CORREO-->>SRV_02: enviado
    CORREO-->>DA: correo con número de seguimiento, tipo de trámite y nuevo estado
  end
  SRV_02-->>DA: muestra el mismo aviso en el portal
  Note over SRV_02,DA: El aviso del portal se muestra aunque el correo falle
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| TRA-05 Resolución de certificaciones | Componente | DC-06 |
| TRA-06 Resolución de reclamos | Componente | DC-06 |
| TRA-07 Notificación de resolución | Componente | DC-06 |
| PAD-D1 Padrón de afiliados | Datos | DC-02 |
| SRV-02 Avisos y notificaciones | Servicio | DC-07 |
| Servidor de correo electrónico (sistema externo) | Otro participante | — |
| Docente Afiliado | Actor | — |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1: el trámite cambia de estado (CU-25 o CU-26) | Bloque alt inicial |
| Paso 2 (HU-55: el correo va a la dirección del perfil) | Mensaje a PAD-D1 |
| Paso 3 (HU-55: indica número de seguimiento, tipo y nuevo estado) | Mensajes a SRV-02 y al correo |
| Paso 4 (HU-55: el aviso también aparece en el portal) | Mensaje final a DA |
| A1. El correo no se puede enviar | Bloque alt «A1» y nota |

## Supuestos y puntos a confirmar

1. HU-55 habla de trámites «rechazados» (HU-54, Media) y de cambiar el correo (HU-12, Media). En V1 se notifican solo las resoluciones y se usa el correo registrado en CU-05.
2. El servidor de correo no es un actor: se dibuja como participante externo.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-27-notificar-por-correo-la-resolucion-de-un-tramite.md y docs/secuencia/DS-27-notificar-por-correo-la-resolucion-de-un-tramite.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
