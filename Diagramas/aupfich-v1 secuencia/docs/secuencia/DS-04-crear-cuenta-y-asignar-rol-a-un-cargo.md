# Diagrama de secuencia DS-04: Crear cuenta y asignar rol a un cargo

| Campo | Detalle |
|---|---|
| **ID** | DS-04 |
| **Caso de uso** | [CU-04 Crear cuenta y asignar rol a un cargo](../casos-de-uso/CU-04-crear-cuenta-y-asignar-rol-a-un-cargo.md) |
| **Historias (Alta)** | HU-04 |
| **Actor(es)** | Presidente |
| **Diagrama de componentes** | DC-01 ([01-seguridad-y-acceso.md](../componentes/01-seguridad-y-acceso.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-04-crear-cuenta-y-asignar-rol-a-un-cargo.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

Presidente crea la cuenta de un cargo con contraseña temporal y le asigna su rol, o reasigna el cargo a otra persona conservando el historial. Ningún otro rol puede hacerlo.

## Diagrama

```mermaid
sequenceDiagram
  actor P as Presidente
  actor SH as Secretario/a de Hacienda
  participant SEG_P2 as SEG-P2 Panel Usuarios y roles
  participant SEG_05 as SEG-05 Gestión de cuentas y roles
  participant SEG_D1 as SEG-D1 Cuentas, cargos y roles
  participant SRV_01 as SRV-01 Auditoría
  P->>SEG_P2: abre «Usuarios y roles» y elige «Nueva cuenta de cargo»
  P->>SEG_P2: ingresa nombre, CI y correo de la persona
  P->>SEG_P2: selecciona el cargo (Presidente, Secretario/a General o Secretario/a de Hacienda)
  SEG_P2->>SEG_05: crearCuenta(datos, cargo)
  SEG_05->>SEG_05: verificar que quien lo pide es Presidente
  SEG_05->>SEG_D1: validar los datos y buscar una cuenta duplicada
  SEG_D1-->>SEG_05: resultado
  alt A2. Datos duplicados
    SEG_05-->>SEG_P2: rechaza la creación e indica el motivo
  else Sin duplicados
    SEG_05->>SEG_D1: crear la cuenta con contraseña temporal y el rol del cargo
    SEG_05-->>SEG_P2: contraseña temporal
    SEG_P2-->>P: muestra la contraseña temporal
    SEG_05->>SRV_01: registrar la acción
  end
  opt A1. Cambio de persona en un cargo
    P->>SEG_P2: elige la cuenta del cargo y la reasigna a la nueva persona
    SEG_P2->>SEG_05: reasignarCargo(cuenta, persona)
    SEG_05->>SEG_D1: actualizar la persona y conservar el historial de acciones
    SEG_05->>SRV_01: registrar la reasignación
    SEG_05-->>SEG_P2: reasignación confirmada
  end
  opt A3. Otro rol intenta esta acción
    SH->>SEG_P2: intenta crear una cuenta o modificar un rol
    SEG_P2->>SEG_05: crearCuenta(datos, cargo)
    SEG_05-->>SEG_P2: acceso denegado (solo Presidente)
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Presidente | Actor | — |
| Secretario/a de Hacienda | Actor | — |
| SEG-P2 Panel Usuarios y roles | Pantalla | DC-01 |
| SEG-05 Gestión de cuentas y roles | Componente | DC-01 |
| SEG-D1 Cuentas, cargos y roles | Datos | DC-01 |
| SRV-01 Auditoría | Servicio | DC-07 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3: abrir, datos y cargo | Primeros 3 mensajes de P |
| Paso 4: validar datos y duplicados | Mensajes a SEG-D1 y bloque alt «A2» |
| Pasos 5 y 6 (HU-04: contraseña temporal, rol al cargo) | Rama «Sin duplicados» |
| A1. Cambio de persona (el historial se conserva) | Bloque opt «A1» |
| A3. Ningún otro rol puede crear cuentas ni modificar roles | Bloque opt «A3» |

## Supuestos y puntos a confirmar

1. La verificación del cargo la hace el propio SEG-05 (usa SEG-04 por dentro). Se dibuja como mensaje propio porque el diagrama de componentes 01 no muestra esa flecha.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-04-crear-cuenta-y-asignar-rol-a-un-cargo.md y docs/secuencia/DS-04-crear-cuenta-y-asignar-rol-a-un-cargo.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
