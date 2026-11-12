# Diagrama de secuencia DS-05: Registrar docente afiliado

| Campo | Detalle |
|---|---|
| **ID** | DS-05 |
| **Caso de uso** | [CU-05 Registrar docente afiliado](../casos-de-uso/CU-05-registrar-docente-afiliado.md) |
| **Historias (Alta)** | HU-07 |
| **Actor(es)** | Secretario/a General |
| **Diagrama de componentes** | DC-02 ([02-padron-de-afiliados.md](../componentes/02-padron-de-afiliados.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-05-registrar-docente-afiliado.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

La Secretaría General registra a un docente. El sistema valida los campos y duplicados, lo guarda como «Activo» y crea su cuenta de Docente Afiliado con contraseña temporal a través de SEG-05.

## Diagrama

```mermaid
sequenceDiagram
  actor SG as Secretario/a General
  participant PAD_P1 as PAD-P1 Pantallas del padrón
  participant PAD_01 as PAD-01 Registro de afiliados
  participant PAD_D1 as PAD-D1 Padrón de afiliados
  participant SEG_05 as SEG-05 Gestión de cuentas y roles
  SG->>PAD_P1: abre «Padrón > Nuevo afiliado»
  SG->>PAD_P1: completa nombres, apellidos, CI, código, carrera, celular, dirección y correo
  SG->>PAD_P1: presiona «Guardar»
  PAD_P1->>PAD_01: registrar(datos del docente)
  PAD_01->>PAD_01: validar campos obligatorios
  alt A1. Campo obligatorio vacío
    PAD_01-->>PAD_P1: marca el campo y no guarda
  else Campos completos
    PAD_01->>PAD_D1: buscar CI y código de docente existentes
    PAD_D1-->>PAD_01: resultado
    alt A2. CI o código duplicado
      PAD_01-->>PAD_P1: rechaza e indica cuál dato está repetido
    else Sin duplicados
      PAD_01->>PAD_D1: guardar al docente con estado «Activo»
      PAD_01->>SEG_05: ICuentas (cuenta con rol Docente Afiliado y contraseña temporal)
      SEG_05-->>PAD_01: cuenta creada
      PAD_01-->>PAD_P1: registro confirmado
      PAD_P1-->>SG: confirma el registro
    end
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Secretario/a General | Actor | — |
| PAD-P1 Pantallas del padrón | Pantalla | DC-02 |
| PAD-01 Registro de afiliados | Componente | DC-02 |
| PAD-D1 Padrón de afiliados | Datos | DC-02 |
| SEG-05 Gestión de cuentas y roles | Componente | DC-01 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3: abrir, completar y guardar | Primeros 3 mensajes de SG |
| Paso 4 (HU-07: obligatorios, sin duplicar CI ni código) | Mensaje de validación y bloques alt «A1» y «A2» |
| Paso 5 (HU-07: estado «Activo») | Mensaje «guardar al docente con estado Activo» |
| Paso 6 (HU-07: cuenta con rol Docente Afiliado y contraseña temporal) | Mensaje a SEG-05 |
| Paso 7: confirmación | Últimos dos mensajes |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-05-registrar-docente-afiliado.md y docs/secuencia/DS-05-registrar-docente-afiliado.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
