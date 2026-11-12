# Diagrama de secuencia DS-02: Cambiar contraseña

| Campo | Detalle |
|---|---|
| **ID** | DS-02 |
| **Caso de uso** | [CU-02 Cambiar contraseña](../casos-de-uso/CU-02-cambiar-contrasena.md) |
| **Historias (Alta)** | HU-02 |
| **Actor(es)** | Usuario |
| **Diagrama de componentes** | DC-01 ([01-seguridad-y-acceso.md](../componentes/01-seguridad-y-acceso.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-02-cambiar-contrasena.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El usuario cambia su contraseña. En el primer ingreso el cambio es obligatorio. El sistema valida la contraseña actual, que las dos nuevas coincidan y que la nueva sea distinta de la temporal.

## Diagrama

```mermaid
sequenceDiagram
  actor U as Usuario
  participant SEG_01 as SEG-01 Autenticación
  participant SEG_P1 as SEG-P1 Pantalla de acceso
  participant SEG_02 as SEG-02 Gestión de contraseñas
  participant SEG_D1 as SEG-D1 Cuentas, cargos y roles
  opt Primer ingreso (desde CU-01)
    SEG_01->>SEG_02: exigir el cambio de contraseña
    SEG_02-->>SEG_P1: abre la pantalla de cambio de contraseña
  end
  U->>SEG_P1: abre «Cambiar contraseña»
  U->>SEG_P1: ingresa la contraseña actual
  U->>SEG_P1: escribe la contraseña nueva dos veces
  SEG_P1->>SEG_02: cambiar(actual, nueva, repetición)
  SEG_02->>SEG_D1: leer la contraseña actual y la temporal
  SEG_D1-->>SEG_02: datos de la cuenta
  SEG_02->>SEG_02: validar actual, coincidencia y diferencia con la temporal
  alt A1. Contraseña actual incorrecta
    SEG_02-->>SEG_P1: error, no cambia nada
  else A2. Las contraseñas nuevas no coinciden
    SEG_02-->>SEG_P1: error y pide repetirlas
  else A3. La nueva es igual a la temporal
    SEG_02-->>SEG_P1: rechaza la contraseña
  else Validaciones correctas
    SEG_02->>SEG_D1: guardar la contraseña nueva e invalidar la anterior
    SEG_02-->>SEG_P1: cambio confirmado
    SEG_P1-->>U: confirma el cambio y continúa al menú
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Usuario | Actor | — |
| SEG-01 Autenticación | Componente | DC-01 |
| SEG-P1 Pantalla de acceso | Pantalla | DC-01 |
| SEG-02 Gestión de contraseñas | Componente | DC-01 |
| SEG-D1 Cuentas, cargos y roles | Datos | DC-01 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Paso 1: abrir (o redirección en el primer ingreso, RN-02) | Bloque opt inicial y primer mensaje de U |
| Pasos 2 y 3: actual y nueva dos veces | Mensajes de U a SEG-P1 |
| Paso 4: validaciones | Mensaje propio de SEG-02 «validar…» |
| A1, A2 y A3 | Ramas del bloque alt |
| Pasos 5 y 6 y HU-02: la contraseña anterior deja de funcionar | Mensaje «guardar… e invalidar la anterior» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-02-cambiar-contrasena.md y docs/secuencia/DS-02-cambiar-contrasena.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
