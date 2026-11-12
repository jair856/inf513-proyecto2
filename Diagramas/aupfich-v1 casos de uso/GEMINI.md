# Proyecto AUPFICH - Versión 1 (casos de uso y diagramas)

Sistema web de gestión administrativa y financiera de la AUPFICH. Taller de Grado, Scrum.

## Fuentes de verdad (léelas antes de actuar)
- `docs/historias/historias-alta-v1.md`: las 31 historias de prioridad Alta (Versión 1).
- `docs/casos-de-uso/00-indice.md`: lista de los 28 casos de uso, actores y relaciones.
- `docs/casos-de-uso/CU-XX-*.md`: un caso de uso por archivo.
- `docs/fuente/AUPFICH_Historias_de_Usuario.docx`: el Word original. Solo se lee; no se edita.

## Alcance
- Solo la Versión 1: historias de prioridad Alta. No agregues historias ni funciones nuevas.
- Si algo no está en las fuentes, pregunta antes de inventarlo.

## Actores permitidos (solo estos 5)
Usuario, Docente Afiliado, Secretario/a General, Secretario/a de Hacienda, Presidente.
- El sistema NUNCA es un actor. Las validaciones automáticas van en el flujo del caso de uso.
- No uses "Directiva", "Administrador", "Todos los roles" ni "Sistema Backend".

## Formato de los casos de uso
Un archivo `.md` por caso de uso, con: tabla de datos, descripción, precondiciones, postcondiciones, flujo principal numerado, flujos alternativos, reglas de negocio, criterios de aceptación (copiados de las historias) y notas.

## Diagramas (draw.io)
- Guarda cada diagrama como archivo `.drawio` en `diagramas/` con el formato `NN-modulo.drawio`.
- Además de guardarlo, ábrelo con el servidor MCP `drawio` para que yo lo vea y lo pueda editar.
- Notación UML de casos de uso:
  - Actor: figura de palito (`shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;`).
  - Caso de uso: óvalo con el texto "CU-XX Nombre" (`ellipse;whiteSpace=wrap;html=1;`).
  - Límite del sistema: rectángulo sin relleno con el título "Sistema AUPFICH - <módulo>" arriba.
  - Asociación actor-caso de uso: línea continua sin flecha.
  - `<<include>>` y `<<extend>>`: flecha punteada abierta (`dashed=1;endArrow=open;`) con la etiqueta. El `<<include>>` va del caso base al incluido; el `<<extend>>` va de la extensión al caso base.
- Estilo en blanco y negro, letra legible, sin cruces de líneas innecesarios.

## Idioma
Todo en español.
