# CU-27: Notificar por correo la resolución de un trámite

| Campo | Detalle |
|---|---|
| **ID** | CU-27 |
| **Nombre** | Notificar por correo la resolución de un trámite |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-55 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Es incluido por CU-25 y CU-26 (<<include>>). |

## Descripción

Avisa al docente por correo electrónico y en el portal cuando su trámite fue resuelto.

## Precondiciones

- Un trámite del docente cambió de estado por CU-25 o CU-26.

## Postcondiciones

- El docente recibe un correo y un aviso en el portal.

## Flujo principal

1. Cuando el trámite cambia de estado, el sistema prepara el aviso.
2. El sistema toma la dirección de correo registrada en el perfil del docente.
3. El sistema envía el correo con el número de seguimiento, el tipo de trámite y el nuevo estado.
4. El sistema muestra el mismo aviso en el portal del docente.
5. El docente lee el aviso en su correo o en el portal.

## Flujos alternativos

- **A1. El correo no se puede enviar (paso 3):** el aviso en el portal se muestra igualmente.

## Reglas de negocio

- El correo llega a la dirección registrada en el perfil del docente.

## Criterios de aceptación (de las historias de usuario)

**HU-55: Notificación por correo al resolverse un trámite** (3 PH)

- [ ] El correo se envía a la dirección registrada en mi perfil; si la cambio (HU-12), llega a la nueva.
- [ ] Indica número de seguimiento, tipo de trámite y nuevo estado.
- [ ] El aviso también aparece en el portal.

## Notas y dependencias con la Versión 1

- La historia habla de cambiar el correo (HU-12) y de trámites rechazados (HU-54); ambas son de prioridad Media y quedan fuera de la Versión 1. En la Versión 1 el correo es el registrado en CU-05.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-27 Notificar por correo la resolución de un trámite”.
- Relaciones: Es incluido por CU-25 y CU-26 (<<include>>).
