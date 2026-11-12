# CU-21: Solicitar certificación gremial

| Campo | Detalle |
|---|---|
| **ID** | CU-21 |
| **Nombre** | Solicitar certificación gremial |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-48 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite al docente solicitar en línea una certificación gremial sin ir a la oficina.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- La solicitud queda registrada con un número de seguimiento y estado “Recibido”.

## Flujo principal

1. El docente abre “Trámites > Certificación gremial”.
2. El sistema muestra el formulario con nombre y código tomados de la sesión.
3. El docente elige el tipo de certificación y escribe el motivo.
4. Opcionalmente adjunta un respaldo.
5. Si el motivo es solo acreditar aportes al día, el sistema sugiere el certificado automático (CU-11).
6. El docente envía la solicitud.
7. El sistema valida y genera un número de seguimiento con estado “Recibido”.

## Flujos alternativos

- **A1. El docente acepta la sugerencia (paso 5):** el sistema lo lleva a CU-11.
- **A2. Falta el tipo o el motivo (paso 7):** el sistema no envía la solicitud.

## Reglas de negocio

- RN-03: el trámite queda identificado con nombre y código; no hay opción anónima.

## Criterios de aceptación (de las historias de usuario)

**HU-48: Solicitud de certificación gremial** (5 PH)

- [ ] El formulario pide el tipo de certificación y el motivo, y permite adjuntar un respaldo opcional.
- [ ] Nombre y código se toman de la sesión; no hay opción anónima (RN-03).
- [ ] Si solo necesita acreditar aportes al día, el sistema sugiere el certificado automático (HU-19).
- [ ] Genera un número de seguimiento con estado inicial “Recibido”.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-21 Solicitar certificación gremial”.
