# Diagrama de secuencia DS-01: Iniciar sesión

| Campo | Detalle |
|---|---|
| **ID** | DS-01 |
| **Caso de uso** | [CU-01 Iniciar sesión](../casos-de-uso/CU-01-iniciar-sesion.md) |
| **Historias (Alta)** | HU-01 |
| **Actor(es)** | Usuario |
| **Diagrama de componentes** | DC-01 ([01-seguridad-y-acceso.md](../componentes/01-seguridad-y-acceso.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-01-iniciar-sesion.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El usuario inicia sesión. El sistema valida las credenciales, detecta el primer ingreso (que activa el cambio de contraseña de CU-02), arma el menú según el rol y deja el ingreso en la auditoría. Incluye la acción fuera del rol.

## Diagrama

```mermaid
sequenceDiagram
  actor U as Usuario
  participant SEG_P1 as SEG-P1 Pantalla de acceso
  participant SEG_01 as SEG-01 Autenticación
  participant SEG_D1 as SEG-D1 Cuentas, cargos y roles
  participant SEG_02 as SEG-02 Gestión de contraseñas
  participant SEG_04 as SEG-04 Control de acceso por rol
  participant SRV_01 as SRV-01 Auditoría
  participant OTRO as Cualquier pantalla del sistema
  U->>SEG_P1: abre la pantalla de inicio de sesión
  U->>SEG_P1: ingresa usuario y contraseña y presiona «Ingresar»
  SEG_P1->>SEG_01: ingresar(usuario, contraseña)
  SEG_01->>SEG_D1: validar credenciales
  SEG_D1-->>SEG_01: cuenta, cargo y rol
  alt A1. Credenciales incorrectas
    SEG_01->>SRV_01: registrar intento fallido
    SEG_01-->>SEG_P1: error sin indicar cuál dato falló
    SEG_P1-->>U: muestra el error y vuelve a pedir los datos
  else Credenciales correctas
    SEG_01->>SEG_01: verificar si es el primer ingreso
    opt Primer ingreso (CU-02)
      SEG_01->>SEG_02: exigir cambio de contraseña
      SEG_02-->>SEG_01: contraseña cambiada
    end
    SEG_01->>SEG_04: obtener el menú del rol
    SEG_04->>SEG_D1: consultar rol y cargo
    SEG_D1-->>SEG_04: rol y cargo
    SEG_04-->>SEG_01: opciones permitidas
    SEG_01->>SRV_01: registrar ingreso exitoso
    SEG_01-->>SEG_P1: sesión iniciada y menú del rol
    SEG_P1-->>U: muestra el menú con solo las opciones del rol
  end
  opt A2. Acción fuera del rol (en cualquier momento)
    U->>OTRO: intenta una acción que no corresponde a su rol
    OTRO->>SEG_04: IControlAcceso (¿el rol puede hacerla?)
    SEG_04-->>OTRO: no permitido
    OTRO-->>U: acceso denegado
  end
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Usuario | Actor | — |
| SEG-P1 Pantalla de acceso | Pantalla | DC-01 |
| SEG-01 Autenticación | Componente | DC-01 |
| SEG-D1 Cuentas, cargos y roles | Datos | DC-01 |
| SEG-02 Gestión de contraseñas | Componente | DC-01 |
| SEG-04 Control de acceso por rol | Componente | DC-01 |
| SRV-01 Auditoría | Servicio | DC-07 |
| Cualquier pantalla del sistema | Otro participante | — |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 a 3: abrir, ingresar y validar credenciales | Primeros 5 mensajes |
| A1. Credenciales incorrectas (HU-01: mensaje sin indicar cuál dato falló) | Bloque alt «A1» |
| Paso 4: primer ingreso (RN-02) | Bloque opt «Primer ingreso» |
| Pasos 5 y 6: menú solo con las opciones del rol y auditoría del ingreso | Mensajes a SEG-04 y a SRV-01 en el bloque «Credenciales correctas» |
| HU-01: cada ingreso exitoso o fallido queda en auditoría | Mensajes a SRV-01 en ambos ramales |
| A2. Acción fuera del rol | Bloque opt «A2» |

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-01-iniciar-sesion.md y docs/secuencia/DS-01-iniciar-sesion.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
