# CU-04: Crear cuenta y asignar rol a un cargo

| Campo | Detalle |
|---|---|
| **ID** | CU-04 |
| **Nombre** | Crear cuenta y asignar rol a un cargo |
| **Módulo** | Seguridad y acceso |
| **Actor(es)** | Presidente |
| **Historias de usuario** | HU-04 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite a Presidente (que asume las funciones administrativas) crear la cuenta de un cargo directivo y asignarle su rol, o reasignarlo cuando cambia la persona que lo ocupa.

## Precondiciones

- Presidente tiene la sesión iniciada.

## Postcondiciones

- La cuenta queda creada con su rol y una contraseña temporal.
- La acción queda registrada en la auditoría.

## Flujo principal

1. Presidente abre “Usuarios y roles” y elige “Nueva cuenta de cargo”.
2. Presidente ingresa los datos de la persona que ocupa el cargo (nombre, CI y correo).
3. Presidente selecciona el cargo: Presidente, Secretario/a General o Secretario/a de Hacienda.
4. El sistema valida los datos y que no exista una cuenta duplicada.
5. El sistema crea la cuenta con una contraseña temporal y se la muestra a Presidente.
6. El sistema registra la acción en la auditoría.

## Flujos alternativos

- **A1. Cambio de persona en un cargo:** Presidente selecciona la cuenta del cargo y la reasigna a la nueva persona; el historial de acciones anteriores se conserva.
- **A2. Datos duplicados (paso 4):** el sistema rechaza la creación e indica el motivo.
- **A3. Otro rol intenta esta acción:** el sistema niega el acceso.

## Reglas de negocio

- Los roles se asignan al cargo, nunca al nombre ni al género de la persona.
- Solo Presidente puede crear cuentas y modificar roles.

## Criterios de aceptación (de las historias de usuario)

**HU-04: Creación de cuenta y asignación de rol a un cargo** (5 PH)

- [ ] Los roles se asignan al cargo (Presidente, Secretario/a General, Secretario/a de Hacienda), nunca al nombre ni al género de la persona.
- [ ] Al cambiar quien ocupa un cargo, Presidente reasigna el rol y el historial de acciones anteriores se conserva.
- [ ] La cuenta nueva se crea con una contraseña temporal.
- [ ] Ningún otro rol puede crear cuentas ni modificar roles.

## Notas y dependencias con la Versión 1

- La cuenta del Docente Afiliado no se crea aquí, sino al registrarlo en CU-05.

## Para el diagrama en draw.io

- Actor(es): Presidente.
- Óvalo: “CU-04 Crear cuenta y asignar rol a un cargo”.
