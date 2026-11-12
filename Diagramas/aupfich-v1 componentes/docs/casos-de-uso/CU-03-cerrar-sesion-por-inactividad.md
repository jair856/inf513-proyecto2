# CU-03: Cerrar sesión por inactividad

| Campo | Detalle |
|---|---|
| **ID** | CU-03 |
| **Nombre** | Cerrar sesión por inactividad |
| **Módulo** | Seguridad y acceso |
| **Actor(es)** | Usuario |
| **Historias de usuario** | HU-03 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Extiende CU-01 (<<extend>>). |

## Descripción

Cierra automáticamente la sesión del usuario después de un tiempo sin actividad para evitar el uso indebido de su cuenta en equipos compartidos.

## Precondiciones

- El usuario tiene una sesión iniciada.

## Postcondiciones

- La sesión queda cerrada y el usuario debe iniciar sesión de nuevo.

## Flujo principal

1. El usuario trabaja en el sistema con su sesión iniciada.
2. El sistema mide el tiempo sin actividad del usuario.
3. A los 15 minutos sin actividad, el sistema cierra la sesión.
4. El sistema redirige a la pantalla de inicio de sesión.
5. Cualquier acción posterior exige iniciar sesión de nuevo (CU-01).

## Flujos alternativos

- **A1. El usuario realiza actividad antes de los 15 minutos (paso 2):** el sistema reinicia el conteo.

## Reglas de negocio

- Tiempo máximo de inactividad: 15 minutos.

## Criterios de aceptación (de las historias de usuario)

**HU-03: Cierre de sesión por inactividad** (2 PH)

- [ ] La sesión se cierra tras 15 minutos sin actividad.
- [ ] Al cerrarse, redirige a la pantalla de inicio de sesión.
- [ ] Cualquier acción posterior exige iniciar sesión de nuevo.

## Notas y dependencias con la Versión 1

- La medición del tiempo la hace el propio sistema; no se modela como actor.

## Para el diagrama en draw.io

- Actor(es): Usuario.
- Óvalo: “CU-03 Cerrar sesión por inactividad”.
- Relaciones: Extiende CU-01 (<<extend>>).
