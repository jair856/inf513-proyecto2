# Proyecto AUPFICH - Versión 1 (casos de uso y diagramas)

Sistema web de gestión administrativa y financiera de la AUPFICH. Taller de Grado, Scrum.

## Fuentes de verdad (léelas antes de actuar)
- `docs/historias/historias-alta-v1.md`: las 31 historias de prioridad Alta (Versión 1).
- `docs/casos-de-uso/00-indice.md`: lista de los 28 casos de uso, actores y relaciones.
- `docs/casos-de-uso/CU-XX-*.md`: un caso de uso por archivo.
- `docs/componentes/README.md` y `docs/componentes/NN-*.md`: los 8 diagramas de componentes (fuente en Mermaid, tablas de componentes e interfaces).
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

## Diagramas de componentes (draw.io)
Las fuentes son los archivos `docs/componentes/NN-*.md`. Cada uno trae un diagrama Mermaid, una tabla de componentes y una tabla de interfaces.
- Dibuja solo los componentes, interfaces y flechas que están en el archivo `.md`. No agregues, quites ni renombres nada. Si falta algo, pregunta.
- Guarda cada diagrama como `diagramas/componentes/NN-modulo.drawio` (mismo nombre que su `.md`).
- Dos formas de dibujar (la de prompts en cada `.md` es la A):
  - A. Abrir el Mermaid con `open_drawio_mermaid`. Es rápido. Esa herramienta no guarda archivos: hay que guardar desde draw.io (File > Save as > Device) o pasar a la forma B.
  - B. Escribir tú el XML de draw.io en `diagramas/componentes/NN-modulo.drawio` y abrirlo con `open_drawio_xml`. Da control del orden y usa la notación de abajo. Para editar un `.drawio` local usa `list_pages`, `get_page` y `set_page`.
- Notación (blanco y negro, letra legible, sin cruces innecesarios):
  - Capas como contenedores con título: "Capa de presentación", "Capa de lógica: módulo <nombre>" y "Datos". Los módulos o servicios de afuera van en otro contenedor.
  - Componente: forma UML de componente con el texto "ID Nombre" (por ejemplo "SEG-01 Autenticación"). Busca la forma con `search_shapes` ("UML component"). Si no aparece, usa un rectángulo `shape=module;jettyWidth=8;jettyHeight=4;whiteSpace=wrap;html=1;`.
  - Datos: cilindro (`shape=cylinder3;whiteSpace=wrap;html=1;boundedLbl=1;backgroundOutline=1;`).
  - Algo de otro módulo, servicio o sistema externo: mismo dibujo con borde punteado (`dashed=1;`).
  - Uso directo: línea continua con flecha. Dependencia entre componentes o módulos: línea punteada con flecha abierta (`dashed=1;endArrow=open;`) y la interfaz como etiqueta.
- No dibujes actores en los diagramas de componentes. El servidor de correo es un sistema externo, no un actor.
- El Word no define tecnología: no pongas nombres de lenguajes, frameworks ni bases de datos.

