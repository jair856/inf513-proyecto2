# CU-14: Restringir documentos reservados

| Campo | Detalle |
|---|---|
| **ID** | CU-14 |
| **Nombre** | Restringir documentos reservados |
| **Módulo** | Gestión documental |
| **Actor(es)** | Presidente |
| **Historias de usuario** | HU-32 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite a Presidente marcar documentos como reservados para que solo los vean los cargos que autorice.

## Precondiciones

- Presidente tiene la sesión iniciada.
- El documento existe en el sistema.

## Postcondiciones

- El documento queda reservado y oculto para el Docente Afiliado.
- El cambio queda en la auditoría.

## Flujo principal

1. Presidente abre la lista de documentos y selecciona uno.
2. Presidente marca la opción “Reservado”.
3. Opcionalmente, habilita los cargos que podrán abrirlo.
4. El sistema guarda la condición.
5. El sistema oculta el documento de los listados y búsquedas del Docente Afiliado.
6. El sistema registra el cambio en la auditoría.

## Flujos alternativos

- **A1. Quitar la condición de reservado:** Presidente desmarca la opción y el documento vuelve a su visibilidad normal.
- **A2. Otro rol intenta marcar o quitar la condición:** el sistema niega el acceso.

## Reglas de negocio

- RN-05: solo Presidente puede restringir o liberar documentos.

## Criterios de aceptación (de las historias de usuario)

**HU-32: Restricción de documentos reservados** (3 PH)

- [ ] Presidente es el único cargo que puede marcar o quitar la condición de reservado.
- [ ] Los documentos reservados no aparecen en listados ni búsquedas del Docente Afiliado.
- [ ] Solo Presidente y los cargos que ella habilite expresamente pueden abrirlos.
- [ ] Cada cambio de condición queda registrado en auditoría.

## Notas y dependencias con la Versión 1

- La historia habla de “correspondencia interna”, pero el registro de correspondencia (HU-29) es de prioridad Media y queda fuera de la Versión 1. En la Versión 1 la restricción aplica a actas y resoluciones.

## Para el diagrama en draw.io

- Actor(es): Presidente.
- Óvalo: “CU-14 Restringir documentos reservados”.
