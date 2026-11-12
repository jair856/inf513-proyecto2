# CU-02: Cambiar contraseña

| Campo | Detalle |
|---|---|
| **ID** | CU-02 |
| **Nombre** | Cambiar contraseña |
| **Módulo** | Seguridad y acceso |
| **Actor(es)** | Usuario |
| **Historias de usuario** | HU-02 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Extiende CU-01 (<<extend>>). |

## Descripción

Permite al usuario reemplazar su contraseña. Es obligatorio en el primer ingreso, cuando la contraseña es temporal.

## Precondiciones

- El usuario inició sesión, o está en su primer ingreso con una contraseña temporal.

## Postcondiciones

- La contraseña queda actualizada y la anterior deja de funcionar.

## Flujo principal

1. El usuario abre “Cambiar contraseña” (en el primer ingreso el sistema lo redirige aquí y no permite continuar sin cambiarla).
2. El usuario ingresa su contraseña actual.
3. El usuario escribe la contraseña nueva dos veces.
4. El sistema valida que la actual sea correcta, que las dos nuevas coincidan y que la nueva sea distinta de la temporal.
5. El sistema guarda la contraseña nueva e invalida la anterior.
6. El sistema confirma el cambio y continúa al menú.

## Flujos alternativos

- **A1. Contraseña actual incorrecta (paso 4):** el sistema muestra un error y no cambia nada.
- **A2. Las contraseñas nuevas no coinciden (paso 4):** el sistema muestra un error y pide repetirlas.
- **A3. La nueva es igual a la temporal (paso 4):** el sistema la rechaza.

## Reglas de negocio

- RN-02: el cambio es obligatorio en el primer ingreso.

## Criterios de aceptación (de las historias de usuario)

**HU-02: Cambio de contraseña** (3 PH)

- [ ] En el primer ingreso el cambio es obligatorio antes de continuar (RN-02).
- [ ] Pide la contraseña actual y la nueva escrita dos veces.
- [ ] No permite conservar la contraseña temporal entregada por Presidente.
- [ ] Después del cambio, la contraseña anterior deja de funcionar.

## Para el diagrama en draw.io

- Actor(es): Usuario.
- Óvalo: “CU-02 Cambiar contraseña”.
- Relaciones: Extiende CU-01 (<<extend>>).
