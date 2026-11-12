# CU-09: Validar total de la planilla y cerrar el mes

| Campo | Detalle |
|---|---|
| **ID** | CU-09 |
| **Nombre** | Validar total de la planilla y cerrar el mes |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Secretario/a de Hacienda |
| **Historias de usuario** | HU-15 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Compara la suma de los aportes digitados con el total impreso de la planilla y cierra el mes si coinciden.

## Precondiciones

- Los aportes del mes fueron digitados (CU-08).

## Postcondiciones

- El mes queda cerrado y no se puede modificar.

## Flujo principal

1. Secretario/a de Hacienda abre el cierre del mes.
2. El sistema pide el total impreso de la planilla.
3. Secretario/a de Hacienda ingresa el total.
4. El sistema suma los aportes digitados y los compara con el total ingresado.
5. Si coinciden, el sistema habilita “Cerrar mes”.
6. Secretario/a de Hacienda cierra el mes.
7. El sistema marca el mes como cerrado y bloquea cualquier modificación.

## Flujos alternativos

- **A1. La suma no coincide (paso 5):** el sistema muestra la diferencia y no permite cerrar el mes; Secretario/a de Hacienda corrige en CU-08 y repite la validación.

## Reglas de negocio

- Un mes cerrado no se puede modificar.

## Criterios de aceptación (de las historias de usuario)

**HU-15: Validación del total de la planilla y cierre del mes** (3 PH)

- [ ] Pide ingresar el total impreso de la planilla.
- [ ] Si la suma digitada no coincide, muestra la diferencia y no permite cerrar el mes.
- [ ] Una vez cerrado, el mes no se puede modificar.

## Para el diagrama en draw.io

- Actor(es): Secretario/a de Hacienda.
- Óvalo: “CU-09 Validar total de la planilla y cerrar el mes”.
