# CU-07: Buscar docente

| Campo | Detalle |
|---|---|
| **ID** | CU-07 |
| **Nombre** | Buscar docente |
| **Módulo** | Padrón de afiliados |
| **Actor(es)** | Secretario/a General, Secretario/a de Hacienda, Presidente |
| **Historias de usuario** | HU-10 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Es incluido por CU-06 y CU-08 (<<include>>). |

## Descripción

Permite ubicar a un docente por nombre, apellido o CI con autocompletado. Lo usan otros casos de uso que necesitan seleccionar un docente.

## Precondiciones

- El actor tiene la sesión iniciada con rol Secretario/a General, Secretario/a de Hacienda o Presidente.

## Postcondiciones

- Un docente queda seleccionado para el caso de uso que lo invocó.

## Flujo principal

1. El actor escribe un nombre, apellido o CI en el buscador.
2. Desde el tercer carácter, el sistema sugiere resultados.
3. El actor selecciona un resultado.
4. El sistema devuelve el docente seleccionado al caso de uso que lo invocó.

## Flujos alternativos

- **A1. Sin resultados (paso 2):** el sistema muestra “No se encontraron docentes”.
- **A2. Un Docente Afiliado intenta usar la búsqueda:** el sistema niega el acceso; el docente solo ve su propio perfil.

## Reglas de negocio

- El autocompletado se activa desde el tercer carácter.

## Criterios de aceptación (de las historias de usuario)

**HU-10: Búsqueda rápida de docentes** (3 PH)

- [ ] El autocompletado sugiere resultados desde el tercer carácter escrito.
- [ ] Secretario/a de Hacienda y Presidente usan la misma búsqueda, por ejemplo al digitar la planilla DAF (HU-14).
- [ ] El Docente Afiliado no accede a esta búsqueda; solo ve su propio perfil.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General, Secretario/a de Hacienda, Presidente.
- Óvalo: “CU-07 Buscar docente”.
- Relaciones: Es incluido por CU-06 y CU-08 (<<include>>).
