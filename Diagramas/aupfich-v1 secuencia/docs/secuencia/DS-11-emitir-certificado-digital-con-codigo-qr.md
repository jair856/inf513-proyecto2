# Diagrama de secuencia DS-11: Emitir certificado digital con código QR

| Campo | Detalle |
|---|---|
| **ID** | DS-11 |
| **Caso de uso** | [CU-11 Emitir certificado digital con código QR](../casos-de-uso/CU-11-emitir-certificado-digital-con-codigo-qr.md) |
| **Historias (Alta)** | HU-19 |
| **Actor(es)** | Docente Afiliado |
| **Diagrama de componentes** | DC-03 ([03-aportes-y-finanzas.md](../componentes/03-aportes-y-finanzas.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-11-emitir-certificado-digital-con-codigo-qr.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El docente emite su certificado de aportes al día solo si no tiene cuotas pendientes. El PDF lleva un código QR que apunta a una página de verificación en la web. Se muestra también cómo se verifica el QR.

## Diagrama

```mermaid
sequenceDiagram
  actor DA as Docente Afiliado
  participant FIN_P3 as FIN-P3 Pantallas del docente
  participant FIN_04 as FIN-04 Emisión de certificado con QR
  participant FIN_03 as FIN-03 Consulta de aportes
  participant FIN_D3 as FIN-D3 Certificados emitidos
  participant V as Persona que verifica el certificado
  participant FIN_P4 as FIN-P4 Página pública de verificación
  participant FIN_05 as FIN-05 Verificación de certificado
  DA->>FIN_P3: abre «Certificado de aportes al día»
  FIN_P3->>FIN_04: verificarEstado(docente de la sesión)
  FIN_04->>FIN_03: consultar las cuotas (100 Bs/mes)
  FIN_03-->>FIN_04: cuotas conciliadas y pendientes
  alt A1. Hay meses pendientes
    FIN_04-->>FIN_P3: deshabilita el botón y entrega el detalle de las cuotas no conciliadas
    FIN_P3-->>DA: muestra la alerta con el detalle
  else El docente está al día
    FIN_04-->>FIN_P3: habilita «Emitir certificado»
    DA->>FIN_P3: presiona «Emitir certificado»
    FIN_P3->>FIN_04: emitir(docente)
    FIN_04->>FIN_D3: guardar el código de verificación y la fecha
    FIN_04->>FIN_04: generar el PDF con los datos y el código QR
    FIN_04-->>FIN_P3: PDF con código QR
    FIN_P3-->>DA: descarga el PDF
  end
  opt Verificación posterior del certificado
    V->>FIN_P4: abre el enlace del código QR
    FIN_P4->>FIN_05: verificar(código)
    FIN_05->>FIN_D3: buscar el código
    FIN_D3-->>FIN_05: certificado o nada
    FIN_05-->>FIN_P4: válido o no válido
    FIN_P4-->>V: muestra el resultado
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Docente Afiliado | Actor | — |
| FIN-P3 Pantallas del docente | Pantalla | DC-03 |
| FIN-04 Emisión de certificado con QR | Componente | DC-03 |
| FIN-03 Consulta de aportes | Componente | DC-03 |
| FIN-D3 Certificados emitidos | Datos | DC-03 |
| Persona que verifica el certificado | Otro participante | — |
| FIN-P4 Página pública de verificación | Pantalla | DC-03 |
| FIN-05 Verificación de certificado | Componente | DC-03 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2 (HU-19: cuotas de 100 Bs/mes) | Primeros 4 mensajes |
| A1 y paso 3 (HU-19: botón solo si está al día, alerta con el detalle) | Bloque alt «A1» / «El docente está al día» |
| Pasos 4 a 6 (HU-19: PDF con código QR) | Mensajes de emisión y descarga |
| Nota del CU: página web de verificación a la que apunta el QR | Bloque opt «Verificación posterior» |

## Supuestos y puntos a confirmar

1. Se guarda el código de cada certificado (FIN-D3) para poder verificarlo después. Las historias no lo dicen de forma explícita.
2. La verificación se dibuja como pública (sin iniciar sesión). Quien verifica no es un actor del sistema: por eso es un participante simple. Confirmar con la directiva.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-11-emitir-certificado-digital-con-codigo-qr.md y docs/secuencia/DS-11-emitir-certificado-digital-con-codigo-qr.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
