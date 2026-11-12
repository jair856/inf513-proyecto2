# CU-17: Buscar documentos publicados

| Campo | Detalle |
|---|---|
| **ID** | CU-17 |
| **Nombre** | Buscar documentos publicados |
| **Módulo** | Gestión documental |
| **Actor(es)** | Docente Afiliado |
| **Historias de usuario** | HU-35 |
| **Versión** | 1 (prioridad Alta) |
| **Relaciones** | Ninguna |

## Descripción

Permite al docente buscar actas, resoluciones y balances publicados.

## Precondiciones

- El Docente Afiliado tiene la sesión iniciada.

## Postcondiciones

- El docente visualiza los documentos que coinciden con su búsqueda.

## Flujo principal

1. El docente abre “Documentos”.
2. Escribe una palabra y/o aplica filtros de tipo, fecha o etiqueta.
3. El sistema busca solo entre los documentos públicos publicados.
4. El sistema muestra los resultados del más reciente al más antiguo.
5. El docente abre un documento.

## Flujos alternativos

- **A1. Sin resultados (paso 3):** el sistema muestra un mensaje indicándolo.

## Reglas de negocio

- Nunca se muestran documentos reservados.

## Criterios de aceptación (de las historias de usuario)

**HU-35: Búsqueda de documentos publicados** (3 PH)

- [ ] Permite buscar por palabra, tipo, fecha o etiqueta.
- [ ] Solo muestra documentos públicos, nunca los reservados.
- [ ] Ordena los resultados del más reciente al más antiguo.

## Para el diagrama en draw.io

- Actor(es): Docente Afiliado.
- Óvalo: “CU-17 Buscar documentos publicados”.
