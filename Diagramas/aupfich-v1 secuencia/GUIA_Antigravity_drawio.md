# Guía: casos de uso y diagramas con Antigravity + draw.io MCP

Esta guía te lleva de cero hasta tener los diagramas de casos de uso de la Versión 1 dibujados en draw.io, a partir de tu Word de historias de usuario.

> Antigravity cambia con frecuencia. Los nombres de menús pueden variar un poco según tu versión. Si algo no coincide, usa la idea general y revisa la documentación oficial de Antigravity.

---

## 0. Qué vas a obtener

| Qué | Dónde queda |
|---|---|
| 28 casos de uso, uno por archivo `.md` | `docs/casos-de-uso/` |
| Las 31 historias Alta en Markdown | `docs/historias/historias-alta-v1.md` |
| Reglas para que la IA no invente nada | `GEMINI.md` (raíz del proyecto) |
| 7 diagramas `.drawio` (6 módulos + 1 general) | `diagramas/` |

**Cómo se conecta todo:** el Word es la fuente. Se convierte a Markdown, Antigravity lo lee, y con el servidor MCP de draw.io dibuja los diagramas.

```
Word (.docx) --pandoc--> .md --lee--> Antigravity --MCP drawio--> diagrama .drawio
```

---

## 1. Requisitos

1. **Antigravity** instalado, con sesión iniciada con tu cuenta de Google.
2. **Node.js (versión LTS)**. Hace falta porque el servidor de draw.io se ejecuta con `npx`. Para comprobarlo, abre una terminal y escribe `node -v`. Si muestra un número de versión, está listo.
3. **Un navegador** (Chrome, Edge o Firefox). El servidor oficial abre los diagramas en el editor de draw.io en una pestaña.
4. **Pandoc** (opcional, solo para volver a convertir el Word si lo cambias).
   - Windows: `winget install JohnMacFarlane.Pandoc`
   - Mac: `brew install pandoc`

---

## 2. Abrir la carpeta del proyecto en Antigravity

1. Descomprime `aupfich-v1.zip`.
2. En Antigravity: **File → Open Folder** y elige la carpeta `aupfich-v1`.
   - Debe ser la carpeta del proyecto, no una carpeta que la contenga. Si abres una carpeta superior, Antigravity no verá el archivo `GEMINI.md`.
3. Al abrirla, Antigravity lee `GEMINI.md` automáticamente. Ahí están los actores permitidos, la notación UML y la regla de guardar los diagramas en `diagramas/`.

Estructura:

```
aupfich-v1/
├── GEMINI.md                      <- reglas para la IA
├── GUIA_Antigravity_drawio.md     <- esta guía
├── mcp_config.example.json        <- configuración del MCP (Mac/Linux)
├── mcp_config.windows.example.json
├── docs/
│   ├── fuente/AUPFICH_Historias_de_Usuario.docx
│   ├── historias/historias-alta-v1.md
│   └── casos-de-uso/
│       ├── 00-indice.md
│       └── CU-01-...md  hasta  CU-28-...md
└── diagramas/                     <- aquí se guardan los .drawio
```

> Si tu versión de Antigravity es antigua y no lee `GEMINI.md`, crea la carpeta `.agent/rules/` (o `.agents/rules/`) y copia ahí el mismo contenido como `aupfich.md`. También puedes usar el panel de reglas del propio Antigravity (**Customizations → Rules → + Workspace**).

---

## 3. Conectar el servidor MCP de draw.io

Se usa el servidor oficial de draw.io (`@drawio/mcp`). Se ejecuta en tu computadora y abre los diagramas en el editor de draw.io.

### Paso a paso

1. En Antigravity abre el **panel del agente** (el chat de la IA).
2. En la parte superior del panel, pulsa el menú de tres puntos (**…** / "Additional options").
3. Entra a **MCP Servers → Manage MCP Servers**.
4. Pulsa **View raw config**. Se abre el archivo `mcp_config.json`.
5. Pega esta configuración (está también en `mcp_config.example.json`):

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

   - Si el archivo ya tiene otros servidores, **no borres nada**: agrega solo el bloque `"drawio": { ... }` dentro de `mcpServers`, separado por coma.
   - **En Windows**, si el servidor no arranca, usa esta variante (está en `mcp_config.windows.example.json`):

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

6. Guarda el archivo. Antigravity recarga la configuración solo. Si no aparece, cierra y vuelve a abrir Antigravity.

> El archivo `mcp_config.json` puede estar en `~/.gemini/antigravity/` o en `~/.gemini/config/`, y algunas versiones permiten uno por proyecto en `.agents/mcp_config.json`. No hace falta buscarlo: el botón **View raw config** abre el correcto.

### Comprobar que funciona

1. Revisa en **Customizations → Installed MCP Servers** (o en **Manage MCP Servers**) que `drawio` aparezca. Pulsa **Refresh** si hace falta.
2. En el chat escribe:

```
Lista las herramientas del servidor MCP "drawio" y dime qué hace cada una.
```

3. Debe responder con herramientas para abrir diagramas en el editor de draw.io (a partir de XML, CSV o Mermaid). Los nombres exactos pueden variar según la versión del paquete.
4. Prueba rápida:

```
Con el MCP drawio, dibuja un diagrama de prueba con un actor "Docente Afiliado" y un caso de uso "Iniciar sesión", y ábrelo en draw.io.
```

   Debe abrirse una pestaña del navegador con el diagrama. Si lo hace, la conexión está lista.

---

## 4. Conectar el Word con la IA

Antigravity trabaja mejor con texto que con archivos Word. Por eso el Word se usa como **fuente** y se lee en Markdown. Ya te dejé hecho `historias-alta-v1.md` con las 31 historias Alta. Solo repite este paso si cambias el Word.

1. Guarda el Word actualizado en `docs/fuente/AUPFICH_Historias_de_Usuario.docx` (reemplaza el anterior).
2. Abre una terminal en la carpeta del proyecto (en Antigravity: **Terminal → New Terminal**).
3. Convierte todo el Word a Markdown:

```
pandoc docs/fuente/AUPFICH_Historias_de_Usuario.docx -t gfm --wrap=none -o docs/historias/historias-completas.md
```

4. Pídele a Antigravity que actualice las historias Alta y los casos de uso (prompt 7 de la sección 5).

---

## 5. Prompts para generar los diagramas

Escríbelos en el chat del agente, en este orden. Cada prompt usa lo que ya hizo el anterior.

### Prompt 1: comprobar que leyó las fuentes

```
Lee GEMINI.md, docs/historias/historias-alta-v1.md y docs/casos-de-uso/00-indice.md.
Dime: cuántas historias hay, cuántos casos de uso, cuáles son los 5 actores y cuántos puntos de historia suman.
No modifiques ningún archivo.
```

Respuesta esperada: 31 historias, 28 casos de uso, 5 actores y 107 PH. Si da otros números, pídele que vuelva a leer los archivos.

### Prompt 2: revisar la trazabilidad

```
Comprueba que cada historia Alta de docs/historias/historias-alta-v1.md esté cubierta por al menos un caso de uso de docs/casos-de-uso/.
Muéstrame una tabla HU -> CU. Si falta alguna, dímelo sin crear nada.
```

### Prompt 3: un diagrama de prueba (módulo pequeño)

```
Con el MCP drawio, dibuja el diagrama de casos de uso del módulo "Padrón de afiliados" usando CU-05, CU-06 y CU-07 de docs/casos-de-uso/.
Sigue la notación de GEMINI.md: actores de palito, óvalos "CU-XX Nombre", límite "Sistema AUPFICH - Padrón de afiliados" y flechas <<include>> según 00-indice.md.
Guárdalo como diagramas/02-padron-de-afiliados.drawio y ábrelo en draw.io.
```

Revisa que:
- Aparezcan los actores correctos: Secretario/a General en CU-05 y CU-06; Secretario/a General, Secretario/a de Hacienda y Presidente en CU-07.
- CU-06 tenga flecha punteada `<<include>>` hacia CU-07.

### Prompt 4: los demás módulos (uno por uno)

```
Haz lo mismo para el módulo "Seguridad y acceso" (CU-01, CU-02, CU-03, CU-04, CU-28).
Guárdalo como diagramas/01-seguridad-y-acceso.drawio y ábrelo en draw.io.
```

Repite cambiando el módulo y el archivo:

| Módulo | Casos de uso | Archivo |
|---|---|---|
| Seguridad y acceso | CU-01, 02, 03, 04, 28 | `01-seguridad-y-acceso.drawio` |
| Padrón de afiliados | CU-05, 06, 07 | `02-padron-de-afiliados.drawio` |
| Aportes y finanzas | CU-08 al CU-13 | `03-aportes-y-finanzas.drawio` |
| Gestión documental | CU-14 al CU-17 | `04-gestion-documental.drawio` |
| Comunicación institucional | CU-18, 19, 20 | `05-comunicacion-institucional.drawio` |
| Trámites gremiales | CU-21 al CU-27 | `06-tramites-gremiales.drawio` |

> Hazlos de uno en uno. Si le pides los 7 de golpe, la calidad baja y es más difícil corregir.

### Prompt 5: diagrama general

```
Dibuja el diagrama general: los 6 módulos como paquetes dentro del límite "Sistema AUPFICH" y los 5 actores conectados a los módulos donde participan (según 00-indice.md).
Guárdalo como diagramas/00-general.drawio y ábrelo en draw.io.
```

### Prompt 6: corregir un diagrama

```
En diagramas/03-aportes-y-finanzas.drawio hay líneas que se cruzan y textos cortados. Reacomoda los elementos para que se lea bien, sin cambiar los casos de uso ni las relaciones. Guárdalo y ábrelo de nuevo.
```

### Prompt 7: actualizar todo después de cambiar el Word

```
El Word docs/fuente/AUPFICH_Historias_de_Usuario.docx cambió y ya lo convertí a docs/historias/historias-completas.md.
1) Actualiza docs/historias/historias-alta-v1.md con solo las historias de prioridad Alta.
2) Dime qué historias se agregaron, quitaron o cambiaron respecto a la versión anterior.
3) Propón los cambios necesarios en los casos de uso, pero NO los apliques hasta que yo los apruebe.
```

---

## 6. Revisar y editar en draw.io

1. El diagrama se abre en una pestaña del navegador con el editor de draw.io.
2. Edítalo a mano si hace falta (mover óvalos, corregir textos).
3. **El navegador no guarda en tu carpeta por sí solo.** Para conservar los cambios: **File → Save as → Device** y reemplaza el `.drawio` de `diagramas/`.
4. Para el informe: **File → Export as → PNG** (o PDF/SVG).
5. Para volver a abrir un `.drawio` más adelante: en draw.io (diagrams.net) elige **Open → Device**. También puedes usar la extensión "Draw.io Integration" en el editor de Antigravity, que es compatible con VS Code, para abrir los `.drawio` dentro del propio programa.

---

## 7. Problemas frecuentes

| Problema | Qué hacer |
|---|---|
| `drawio` no aparece en la lista de servidores MCP | Revisa que el JSON sea válido (comas y llaves). Guarda de nuevo, pulsa **Refresh** y reinicia Antigravity. |
| Error `npx` no se reconoce | Instala Node.js LTS, cierra y abre Antigravity. En Windows prueba la variante con `cmd /c`. |
| El servidor arranca pero no se abre el navegador | Pídele al agente que te muestre el enlace que devolvió la herramienta y ábrelo a mano. Revisa que tu navegador no bloquee ventanas emergentes. |
| El diagrama sale con elementos encimados | Usa el Prompt 6. También puedes pedir menos casos de uso por diagrama. |
| La IA agrega actores como "Sistema" o "Administrador" | Recuérdale: "Sigue GEMINI.md: solo los 5 actores permitidos; el sistema no es actor." |
| La IA inventa casos de uso nuevos | Dile: "Usa solo los casos de uso de docs/casos-de-uso/. No agregues ninguno." |
| Pierdes el diagrama al cerrar la pestaña | El agente debe guardar el `.drawio` en `diagramas/` antes de abrirlo (está en `GEMINI.md`). Si no lo hizo, pídeselo. |
| Prefieres que el MCP guarde archivos directamente | Existe otro servidor, `@next-ai-drawio/mcp-server`, que tiene la herramienta `export_diagram` para guardar `.drawio`. Se configura igual que el anterior, cambiando el nombre del paquete. Es de la comunidad, no es el oficial de draw.io. |

---

## 8. Puntos a revisar en tus historias antes de entregar

Estos puntos salieron al convertir el Word en casos de uso. Conviene resolverlos para que los diagramas no queden con huecos.

1. **Nombres de los cargos.** En tu Word usas "Presidente" y "Secretario/a General". El evaluador pidió nombres neutros por cargo ("Presidencia", "Secretaría General", "Secretaría de Hacienda"). Los casos de uso usan los nombres de tu Word. Si decides cambiarlos, pídele a Antigravity: *"Reemplaza en todos los archivos de docs/ 'Presidente' por 'Presidencia', 'Secretario/a General' por 'Secretaría General' y 'Secretario/a de Hacienda' por 'Secretaría de Hacienda', y ajusta la redacción para que siga siendo correcta."* Revisa el resultado, porque cambia el género de algunas frases.
2. **Rechazo de trámites.** HU-50 y HU-55 hablan de trámites "Rechazados", pero la historia que permite rechazar (HU-54) es Media. Con solo las Alta no hay forma de rechazar. Conviene subirla a Alta (2 PH).
3. **Restablecer contraseña (HU-05).** Es Media, así que en la Versión 1 un docente que olvide su clave no puede recuperarla desde el sistema.
4. **Correspondencia reservada.** HU-32 menciona "correspondencia interna", pero el registro de correspondencia (HU-29) es Media. En la Versión 1 la restricción solo aplica a actas y resoluciones.
5. **Historia HU-63 (copia de seguridad).** Está en el Word, pero el encabezado y el resumen siguen diciendo 62 historias y 197 PH, y no aparece en la tabla resumen. Actualiza esos totales.
6. **Referencias a historias que no son Alta.** Estas historias Alta remiten a otras que quedan fuera de la Versión 1: HU-34 (a HU-27), HU-44 (a HU-41), HU-55 (a HU-12), HU-63 (a HU-06). Cada caso de uso lo indica en su sección "Notas y dependencias".
