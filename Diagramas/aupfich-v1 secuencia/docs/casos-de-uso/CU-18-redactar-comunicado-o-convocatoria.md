# CU-18: Redactar comunicado o convocatoria

| Campo | Detalle |
|---|---|
| **ID** | CU-18 |
| **Nombre** | Redactar comunicado o convocatoria |
| **Módulo** | Comunicación institucional |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-38, HU-39 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite redactar un comunicado oficial o una convocatoria a asamblea y enviarlo a aprobación de Presidente.

## Precondiciones

- Secretario/a General tiene la sesión iniciada.

## Postcondiciones

- El aviso queda “Pendiente de aprobación” y no se publica.

## Flujo principal

1. Secretario/a General abre “Comunicación > Nuevo aviso”.
2. Elige el tipo: comunicado o convocatoria.
3. Si es comunicado, ingresa título y contenido. Si es convocatoria, ingresa fecha, hora, lugar y orden del día.
4. El sistema valida los campos obligatorios.
5. Secretario/a General presiona “Enviar a aprobación”.
6. El sistema cambia el estado a “Pendiente de aprobación” y no lo publica.

## Flujos alternativos

- **A1. Guardar como borrador (comunicado):** el aviso queda como borrador y se puede enviar después.
- **A2. Faltan campos obligatorios (paso 4):** el sistema no permite enviar.
- **A3. El aviso es devuelto por Presidente (CU-19):** Secretario/a General lo corrige y lo vuelve a enviar.

## Reglas de negocio

- RN-04: ningún aviso se publica sin aprobación de Presidente.

## Criterios de aceptación (de las historias de usuario)

**HU-38: Redacción de comunicado** (3 PH)

- [ ] Pide título y contenido.
- [ ] Puede guardarse como borrador antes de enviarlo.
- [ ] Al enviarlo queda “Pendiente de aprobación” y no se publica.

**HU-39: Redacción de convocatoria a asamblea** (3 PH)

- [ ] Exige fecha, hora, lugar y orden del día.
- [ ] Al enviarla queda “Pendiente de aprobación”.
- [ ] Una vez aprobada, aparece en el calendario institucional (HU-46).

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-18 Redactar comunicado o convocatoria”.
