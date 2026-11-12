# Diagrama de secuencia DS-03: Cerrar sesión por inactividad

| Campo | Detalle |
|---|---|
| **ID** | DS-03 |
| **Caso de uso** | [CU-03 Cerrar sesión por inactividad](../casos-de-uso/CU-03-cerrar-sesion-por-inactividad.md) |
| **Historias (Alta)** | HU-03 |
| **Actor(es)** | Usuario |
| **Diagrama de componentes** | DC-01 ([01-seguridad-y-acceso.md](../componentes/01-seguridad-y-acceso.md)) |
| **Archivo draw.io** | `diagramas/secuencia/DS-03-cerrar-sesion-por-inactividad.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Qué muestra

El sistema cierra la sesión tras 15 minutos sin actividad y redirige al inicio de sesión. Es un proceso del sistema, no un actor: lo hace SEG-03.

## Diagrama

```mermaid
sequenceDiagram
  actor U as Usuario
  participant OTRO as Cualquier pantalla del sistema
  participant SEG_03 as SEG-03 Control de sesión
  participant SEG_01 as SEG-01 Autenticación
  participant SEG_P1 as SEG-P1 Pantalla de acceso
  U->>OTRO: trabaja en el sistema con su sesión iniciada
  OTRO->>SEG_03: registrar actividad
  loop mientras la sesión está activa
    SEG_03->>SEG_03: medir el tiempo sin actividad
    opt A1. Hay actividad antes de los 15 minutos
      U->>OTRO: realiza una acción
      OTRO->>SEG_03: reiniciar el conteo
    end
  end
  SEG_03->>SEG_03: se cumplen 15 minutos sin actividad
  SEG_03->>SEG_01: invalidar la sesión
  SEG_01-->>SEG_03: sesión cerrada
  SEG_03->>SEG_P1: redirigir al inicio de sesión
  SEG_P1-->>U: muestra la pantalla de inicio de sesión
  U->>OTRO: intenta una acción posterior
  OTRO-->>U: exige iniciar sesión de nuevo (CU-01)
```

Leyenda: flecha continua = mensaje o llamada; flecha punteada = respuesta; `alt` = alternativas (los flujos alternos A1, A2… del caso de uso); `opt` = pasos opcionales; `loop` = repetición.

## Participantes

| Participante | Tipo | Definido en |
|---|---|---|
| Usuario | Actor | — |
| Cualquier pantalla del sistema | Otro participante | — |
| SEG-03 Control de sesión | Componente | DC-01 |
| SEG-01 Autenticación | Componente | DC-01 |
| SEG-P1 Pantalla de acceso | Pantalla | DC-01 |

## Cobertura del caso de uso

| Paso, flujo o criterio de aceptación | Dónde se ve en el diagrama |
|---|---|
| Pasos 1 y 2: el usuario trabaja y el sistema mide el tiempo | Primeros mensajes y bloque loop |
| A1. Actividad antes de los 15 minutos | Bloque opt dentro del loop |
| Pasos 3 y 4 (HU-03: 15 minutos, redirige al inicio de sesión) | Mensajes desde «se cumplen 15 minutos» hasta SEG-P1 |
| Paso 5 (cualquier acción posterior exige iniciar sesión) | Últimos dos mensajes |

## Supuestos y puntos a confirmar

1. SEG-03 recibe la actividad desde las pantallas de cualquier módulo. Cómo se detecta la actividad (clics, peticiones) se decide en el diseño técnico.

## Prompt para Antigravity

```
Lee GEMINI.md, docs/casos-de-uso/CU-03-cerrar-sesion-por-inactividad.md y docs/secuencia/DS-03-cerrar-sesion-por-inactividad.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```
