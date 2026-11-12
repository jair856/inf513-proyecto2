# CU-22: Registrar reclamo ante la DAF

| Campo | Detalle |
|---|---|
| **ID** | CU-22 |
| **Nombre** | Registrar reclamo ante la DAF |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-49 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Incluye CU-10 (<<include>>). |

## Descripción

Permite al docente reclamar un descuento omitido o incorrecto para que la asociación lo gestione ante la DAF.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El reclamo queda registrado con un número de seguimiento y estado “Recibido”.

## Flujo principal

1. El docente abre “Trámites > Reclamo DAF”.
2. El sistema muestra el historial de aportes del docente (CU-10).
3. El docente selecciona el o los meses afectados.
4. Escribe la descripción del problema.
5. Opcionalmente adjunta un respaldo.
6. El docente envía el reclamo.
7. El sistema valida, registra el reclamo identificado con nombre y código, y genera un número de seguimiento con estado “Recibido”.

## Flujos alternativos

- **A1. No elige ningún mes o la descripción está vacía (paso 6):** el sistema no envía el reclamo.

## Reglas de negocio

- RN-03: el reclamo queda identificado; no hay opción anónima.

## Criterios de aceptación (de las historias de usuario)

**HU-49: Registro de reclamo ante la DAF** (5 PH)

- [ ] Permite elegir el o los meses afectados desde mi historial de aportes (HU-17).
- [ ] Exige una descripción y permite adjuntar un respaldo opcional.
- [ ] Queda identificado con mi nombre y código, sin opción anónima (RN-03).
- [ ] Genera un número de seguimiento con estado inicial “Recibido”.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-22 Registrar reclamo ante la DAF”.
- Relaciones: Incluye CU-10 (<<include>>).
