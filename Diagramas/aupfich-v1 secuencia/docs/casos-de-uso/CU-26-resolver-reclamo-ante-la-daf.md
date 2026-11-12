# CU-26: Resolver reclamo ante la DAF

| Campo | Detalle |
|---|---|
| **ID** | CU-26 |
| **Nombre** | Resolver reclamo ante la DAF |
| **Módulo** | Trámites gremiales |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-53 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Incluye CU-27 (<<include>>). |

## Descripción

Permite resolver un reclamo registrando su resultado y una respuesta para el docente.

## Precondiciones

- Secretario/a General abrió un trámite de reclamo (CU-24).

## Postcondiciones

- El reclamo queda “Resuelto” con su resultado y respuesta.

## Flujo principal

1. Secretario/a General revisa el reclamo.
2. Elige el resultado: corregido o no procede.
3. Escribe la respuesta para el docente.
4. Presiona “Resolver”.
5. El sistema valida que se haya elegido el resultado y escrito la respuesta.
6. El sistema cambia el estado a “Resuelto”.
7. El sistema ejecuta CU-27 para avisar al docente.

## Flujos alternativos

- **A1. Falta el resultado o la respuesta (paso 5):** el sistema no permite resolver.

## Criterios de aceptación (de las historias de usuario)

**HU-53: Resolución de reclamo ante la DAF** (3 PH)

- [ ] Exige elegir el resultado: corregido o no procede.
- [ ] Exige escribir una respuesta para el docente.
- [ ] Cambia el estado a “Resuelto”.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-26 Resolver reclamo ante la DAF”.
- Relaciones: Incluye CU-27 (<<include>>).
