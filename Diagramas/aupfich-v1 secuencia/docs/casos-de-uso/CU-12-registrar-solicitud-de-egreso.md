# CU-12: Registrar solicitud de egreso

| Campo | Detalle |
|---|---|
| **ID** | CU-12 |
| **Nombre** | Registrar solicitud de egreso |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Secretario/a de Hacienda |
| **Historias de usuario** | HU-20 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite registrar una solicitud de egreso con su concepto, monto y comprobante, para que Presidente la autorice antes de desembolsar el dinero.

## Precondiciones

- Secretario/a de Hacienda tiene la sesión iniciada.

## Postcondiciones

- La solicitud queda en estado “Pendiente de autorización” y no afecta el saldo.
- Presidente recibe un aviso en el portal.

## Flujo principal

1. Secretario/a de Hacienda abre “Egresos > Nueva solicitud”.
2. Completa fecha, concepto, monto y beneficiario.
3. Adjunta el comprobante (PDF o imagen).
4. Presiona “Guardar”.
5. El sistema valida los campos obligatorios y el tipo de archivo.
6. El sistema crea la solicitud en estado “Pendiente de autorización” sin afectar el saldo.
7. El sistema muestra un aviso a Presidente en el portal.

## Flujos alternativos

- **A1. Falta un campo o el comprobante (paso 5):** el sistema no guarda y marca lo faltante.
- **A2. Formato de archivo no permitido (paso 5):** el sistema rechaza el archivo.

## Reglas de negocio

- Secretario/a de Hacienda solo registra la solicitud; no puede autorizarla.

## Criterios de aceptación (de las historias de usuario)

**HU-20: Registro de solicitud de egreso** (5 PH)

- [ ] Campos obligatorios: fecha, concepto, monto, beneficiario y comprobante adjunto (PDF o imagen).
- [ ] Toda solicitud nace con estado “Pendiente de autorización” y no afecta el saldo.
- [ ] Secretario/a de Hacienda solo registra la solicitud y no puede autorizarla.
- [ ] Presidente recibe un aviso en el portal de que hay una solicitud pendiente.

## Para el diagrama en draw.io

- Actor(es): Secretario/a de Hacienda.
- Óvalo: “CU-12 Registrar solicitud de egreso”.
