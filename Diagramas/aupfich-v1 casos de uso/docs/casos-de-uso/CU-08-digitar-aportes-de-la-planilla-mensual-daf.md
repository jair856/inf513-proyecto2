# CU-08: Digitar aportes de la planilla mensual DAF

| Campo | Detalle |
|---|---|
| **ID** | CU-08 |
| **Nombre** | Digitar aportes de la planilla mensual DAF |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Secretario/a de Hacienda |
| **Historias de usuario** | HU-14 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Incluye CU-07 (<<include>>). |

## Descripción

Permite registrar, docente por docente, los aportes que figuran en la planilla impresa mensual de la DAF.

## Precondiciones

- Secretario/a de Hacienda tiene la sesión iniciada.
- Dispone de la planilla impresa del mes.

## Postcondiciones

- Los aportes quedan registrados por docente y mes.
- Cada aporte queda en la auditoría con responsable y fecha.

## Flujo principal

1. Secretario/a de Hacienda abre “Aportes > Planilla mensual” y elige el mes y año.
2. Busca al docente con CU-07.
3. El sistema muestra los datos del docente.
4. Registra el monto del aporte (cuota fija de 100 Bs/mes).
5. El sistema valida que no exista un aporte de ese docente para ese mes.
6. El sistema guarda el aporte y registra en la auditoría quién lo digitó y cuándo.
7. Repite los pasos 2 a 6 por cada docente de la planilla y, al terminar, continúa con CU-09.

## Flujos alternativos

- **A1. Mes ya registrado para ese docente (paso 5):** el sistema rechaza el aporte.
- **A2. Mes cerrado (paso 1):** el sistema no permite registrar ni modificar aportes de ese mes.

## Reglas de negocio

- RN-08: cuota fija de 100 Bs/mes.
- No se registra dos veces el mismo mes para el mismo docente.

## Criterios de aceptación (de las historias de usuario)

**HU-14: Digitación de aportes de la planilla mensual DAF** (5 PH)

- [ ] Selecciona al docente con la búsqueda rápida (HU-10) y registra el mes y el monto.
- [ ] La cuota fija es de 100 Bs/mes (RN-08).
- [ ] No permite registrar dos veces el mismo mes para el mismo docente.
- [ ] Registra en auditoría quién digitó cada aporte y cuándo.

## Para el diagrama en draw.io

- Actor(es): Secretario/a de Hacienda.
- Óvalo: “CU-08 Digitar aportes de la planilla mensual DAF”.
- Relaciones: Incluye CU-07 (<<include>>).
