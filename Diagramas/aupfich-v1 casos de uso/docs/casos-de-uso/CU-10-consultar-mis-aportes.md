# CU-10: Consultar mis aportes

| Campo | Detalle |
|---|---|
| **ID** | CU-10 |
| **Nombre** | Consultar mis aportes |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-17 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Es incluido por CU-22 (<<include>>). |

## Descripción

Permite al docente ver mes a mes los aportes registrados a su nombre.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El docente visualiza su historial de aportes.

## Flujo principal

1. El docente abre “Mis aportes”.
2. El sistema muestra una tabla con mes, monto y estado (conciliado o pendiente).
3. El docente filtra por año si lo desea.
4. El sistema actualiza la tabla con el año elegido.

## Flujos alternativos

- **A1. Sin aportes en el año elegido (paso 4):** el sistema muestra un mensaje indicándolo.

## Reglas de negocio

- Cada docente solo ve sus propios aportes.

## Criterios de aceptación (de las historias de usuario)

**HU-17: Consulta de mis aportes** (3 PH)

- [ ] Muestra una tabla con mes, monto y estado (conciliado o pendiente).
- [ ] Solo puedo ver mis propios aportes.
- [ ] Permite filtrar por año.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-10 Consultar mis aportes”.
- Relaciones: Es incluido por CU-22 (<<include>>).
