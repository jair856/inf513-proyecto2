# CU-11: Emitir certificado digital con código QR

| Campo | Detalle |
|---|---|
| **ID** | CU-11 |
| **Nombre** | Emitir certificado digital con código QR |
| **Módulo** | Aportes y finanzas |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-19 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite al docente emitir y descargar su Certificado de Aportes al Día en PDF, con un código QR que verifica su validez en la web.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El docente obtiene un PDF con código QR verificable.

## Flujo principal

1. El docente abre “Certificado de aportes al día”.
2. El sistema revisa las cuotas del docente (100 Bs/mes).
3. Si el docente está al día, el sistema habilita el botón “Emitir certificado”.
4. El docente presiona el botón.
5. El sistema genera el PDF con los datos del docente y un código QR que enlaza a la verificación en la web.
6. El docente descarga el PDF.

## Flujos alternativos

- **A1. Meses pendientes (paso 3):** el sistema deshabilita el botón y muestra una alerta con el detalle de las cuotas no conciliadas.

## Reglas de negocio

- RN-08: cuota fija de 100 Bs/mes.
- El botón de emisión se habilita solo si el docente está al día.

## Criterios de aceptación (de las historias de usuario)

**HU-19: Emisión de Certificado Digital con Código QR** (5 PH)

- [ ] Se habilita el botón de emisión únicamente si el docente está al día en sus cuotas (100 Bs/mes).
- [ ] Si existen meses pendientes, despliega una alerta con el detalle de las cuotas no conciliadas.
- [ ] Genera un archivo PDF con un código QR que permite verificar su validez en la web.

## Notas y dependencias con la Versión 1

- El diseño debe incluir la página web de verificación a la que apunta el QR.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-11 Emitir certificado digital con código QR”.
