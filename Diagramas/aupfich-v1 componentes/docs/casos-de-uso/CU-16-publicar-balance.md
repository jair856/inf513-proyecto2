# CU-16: Publicar balance

| Campo | Detalle |
|---|---|
| **ID** | CU-16 |
| **Nombre** | Publicar balance |
| **Módulo** | Gestión documental |
| **Actor(es)** | Secretario/a de Hacienda |
| **Historias de usuario** | HU-34 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite subir al repositorio los balances económicos en PDF para que los afiliados verifiquen el manejo del dinero.

## Precondiciones

- Secretario/a de Hacienda tiene la sesión iniciada.

## Postcondiciones

- El balance queda publicado y visible para los docentes.

## Flujo principal

1. Secretario/a de Hacienda abre “Documentos > Publicar balance”.
2. Completa título, período y gestión.
3. Sube el archivo PDF del balance.
4. El sistema valida los campos y el formato.
5. Secretario/a de Hacienda revisa y confirma la publicación.
6. El sistema publica el balance y lo hace visible a los docentes.

## Flujos alternativos

- **A1. Archivo que no es PDF (paso 4):** el sistema lo rechaza.
- **A2. Cancelar antes de confirmar (paso 5):** el balance no se publica.

## Reglas de negocio

- El documento solo es visible tras confirmar su publicación.

## Criterios de aceptación (de las historias de usuario)

**HU-34: Publicación de balances** (3 PH)

- [ ] Cada balance se sube con título, período y gestión.
- [ ] Puede usarse un PDF exportado de un reporte económico (HU-27).
- [ ] Solo es visible para los docentes tras confirmar su publicación.

## Notas y dependencias con la Versión 1

- La historia menciona exportar el PDF desde un reporte económico (HU-27), que es de prioridad Media y queda fuera de la Versión 1. En la Versión 1 el balance se prepara fuera del sistema y se sube en PDF.

## Para el diagrama en draw.io

- Actor(es): Secretario/a de Hacienda.
- Óvalo: “CU-16 Publicar balance”.
