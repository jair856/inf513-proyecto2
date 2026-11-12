# CU-05: Registrar docente afiliado

| Campo | Detalle |
|---|---|
| **ID** | CU-05 |
| **Nombre** | Registrar docente afiliado |
| **Módulo** | Padrón de afiliados |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-07 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite registrar a un nuevo docente en el padrón de afiliados y crear su cuenta de acceso.

## Precondiciones

- Secretario/a General tiene la sesión iniciada.

## Postcondiciones

- El docente queda en el padrón con estado “Activo”.
- Se crea su cuenta con rol Docente Afiliado y contraseña temporal.

## Flujo principal

1. Secretario/a General abre “Padrón > Nuevo afiliado”.
2. Completa: nombres, apellidos, CI, código de docente, carrera, celular, dirección y correo electrónico.
3. Presiona “Guardar”.
4. El sistema valida los campos obligatorios y que el CI y el código no estén duplicados.
5. El sistema registra al docente con estado “Activo”.
6. El sistema crea la cuenta con rol Docente Afiliado y contraseña temporal.
7. El sistema confirma el registro.

## Flujos alternativos

- **A1. Campo obligatorio vacío (paso 4):** el sistema marca el campo y no guarda.
- **A2. CI o código duplicado (paso 4):** el sistema rechaza el registro e indica cuál dato está repetido.

## Reglas de negocio

- No se permite duplicar CI ni código de docente.

## Criterios de aceptación (de las historias de usuario)

**HU-07: Registro de docente afiliado** (5 PH)

- [ ] Campos obligatorios: nombres, apellidos, CI, código de docente, carrera, celular, dirección y correo electrónico.
- [ ] No permite duplicar CI ni código de docente.
- [ ] Al guardar, crea la cuenta del docente con rol Docente Afiliado y contraseña temporal.
- [ ] El docente nuevo queda con estado de afiliación “Activo”.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-05 Registrar docente afiliado”.
