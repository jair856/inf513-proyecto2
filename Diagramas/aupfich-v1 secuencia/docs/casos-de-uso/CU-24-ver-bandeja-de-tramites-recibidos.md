# CU-24: Ver bandeja de trámites recibidos

| Campo | Detalle |
|---|---|
| **ID** | CU-24 |
| **Nombre** | Ver bandeja de trámites recibidos |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-51 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite ver la lista de certificaciones y reclamos recibidos para atenderlos en orden.

## Precondiciones

- Secretario/a General tiene la sesión iniciada.

## Postcondiciones

- Secretario/a General identifica el trámite que va a atender.

## Flujo principal

1. Secretario/a General abre “Bandeja de trámites”.
2. El sistema lista los trámites del más antiguo al más reciente.
3. Secretario/a General filtra por tipo y por estado.
4. Abre un trámite.
5. Si el trámite estaba en “Recibido”, el sistema cambia su estado a “En revisión”.
6. Secretario/a General continúa con CU-25 (certificación) o CU-26 (reclamo).

## Flujos alternativos

- **A1. Sin trámites con el filtro elegido (paso 3):** el sistema muestra un mensaje indicándolo.

## Reglas de negocio

- Los trámites se ordenan por antigüedad.

## Criterios de aceptación (de las historias de usuario)

**HU-51: Bandeja de trámites recibidos** (3 PH)

- [ ] Ordena los trámites por antigüedad, del más antiguo al más reciente.
- [ ] Permite filtrar por tipo y por estado.
- [ ] Al abrir un trámite nuevo, su estado cambia a “En revisión”.

## Notas y dependencias con la Versión 1

- La historia de rechazo de trámites (HU-54) es de prioridad Media y queda fuera de la Versión 1.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-24 Ver bandeja de trámites recibidos”.
