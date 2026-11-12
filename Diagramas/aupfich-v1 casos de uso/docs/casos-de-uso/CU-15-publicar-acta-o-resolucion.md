# CU-15: Publicar acta o resolución

| Campo | Detalle |
|---|---|
| **ID** | CU-15 |
| **Nombre** | Publicar acta o resolución |
| **Módulo** | Gestión documental |
| **Actor(es)** | Secretario/a General |
| **Historias de usuario** | HU-33 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite subir al repositorio las actas y resoluciones de asamblea en PDF para que los docentes las consulten.

## Precondiciones

- Secretario/a General tiene la sesión iniciada.

## Postcondiciones

- El documento queda publicado y visible para los docentes (si no es reservado).

## Flujo principal

1. Secretario/a General abre “Documentos > Publicar”.
2. Elige el tipo: acta o resolución.
3. Completa título, fecha, gestión y etiquetas.
4. Sube el archivo PDF.
5. El sistema valida los campos y el formato.
6. Secretario/a General revisa y confirma la publicación.
7. El sistema publica el documento en el repositorio y lo hace visible a los docentes.

## Flujos alternativos

- **A1. Archivo que no es PDF (paso 5):** el sistema lo rechaza.
- **A2. Documento reservado (CU-14):** el sistema no lo muestra a los docentes.
- **A3. Cancelar antes de confirmar (paso 6):** el documento no se publica y no es visible.

## Reglas de negocio

- El repositorio es único y se organiza con etiquetas, sin carpetas.
- El documento solo es visible tras confirmar su publicación.

## Criterios de aceptación (de las historias de usuario)

**HU-33: Publicación de actas y resoluciones** (3 PH)

- [ ] Cada archivo se sube con título, tipo (acta o resolución), fecha y gestión.
- [ ] El repositorio es único y se organiza con etiquetas, sin carpetas.
- [ ] El documento solo es visible para los docentes tras confirmar su publicación.
- [ ] Los documentos reservados (HU-32) no se muestran a los docentes.

## Para el diagrama en draw.io

- Actor(es): Secretario/a General.
- Óvalo: “CU-15 Publicar acta o resolución”.
