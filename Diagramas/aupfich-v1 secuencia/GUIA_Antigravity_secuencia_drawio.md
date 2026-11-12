# Guía: diagramas de secuencia con Antigravity + draw.io MCP

Esta guía complementa a `GUIA_Antigravity_drawio.md` (casos de uso) y a `GUIA_Antigravity_componentes_drawio.md` (componentes). Te lleva desde el Word de historias de usuario hasta los diagramas de secuencia de la Versión 1 abiertos en draw.io, conectados con los casos de uso y con los diagramas de componentes.

> Antigravity y el paquete de draw.io cambian seguido. Los menús pueden variar un poco. Si algo no coincide, usa la idea general y revisa la documentación oficial.

---

## 1. Qué obtienes y cómo se conecta todo

| Qué | Dónde |
|---|---|
| 28 archivos de secuencia, uno por caso de uso (29 diagramas) | `docs/secuencia/DS-01-…` a `DS-28-…` |
| Índice, leyenda, relaciones y uso de cada componente | `docs/secuencia/README.md` |
| Reglas para que la IA no invente | `GEMINI.md` (con la sección de secuencia) |
| Diagramas `.drawio` (los generas con esta guía) | `diagramas/secuencia/` |

La cadena completa:

```
Word → historias Alta → casos de uso → componentes → secuencia → Antigravity → MCP drawio → .drawio
```

Cada diagrama de secuencia se apoya en tres fuentes a la vez:

| Fuente | Qué define en la secuencia |
|---|---|
| **Historia de usuario (Alta)** | Los criterios de aceptación: lo que el diagrama debe cumplir. |
| **Caso de uso** | El orden de los pasos, los flujos alternos (A1, A2…) y quién es el actor. |
| **Diagrama de componentes** | Los participantes y qué componente puede llamar a cuál. |

Cada archivo `DS-NN` trae una tabla de **cobertura** que une cada paso del caso de uso y cada criterio de la historia con el mensaje o bloque del diagrama donde se ve. Así puedes comprobar que no falta nada.

**Solo prioridad Alta.** El Word tiene 62 historias; las Alta son 31 (107 PH) y dan 28 casos de uso.

---

## 2. Cómo se pasó de caso de uso a secuencia

Sirve para revisar los diagramas o hacer uno nuevo sin depender de la IA.

1. **Un caso de uso = un diagrama** (CU-28 tiene dos, porque incluye un proceso programado sin actor).
2. **Participantes, de izquierda a derecha:** actor → pantalla → componentes de lógica → datos → servicios. Todos salen del diagrama de componentes y llevan su código (por ejemplo `FIN-07 Autorización de egresos`).
3. **Cada paso del flujo principal del caso de uso es un mensaje** que va del actor a la pantalla, de la pantalla al componente, y del componente a los datos o a otro componente.
4. **Cada flujo alterno (A1, A2…) es un bloque.** Si reemplaza el flujo principal, es `alt`. Si solo ocurre a veces, es `opt`. Si se repite, es `loop`. El título del bloque lleva el nombre del flujo alterno.
5. **Un `<<include>>` o un «continúa con CU-XX» se convierte en una llamada al componente del otro caso de uso, más una nota «ver DS-XX».** Ejemplo: CU-06 incluye CU-07, así que PAD-02 llama a PAD-03.
6. **Las validaciones automáticas son mensajes del componente a sí mismo.** El sistema nunca es actor.
7. **Los procesos automáticos son componentes que arrancan solos.** El cierre de sesión a los 15 minutos es SEG-03; el respaldo diario es SEG-07.
8. **Regla de oro:** una llamada entre dos componentes solo existe si hay una flecha entre ellos en el diagrama de componentes. Si necesitas una nueva, agrégala primero en el diagrama de componentes.

Esta regla ya se comprobó con un script en los 29 diagramas: **0 llamadas sin su flecha**.

---

## 3. Requisitos

1. **Antigravity** instalado, con sesión iniciada.
2. **Node.js LTS.** El servidor de draw.io se ejecuta con `npx`. Comprueba con `node -v`.
3. **Un navegador** (Chrome, Edge o Firefox).
4. **Pandoc** (solo si cambias el Word): Windows `winget install JohnMacFarlane.Pandoc`; Mac `brew install pandoc`.

---

## 4. Preparar el proyecto

Si ya tienes la carpeta `aupfich-v1` de los casos de uso y componentes:

1. Copia dentro de ella lo nuevo:
   - La carpeta `docs/secuencia/` completa.
   - `GUIA_Antigravity_secuencia_drawio.md`.
   - `GEMINI.md` (**reemplaza** el anterior: trae todo lo anterior más la sección de secuencia).
   - `docs/componentes/01-seguridad-y-acceso.md` (se agregó una flecha: SEG-03 → SEG-P1).
2. Crea la carpeta vacía `diagramas/secuencia/`.
3. En Antigravity: **File → Open Folder** y elige `aupfich-v1`. Debe ser la carpeta del proyecto, no una que la contenga.

Si usas el ZIP completo `aupfich-v1-secuencia.zip`, ya viene todo junto: descomprímelo y abre esa carpeta.

> Si tu versión de Antigravity no lee `GEMINI.md`, copia su contenido a `.agents/rules/aupfich.md` (o `.agent/rules/`), o pégalo en **Customizations → Rules → + Workspace**.

---

## 5. Conectar el servidor MCP de draw.io

Si ya lo hiciste en la guía de componentes, salta a 5.3.

### 5.1 Agregar el servidor

| Versión de Antigravity | Dónde |
|---|---|
| **IDE** | Panel del agente → menú **…** → **MCP Servers** → **Manage MCP Servers** → **View raw config**. |
| **App** | **Settings** → **Customizations** → **Installed MCP Servers**. |
| **CLI** | Escribe `/mcp` y Enter, o edita el archivo. |

El archivo es `mcp_config.json`: global en `~/.gemini/config/mcp_config.json`, o por proyecto en `<proyecto>/.agents/mcp_config.json`. El botón **View raw config** abre el correcto.

### 5.2 Configuración

Mac / Linux (también en `mcp_config.example.json`):

```json
{
  "mcpServers": {
    "drawio": {
      "command": "npx",
      "args": ["-y", "@drawio/mcp"]
    }
  }
}
```

Windows, si el anterior no arranca (en `mcp_config.windows.example.json`):

```json
{
  "mcpServers": {
    "drawio": {
      "command": "cmd",
      "args": ["/c", "npx", "-y", "@drawio/mcp"]
    }
  }
}
```

Si el archivo ya tiene otros servidores, no borres nada: agrega solo el bloque `"drawio": { … }` dentro de `mcpServers`, con coma. Guarda; si no aparece, reinicia Antigravity.

### 5.3 Herramientas y comprobación

| Herramienta | Para qué sirve |
|---|---|
| `open_drawio_mermaid` | Abre un diagrama Mermaid en draw.io. |
| `open_drawio_xml` | Abre un diagrama escrito como XML de draw.io. |
| `open_drawio_csv` | Abre un diagrama a partir de datos CSV. |
| `search_shapes` | Busca formas de draw.io por nombre (por ejemplo, “UML lifeline”). |
| `list_pages`, `get_page`, `set_page` | Leen y escriben páginas de un `.drawio` local. |

Las herramientas `open_drawio_*` **no guardan archivos**: abren draw.io en el navegador.

Comprobación, en el chat del agente:

```
Lista las herramientas del servidor MCP "drawio" y dime qué hace cada una.
```

Prueba con un diagrama de secuencia:

```
Con el MCP drawio y open_drawio_mermaid, abre este diagrama de prueba:
sequenceDiagram
  actor U as Usuario
  participant A as SEG-P1 Pantalla de acceso
  participant B as SEG-01 Autenticación
  U->>A: ingresa usuario y contraseña
  A->>B: ingresar(usuario, contraseña)
  B-->>A: sesión iniciada
```

Si se abre una pestaña del navegador con el diagrama, la conexión funciona.

---

## 6. Conectar las tres fuentes con la IA

### 6.1 Primer prompt: comprobar el alcance

Antes de dibujar nada:

```
Lee GEMINI.md, docs/historias/historias-alta-v1.md, docs/casos-de-uso/00-indice.md, docs/componentes/README.md y docs/secuencia/README.md.
Dime: cuántas historias Alta hay, cuántos casos de uso, cuántos diagramas de componentes, cuántos archivos de secuencia y cuántos diagramas de secuencia en total.
Después dime qué historias del Word NO están en la Versión 1.
No modifiques ningún archivo.
```

Respuesta esperada: **31 historias, 28 casos de uso, 8 diagramas de componentes, 28 archivos de secuencia y 29 diagramas.** Si da otros números, pídele que vuelva a leer.

### 6.2 Revisar que las tres fuentes coinciden

```
Para el diagrama docs/secuencia/DS-13-autorizar-o-rechazar-egreso.md, comprueba tres cosas:
1) Que cada paso y flujo alterno de docs/casos-de-uso/CU-13-*.md tenga un mensaje o bloque en el diagrama.
2) Que cada criterio de aceptación de HU-22 y HU-23 en docs/historias/historias-alta-v1.md esté cubierto.
3) Que cada llamada entre componentes exista como flecha en docs/componentes/03-aportes-y-finanzas.md.
Muéstrame una tabla con lo que falta, si algo falta. No modifiques nada.
```

Cambia `DS-13`, `CU-13`, `HU-22/HU-23` y `03-aportes-y-finanzas` por los del diagrama que quieras revisar. Para revisar los 28 de una vez, usa el prompt de la sección 8.2.

### 6.3 Si cambia algo, en qué orden propagarlo

El orden importa porque cada eslabón depende del anterior:

```
Word → historias Alta → casos de uso → componentes → secuencia
```

Si cambias el Word, convierte a Markdown (`pandoc docs/fuente/AUPFICH_Historias_de_Usuario.docx -t gfm --wrap=none -o docs/historias/historias-completas.md`) y pide:

```
El Word cambió y ya está en docs/historias/historias-completas.md.
Paso 1: actualiza docs/historias/historias-alta-v1.md con solo las historias Alta y dime qué se agregó, quitó o cambió.
Paso 2: dime qué casos de uso (CU-XX) se ven afectados.
Paso 3: dime qué componentes (por ID) se ven afectados.
Paso 4: dime qué diagramas de secuencia (DS-XX) se ven afectados. Usa la tabla «Qué componente aparece en qué secuencias» de docs/secuencia/README.md.
No cambies nada todavía. Espera mi aprobación.
```

Si solo cambia un componente, usa esa misma tabla del README para saber qué secuencias revisar.

---

## 7. Generar los diagramas

Hay dos rutas.

| | Ruta A: desde Mermaid | Ruta B: XML de draw.io |
|---|---|---|
| Herramienta | `open_drawio_mermaid` | `open_drawio_xml` |
| Velocidad | Muy rápida | Más lenta |
| Notación UML (líneas de vida, marcos `alt`) | La que genera draw.io | La definida en `GEMINI.md` |
| Guarda el `.drawio` | No: lo guardas tú desde el navegador | Sí: la IA lo escribe en `diagramas/secuencia/` |
| Cuándo usarla | Primera revisión | Entrega final |

> **Comprueba la Ruta A con el primer diagrama.** Según la documentación de draw.io, el Mermaid se inserta como diagrama editable (formas y conectores) o como una sola imagen SVG. No pude confirmar qué tipos de diagrama convierte a formas editables. Si puedes seleccionar y mover cada línea de vida y cada flecha, es editable. Si es una sola imagen, usa la Ruta B.

### 7.1 Ruta A: desde Mermaid

Cada archivo `docs/secuencia/DS-NN-*.md` termina con su propio prompt:

```
Lee GEMINI.md, docs/casos-de-uso/CU-01-iniciar-sesion.md y docs/secuencia/DS-01-iniciar-sesion.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites participantes ni mensajes. Después dime si algo quedó cortado o encimado.
```

Hazlos **de uno en uno**, por módulo. Orden recomendado:

| Orden | Módulo | Diagramas | Por qué |
|---|---|---|---|
| 1 | Padrón de afiliados | DS-07, DS-06, DS-05 | DS-07 es el más corto: sirve de prueba. |
| 2 | Seguridad y acceso | DS-01, DS-02, DS-03, DS-04, DS-28 | Es la base de los demás. |
| 3 | Aportes y finanzas | DS-08 a DS-13 | El módulo más grande. |
| 4 | Gestión documental | DS-14 a DS-17 | |
| 5 | Comunicación institucional | DS-18 a DS-20 | |
| 6 | Trámites gremiales | DS-24, DS-21, DS-22, DS-23, DS-25, DS-26, DS-27 | La notificación (DS-27) cierra el módulo. |

Si prefieres pedir un módulo entero, hazlo así (la IA los abre uno tras otro):

```
Lee GEMINI.md y docs/secuencia/README.md.
Abre en draw.io, uno por uno y con open_drawio_mermaid, los diagramas del módulo «Padrón de afiliados»: DS-05, DS-06 y DS-07 (archivos en docs/secuencia/).
Después de abrir cada uno, dime si algo quedó cortado o encimado y espera mi respuesta antes de abrir el siguiente.
No cambies, agregues ni quites participantes ni mensajes.
```

Luego, en el navegador:

1. Revisa y mueve lo que haga falta.
2. **File → Save as → Device**, con el mismo nombre del `.md` (por ejemplo `DS-01-iniciar-sesion.drawio`), en `diagramas/secuencia/`. El navegador no guarda en tu carpeta por sí solo.

**CU-28** tiene dos diagramas (A manual y B automático). Ábrelos por separado y guárdalos como dos páginas del mismo `.drawio`, o como dos archivos si prefieres.

### 7.2 Ruta B: XML con notación UML (entrega final)

Para que la IA escriba el `.drawio` por ti:

```
Lee GEMINI.md, docs/casos-de-uso/CU-13-autorizar-o-rechazar-egreso.md y docs/secuencia/DS-13-autorizar-o-rechazar-egreso.md.
Dibuja el diagrama de secuencia como XML de draw.io, siguiendo la sección «Diagramas de secuencia» de GEMINI.md:
- Usa search_shapes con "UML lifeline" para elegir la forma de las líneas de vida.
- Un participante por cada línea «participant» o «actor» del Mermaid, en el mismo orden, con el texto «ID Nombre».
- Un mensaje por cada flecha del Mermaid, en el mismo orden de arriba hacia abajo, con el mismo texto. Respuestas punteadas.
- Los bloques alt, opt y loop como marcos UML con su condición entre corchetes.
- Las notas (Note over) como notas de draw.io.
- Sin numerar los mensajes.
Guarda el XML en diagramas/secuencia/DS-13-autorizar-o-rechazar-egreso.drawio y ábrelo con open_drawio_xml.
No agregues participantes ni mensajes que no estén en el archivo. Al final dime cuántos participantes y cuántos mensajes dibujaste.
```

Compara los números con la tabla del `docs/secuencia/README.md` (columnas «Participantes» y «Mensajes»). Por ejemplo, DS-13 tiene 7 participantes y 21 mensajes.

### 7.3 Corregir un diagrama

```
En diagramas/secuencia/DS-08-digitar-aportes-de-la-planilla-mensual-daf.drawio las etiquetas de los mensajes se cortan y los marcos se superponen.
Ensancha la separación entre líneas de vida y reacomoda los marcos, sin cambiar participantes ni mensajes. Guárdalo y ábrelo de nuevo.
```

---

## 8. Revisión de calidad

### 8.1 Lista de comprobación por diagrama

- [ ] Los participantes son los de la tabla «Participantes» del `.md`, en ese orden.
- [ ] Hay un bloque por cada flujo alterno del caso de uso (A1, A2…).
- [ ] No hay actores que no sean de los 5, ni el «Sistema» como actor.
- [ ] Los mensajes están en el orden del `.md` y ninguno falta.
- [ ] Las respuestas van punteadas.
- [ ] Ningún texto se corta.

### 8.2 Revisar los 28 de una vez

```
Compara docs/secuencia/README.md con docs/casos-de-uso/00-indice.md y docs/componentes/README.md.
Dime: 1) si algún caso de uso (CU-01 a CU-28) no tiene su diagrama de secuencia, 2) si alguna historia Alta no está en la columna «Historias» de algún DS, y 3) si algún componente no aparece en ninguna secuencia (los SRV-D1, SRV-D2 y SRV-D3 no cuentan).
No modifiques nada.
```

La entrega actual ya cumple esto: los 28 casos de uso y las 31 historias están cubiertos, y todos los componentes aparecen en alguna secuencia.

---

## 9. Exportar y mantener

1. **Para el informe:** en draw.io, **File → Export as → PNG** (o SVG o PDF).
2. **Para reabrir un `.drawio`:** en diagrams.net elige **Open → Device**, o instala la extensión “Draw.io Integration” en el editor de Antigravity (compatible con VS Code).
3. **Los `.md` son la fuente.** Si cambias un diagrama a mano, actualiza también su `.md` (el Mermaid y la tabla de cobertura). Si no, la próxima vez que lo generes volverás a la versión anterior.
4. **Si cambia el flujo de un caso de uso,** cambia primero el `CU-XX`, luego el `DS-XX` y su tabla de cobertura.

---

## 10. Problemas frecuentes

| Problema | Qué hacer |
|---|---|
| `drawio` no aparece en la lista de servidores | Revisa que el JSON sea válido. Guarda, pulsa **Refresh** y reinicia Antigravity. |
| Error “`npx` no se reconoce” | Instala Node.js LTS y reinicia Antigravity. En Windows usa la variante con `cmd /c`. |
| El navegador no se abre | Pide al agente el enlace que devolvió la herramienta y ábrelo a mano. Revisa el bloqueo de ventanas emergentes. |
| El diagrama se abre como una imagen que no se puede editar | Usa la Ruta B (`open_drawio_xml`). |
| Las etiquetas largas se cortan | En la Ruta B pide: «Ensancha la separación entre líneas de vida». En la Ruta A, mueve las líneas de vida a mano. |
| Los bloques `alt`/`opt` no aparecen como marcos | Es una limitación del importador de Mermaid. Usa la Ruta B. |
| El diagrama es muy ancho (por ejemplo DS-01 o DS-28) | Es normal: tienen 7 u 8 participantes. Exporta a SVG o PDF y ajusta la escala, o usa un lienzo grande. |
| La IA agrega mensajes o participantes nuevos | Dile: «Usa solo los participantes y mensajes de docs/secuencia/DS-NN-*.md. No agregues ninguno.» |
| La IA pone «Sistema» o «Administrador» como actor | Dile: «Sigue GEMINI.md: solo los 5 actores permitidos y el sistema nunca es actor.» |
| Pierdes el diagrama al cerrar la pestaña | Las herramientas `open_drawio_*` no guardan. Usa **Save as → Device** o la Ruta B. |
| Un mensaje en Mermaid da error de sintaxis al editarlo | Evita `;` y `#` dentro del texto de un mensaje: Mermaid los interpreta como separadores. |

---

## 11. Pendientes del Word que afectan las secuencias

El detalle está en `docs/secuencia/README.md`. Resuélvelos antes de entregar.

1. **HU-47 (Media).** Sin ella, el docente no puede leer los comunicados aprobados (DS-19 y DS-20). Conviene subirla a Alta.
2. **HU-54 (Media).** Sin ella no existe el rechazo de trámites que mencionan HU-50 y HU-55 (DS-23 y DS-27).
3. **Saldo de egresos.** HU-22 dice que el egreso «descuenta del saldo», pero ninguna historia define de dónde sale el saldo (DS-13).
4. **Motivo de rechazo visible para Hacienda.** HU-23 lo pide, pero ninguna historia Alta crea una pantalla para consultar egresos (DS-13).
5. **Verificación del QR (DS-11).** Confirma que la página sea pública.
6. **Descarga de copias anteriores (DS-28).** Confirma si exige la contraseña de Presidente.
7. **Aviso en el portal (DS-12 y DS-27).** Define dónde lo ve el usuario.
