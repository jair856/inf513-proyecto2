# CU-20: Consultar calendario institucional

| Campo | Detalle |
|---|---|
| **ID** | CU-20 |
| **Nombre** | Consultar calendario institucional |
| **Módulo** | Comunicación institucional |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-46 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite al docente ver las fechas de asambleas y eventos en un calendario.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El docente conoce las fechas de las actividades de la asociación.

## Flujo principal

1. El docente abre “Calendario”.
2. El sistema muestra una vista mensual con las convocatorias aprobadas.
3. El docente selecciona una fecha.
4. El sistema muestra hora, lugar y orden del día.
5. El docente puede cambiar de mes.

## Flujos alternativos

- **A1. Fecha sin actividades (paso 3):** el sistema muestra que no hay actividades ese día.

## Reglas de negocio

- La vista se adapta a la pantalla del celular.

## Criterios de aceptación (de las historias de usuario)

**HU-46: Calendario institucional de asambleas y eventos** (3 PH)

- [ ] Las convocatorias y eventos aprobados aparecen automáticamente.
- [ ] Al seleccionar una fecha, muestra hora, lugar y orden del día.
- [ ] La vista se adapta a la pantalla del celular.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-20 Consultar calendario institucional”.
