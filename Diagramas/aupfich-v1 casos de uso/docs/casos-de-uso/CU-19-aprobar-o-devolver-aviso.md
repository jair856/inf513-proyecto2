# CU-19: Aprobar o devolver aviso

| Campo | Detalle |
|---|---|
| **ID** | CU-19 |
| **Nombre** | Aprobar o devolver aviso |
| **Módulo** | Comunicación institucional |
| **Actor(es)** | Presidente |
| **Historias de usuario** | HU-44, HU-45 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite a Presidente revisar un aviso pendiente y aprobarlo para su publicación o devolverlo con observaciones.

## Precondiciones

- Presidente tiene la sesión iniciada.
- Existe un aviso en estado “Pendiente de aprobación” (CU-18).

## Postcondiciones

- El aviso queda publicado, o devuelto con observaciones.
- La decisión queda en la auditoría.

## Flujo principal

1. Presidente abre los avisos pendientes.
2. Selecciona uno.
3. Revisa su contenido.
4. Presidente elige “Aprobar”.
5. El sistema publica el aviso de inmediato.
6. Si es una convocatoria, el sistema la muestra en el calendario institucional (CU-20).
7. El sistema registra la decisión en la auditoría.

## Flujos alternativos

- **A1. Devolver (desde el paso 4):** Presidente elige “Devolver” y escribe una observación; el aviso vuelve a Secretario/a General con la observación visible y no se publica hasta ser aprobado.
- **A2. Devolución sin observación (A1):** el sistema no permite devolver.

## Reglas de negocio

- RN-04: ningún aviso se publica sin la aprobación de Presidente.

## Criterios de aceptación (de las historias de usuario)

**HU-44: Aprobación y publicación de avisos** (3 PH)

- [ ] Ningún aviso se publica sin la aprobación de Presidente (RN-04).
- [ ] Al aprobar, el aviso se publica de inmediato o en la fecha programada (HU-41).
- [ ] La decisión queda en auditoría.

**HU-45: Devolución de aviso con observaciones** (2 PH)

- [ ] La devolución exige escribir una observación.
- [ ] Secretario/a General ve la observación junto al aviso devuelto.
- [ ] El aviso devuelto no se publica hasta ser aprobado.

## Notas y dependencias con la Versión 1

- La historia menciona avisos programados (HU-41) y eventos (HU-40), que son de prioridad Media o Baja y quedan fuera de la Versión 1. En la Versión 1 la publicación es inmediata y el calendario solo muestra convocatorias.

## Para el diagrama en draw.io

- Actor(es): Presidente.
- Óvalo: “CU-19 Aprobar o devolver aviso”.
