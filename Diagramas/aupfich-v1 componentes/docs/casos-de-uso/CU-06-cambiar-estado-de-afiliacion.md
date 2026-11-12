# CU-06: Cambiar estado de afiliación

| Campo | Detalle |
|---|---|
| **ID** | CU-06 |
| **Nombre** | Cambiar estado de afiliación |
| **Módulo** | Padrón de afiliados |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-08 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Incluye CU-07 (<<include>>). |

## Descripción

Permite cambiar el estado de afiliación de un docente (activo o inactivo) para que el padrón refleje su situación actual.

## Precondiciones

- Secretario/a General tiene la sesión iniciada.
- El docente existe en el padrón.

## Postcondiciones

- El docente queda con el nuevo estado y el cambio se guarda en el historial.

## Flujo principal

1. Secretario/a General abre “Cambiar estado de afiliación”.
2. Busca al docente con CU-07.
3. El sistema muestra el estado actual del docente.
4. Secretario/a General elige el nuevo estado (Activo o Inactivo).
5. El sistema pide confirmación.
6. Secretario/a General confirma.
7. El sistema aplica el cambio y guarda la fecha, el estado anterior, el nuevo estado y el responsable.

## Flujos alternativos

- **A1. El usuario cancela la confirmación (paso 6):** no se aplica ningún cambio.
- **A2. El docente ya tiene el estado elegido (paso 4):** el sistema lo informa y no registra cambio.

## Criterios de aceptación (de las historias de usuario)

**HU-08: Cambio de estado de afiliación** (3 PH)

- [ ] Se elige al docente con la búsqueda rápida (HU-10).
- [ ] Pide confirmación antes de aplicar el cambio.
- [ ] Cada cambio guarda fecha, estado anterior, nuevo estado y responsable.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-06 Cambiar estado de afiliación”.
- Relaciones: Incluye CU-07 (<<include>>).
