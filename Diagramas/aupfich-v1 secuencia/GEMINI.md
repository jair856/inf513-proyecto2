# Proyecto AUPFICH - Versión 1 (casos de uso y diagramas)

Sistema web de gestión administrativa y financiera de la AUPFICH. Taller de Grado, Scrum.

## Fuentes de verdad (léelas antes de actuar)
- `docs/historias/historias-alta-v1.md`: las 31 historias de prioridad Alta (Versión 1).
- `docs/casos-de-uso/00-indice.md`: lista de los 28 casos de uso, actores y relaciones.
- `docs/casos-de-uso/CU-XX-*.md`: un caso de uso por archivo.
- `docs/componentes/README.md` y `docs/componentes/NN-*.md`: los 8 diagramas de componentes (fuente en Mermaid, tablas de componentes e interfaces).
- `docs/secuencia/README.md` y `docs/secuencia/DS-NN-*.md`: los diagramas de secuencia, uno por caso de uso (Mermaid, tabla de participantes y tabla de cobertura).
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

## Diagramas de secuencia (draw.io)
Las fuentes son los archivos `docs/secuencia/DS-NN-*.md` (DS-NN corresponde a CU-NN). Cada uno trae un diagrama Mermaid `sequenceDiagram` (CU-28 trae dos), una tabla de participantes y una tabla de cobertura del caso de uso.
- Se apoyan en tres fuentes que deben coincidir: las historias Alta (criterios de aceptación), el caso de uso (pasos y flujos alternos) y el diagrama de componentes (participantes y flechas permitidas).
- Dibuja solo los participantes y mensajes que están en el `.md`. No agregues, quites ni renombres nada. Si falta algo, pregunta.
- Los participantes con código (por ejemplo `FIN-07 Autorización de egresos`) son componentes de `docs/componentes/`. Una llamada entre dos componentes solo es válida si existe esa flecha en el diagrama de componentes; si hace falta una nueva, agrégala primero allá.
- Actores: solo los 5 permitidos. El sistema nunca es actor. El servidor de correo es un participante externo, no un actor.
- Guarda cada diagrama como `diagramas/secuencia/DS-NN-nombre.drawio` (mismo nombre que su `.md`). El de CU-28 lleva dos páginas: «A copia manual» y «B respaldo automático».
- Dos formas de dibujar:
  - A. Abrir el Mermaid con `open_drawio_mermaid`. Esa herramienta no guarda archivos. Si el resultado se inserta como una imagen que no se puede editar, usa la forma B.
  - B. Escribir tú el XML de draw.io en `diagramas/secuencia/DS-NN-nombre.drawio` y abrirlo con `open_drawio_xml`. Para editar un `.drawio` local usa `list_pages`, `get_page` y `set_page`.
- Notación UML de secuencia (blanco y negro, letra legible):
  - Actor: figura de palito (`shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;`).
  - Participante: línea de vida (busca la forma con `search_shapes`: "UML lifeline") con el texto "ID Nombre". Todas en una fila arriba, en el orden del `.md`.
  - Mensaje: flecha continua con punta cerrada y el texto encima. Respuesta: flecha punteada con punta abierta (`dashed=1;endArrow=open;`). Mensaje a sí mismo: flecha que vuelve a la misma línea de vida.
  - `alt`, `opt` y `loop`: marco UML (`shape=umlFrame`) con la palabra en la pestaña y la condición entre corchetes. En un `alt`, las ramas se separan con línea punteada.
  - `Note`: nota de draw.io junto a las líneas de vida que indica.
  - No numeres los mensajes. Respeta el orden vertical del `.md`.
- El Word no define tecnología: no pongas nombres de lenguajes, frameworks ni bases de datos.

