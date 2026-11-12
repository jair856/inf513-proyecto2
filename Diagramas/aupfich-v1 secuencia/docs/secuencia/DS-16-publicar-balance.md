# Diagrama de secuencia DS-16: Publicar balance

| Campo | Detalle |
|---|---|
| **ID** | DS-16 |
| **Caso de uso** | [CU-16 Publicar balance](../casos-de-uso/CU-16-publicar-balance.md) |
| **Historias (Alta)** | HU-34 |
| **Actor(es)** | Secretario/a de Hacienda |
| **Diagrama de componentes** | DC-04 ([04-gestion-documental.md](../componentes/04-gestion-documental.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-16-publicar-balance.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría de Hacienda sube un balance en PDF con título, período y gestión. Solo se hace visible para los docentes tras confirmar la publicación.

## Diagrama

```mermaid
sequenceDiagram
  actor SH as Secretario/a de Hacienda
  participant DOC_P1 as DOC-P1 Pantalla de publicación
  participant DOC_03 as DOC-03 Publicación de balances
  participant DOC_01 as DOC-01 Repositorio documental
  participant SRV_03 as SRV-03 Gestión de archivos
  participant DOC_D1 as DOC-D1 Datos de los documentos
  SH->>DOC_P1: abre «Documentos > Publicar balance»
  SH->>DOC_P1: completa título, período y gestión
  SH->>DOC_P1: sube el archivo PDF del balance
  DOC_P1->>DOC_03: preparar(balance, PDF)
  DOC_03->>DOC_03: validar los campos
  DOC_03->>DOC_01: IRepositorio (guardar el balance sin publicar)
  DOC_01->>SRV_03: IGuardarArchivo (validar el formato y guardar el PDF)
  SRV_03-->>DOC_01: resultado
  alt A1. El archivo no es PDF
    DOC_01-->>DOC_03: archivo rechazado
    DOC_03-->>DOC_P1: lo rechaza
  else PDF válido
    DOC_01->>DOC_D1: guardar los datos del balance (aún no publicado)
    DOC_03-->>DOC_P1: pide revisar y confirmar la publicación
    SH->>DOC_P1: confirma o cancela
    alt A2. Cancela antes de confirmar
      DOC_P1-->>SH: el balance no se publica
    else Confirma
      DOC_P1->>DOC_03: confirmarPublicacion(balance)
      DOC_03->>DOC_01: IRepositorio (publicar)
      DOC_01->>DOC_D1: marcar como publicado
      DOC_01-->>DOC_03: publicado
      DOC_03-->>DOC_P1: balance publicado y visible para los docentes
      DOC_P1-->>SH: confirma la publicación
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a de Hacienda | Actor | — |
| DOC-P1 Pantalla de publicación | Pantalla | DC-04 |
| DOC-03 Publicación de balances | Componente | DC-04 |
| DOC-01 Repositorio documental | Componente | DC-04 |
| SRV-03 Gestión de archivos | Servicio | DC-07 |
| DOC-D1 Datos de los documentos | Datos | DC-04 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3 (HU-34: título, período y gestión) | Primeros 3 mensajes |
| Paso 4 y A1 (solo PDF) | Mensajes de validación y alt «A1» |
| Pasos 5 y 6 y A2 (HU-34: visible solo tras confirmar) | Mensaje «pide revisar y confirmar» y rama «Confirma» |

## Supuestos y puntos a confirmar

1. HU-34 menciona exportar el PDF desde un reporte económico (HU-27, Media). En V1 el balance se prepara fuera del sistema.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-16-publicar-balance.md y docs/secuencia/DS-16-publicar-balance.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
