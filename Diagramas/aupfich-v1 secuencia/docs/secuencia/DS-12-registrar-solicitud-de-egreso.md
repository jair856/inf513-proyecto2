# Diagrama de secuencia DS-12: Registrar solicitud de egreso

| Campo | Detalle |
|---|---|
| **ID** | DS-12 |
| **Caso de uso** | [CU-12 Registrar solicitud de egreso](../casos-de-uso/CU-12-registrar-solicitud-de-egreso.md) |
| **Historias (Alta)** | HU-20 |
| **Actor(es)** | Secretario/a de Hacienda (aviso a Presidente) |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-12-registrar-solicitud-de-egreso.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría de Hacienda registra una solicitud de egreso con su comprobante. La solicitud nace «Pendiente de autorización», no afecta el saldo y genera un aviso en el portal para Presidente.

## Diagrama

```mermaid
sequenceDiagram
  actor SH as Secretario/a de Hacienda
  participant FIN_P1 as FIN-P1 Pantallas de Hacienda
  participant FIN_06 as FIN-06 Solicitud de egresos
  participant SRV_03 as SRV-03 Gestión de archivos
  participant FIN_D4 as FIN-D4 Egresos
  participant SRV_02 as SRV-02 Avisos y notificaciones
  actor P as Presidente
  SH->>FIN_P1: abre «Egresos > Nueva solicitud»
  SH->>FIN_P1: completa fecha, concepto, monto y beneficiario
  SH->>FIN_P1: adjunta el comprobante (PDF o imagen)
  SH->>FIN_P1: presiona «Guardar»
  FIN_P1->>FIN_06: registrar(solicitud, comprobante)
  FIN_06->>FIN_06: validar campos obligatorios
  FIN_06->>SRV_03: IGuardarArchivo (validar tipo y guardar el comprobante)
  SRV_03-->>FIN_06: resultado
  alt A1. Falta un campo o el comprobante
    FIN_06-->>FIN_P1: no guarda y marca lo faltante
  else A2. Formato de archivo no permitido
    FIN_06-->>FIN_P1: rechaza el archivo
  else Datos y archivo válidos
    FIN_06->>FIN_D4: crear la solicitud «Pendiente de autorización» sin afectar el saldo
    FIN_06->>SRV_02: IAvisar (solicitud pendiente para Presidente)
    SRV_02-->>P: aviso en el portal
    FIN_06-->>FIN_P1: solicitud registrada
    FIN_P1-->>SH: confirma el registro
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a de Hacienda | Actor | — |
| FIN-P1 Pantallas de Hacienda | Pantalla | DC-03 |
| FIN-06 Solicitud de egresos | Componente | DC-03 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| FIN-D4 Egresos | Datos | DC-03 |
| SRV-02 Avisos y notificaciones | Servicio | DC-07 |
| Presidente | Actor | — |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 4 (HU-20: fecha, concepto, monto, beneficiario y comprobante) | Primeros 4 mensajes de SH |
| Paso 5, A1 y A2 | Mensajes de validación y alt «A1» / «A2» |
| Paso 6 (HU-20: nace «Pendiente de autorización» y no afecta el saldo) | Mensaje a FIN-D4 |
| Paso 7 (HU-20: Presidente recibe un aviso en el portal) | Mensajes a SRV-02 y a P |
| HU-20: Secretario/a de Hacienda solo registra, no autoriza | Ningún mensaje de SH llega a FIN-07 (ver DS-13) |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-12-registrar-solicitud-de-egreso.md y docs/secuencia/DS-12-registrar-solicitud-de-egreso.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
