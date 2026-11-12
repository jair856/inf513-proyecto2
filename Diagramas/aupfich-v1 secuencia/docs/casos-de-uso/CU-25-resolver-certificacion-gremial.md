# CU-25: Resolver certificación gremial

| Campo | Detalle |
|---|---|
| **ID** | CU-25 |
| **Nombre** | Resolver certificación gremial |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-52 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Incluye CU-27 (<<include>>). |

## Descripción

Permite resolver una certificación gremial adjuntando el PDF para que el docente lo descargue.

## Precondiciones

- Secretario/a General abrió un trámite de certificación (CU-24).

## Postcondiciones

- El trámite queda “Resuelto” y el docente puede descargar el PDF.

## Flujo principal

1. Secretario/a General revisa la solicitud de certificación.
2. Adjunta el PDF de la certificación.
3. Presiona “Resolver”.
4. El sistema valida que exista el PDF adjunto.
5. El sistema cambia el estado a “Resuelto”.
6. El docente puede descargar el PDF desde su portal.
7. El sistema ejecuta CU-27 para avisar al docente.

## Flujos alternativos

- **A1. Sin PDF adjunto (paso 4):** el sistema no permite resolver.

## Criterios de aceptación (de las historias de usuario)

**HU-52: Resolución de certificación gremial** (3 PH)

- [ ] Exige adjuntar el PDF de la certificación.
- [ ] Cambia el estado a “Resuelto”.
- [ ] El docente puede descargar el PDF desde su portal.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-25 Resolver certificación gremial”.
- Relaciones: Incluye CU-27 (<<include>>).
