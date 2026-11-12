# CU-13: Autorizar o rechazar egreso

| Campo | Detalle |
|---|---|
| **ID** | CU-13 |
| **Nombre** | Autorizar o rechazar egreso |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Presidente |
| **Historias de usuario** | HU-22, HU-23 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite a Presidente resolver una solicitud de egreso pendiente: autorizarla o rechazarla indicando el motivo.

## Precondiciones

- Presidente tiene la sesión iniciada.
- Existe una solicitud en estado “Pendiente de autorización” (CU-12).

## Postcondiciones

- La solicitud queda “Autorizado” (descuenta del saldo) o “Rechazado” (no descuenta).
- La decisión queda en la auditoría con fecha y cargo responsable.

## Flujo principal

1. Presidente ve el aviso y abre las solicitudes pendientes.
2. Selecciona una solicitud.
3. Revisa sus datos y el comprobante.
4. Presidente elige “Autorizar”.
5. El sistema cambia el estado a “Autorizado” y lo descuenta del saldo.
6. El sistema registra la decisión en la auditoría con fecha y cargo responsable.
7. El sistema bloquea la solicitud: ya no puede modificarse.

## Flujos alternativos

- **A1. Rechazar (desde el paso 4):** Presidente elige “Rechazar” y escribe el motivo; el sistema cambia el estado a “Rechazado”, no descuenta del saldo, permite a Secretario/a de Hacienda ver el motivo y registra la decisión en la auditoría.
- **A2. Rechazo sin motivo (A1):** el sistema no permite rechazar.
- **A3. Otro rol intenta autorizar o rechazar:** el sistema niega el acceso.

## Reglas de negocio

- Presidente es el único cargo que autoriza o rechaza egresos.
- Una solicitud ya autorizada no puede modificarse.

## Criterios de aceptación (de las historias de usuario)

**HU-22: Autorización de egreso** (3 PH)

- [ ] Presidente es el único cargo que puede autorizar egresos.
- [ ] Al autorizar, el egreso pasa a “Autorizado” y descuenta del saldo.
- [ ] La decisión queda en auditoría con fecha y cargo responsable.
- [ ] Una solicitud ya autorizada no puede modificarse.

**HU-23: Rechazo de egreso con motivo** (3 PH)

- [ ] El rechazo exige escribir un motivo.
- [ ] El egreso rechazado no descuenta del saldo.
- [ ] Secretario/a de Hacienda puede ver el motivo.
- [ ] La decisión queda en auditoría.

## Notas y dependencias con la Versión 1

- La regla “solo Presidente autoriza” es un supuesto a confirmar con la directiva.

## Para el diagrama en draw.io

- Actor(es): Presidente.
- Óvalo: “CU-13 Autorizar o rechazar egreso”.
