# CU-23: Consultar estado de mis trámites

| Campo | Detalle |
|---|---|
| **ID** | CU-23 |
| **Nombre** | Consultar estado de mis trámites |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-50 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite al docente ver en qué etapa está cada certificación o reclamo que presentó.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El docente conoce el estado y la respuesta de sus trámites.

## Flujo principal

1. El docente abre “Mis trámites”.
2. El sistema lista sus trámites con número de seguimiento, tipo, fecha y estado (Recibido, En revisión, Resuelto o Rechazado).
3. El docente abre un trámite.
4. El sistema muestra el detalle y, si está resuelto o rechazado, la respuesta o el motivo.

## Flujos alternativos

- **A1. Sin trámites (paso 2):** el sistema muestra un mensaje indicándolo.

## Reglas de negocio

- Cada docente solo ve sus propios trámites.

## Criterios de aceptación (de las historias de usuario)

**HU-50: Consulta del estado de mis trámites** (3 PH)

- [ ] Lista mis trámites con número de seguimiento, tipo, fecha y estado.
- [ ] Estados posibles: Recibido, En revisión, Resuelto o Rechazado.
- [ ] Al abrir uno, veo la respuesta o el motivo del rechazo.

## Notas y dependencias con la Versión 1

- El estado “Rechazado” depende de la historia HU-54 (rechazo de trámite con motivo), que es de prioridad Media y queda fuera de la Versión 1.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-23 Consultar estado de mis trámites”.
