# Guía: diagramas de componentes con Antigravity + draw.io MCP

Esta guía complementa a `GUIA_Antigravity_drawio.md` (casos de uso). Te lleva desde el Word de historias de usuario hasta los diagramas de componentes de la Versión 1 abiertos en draw.io, usando Antigravity con el servidor MCP de draw.io.

> Antigravity y el paquete de draw.io cambian seguido. Los menús pueden variar un poco. Si algo no coincide, usa la idea general y revisa la documentación oficial.

---

## 1. Qué obtienes y cómo se conecta todo

| Qué | Dónde |
|---|---|
| 8 diagramas de componentes, uno por `.md` | `docs/componentes/00-…` a `07-…` |
| Índice, leyenda y matriz HU → CU → componentes | `docs/componentes/README.md` |
| Reglas para que la IA no invente | `GEMINI.md` (actualizado con la sección de componentes) |
| Diagramas `.drawio` (los generas con esta guía) | `diagramas/componentes/` |

La cadena completa:

```
Word (.docx) → historias Alta (.md) → casos de uso (.md) → componentes (.md + Mermaid) → Antigravity → MCP drawio → .drawio
```

Cada eslabón se apoya en el anterior. Por eso Antigravity lee **los `.md`** y no el Word directamente: el Word es la fuente, pero el texto en Markdown es lo que la IA lee sin errores.

**Solo prioridad Alta.** El Word tiene 62 historias. Las de prioridad Alta son 31 (107 PH) y dan 28 casos de uso. Los diagramas solo usan esas. Lo que es Media o Baja no aparece.

---

## 2. Cómo se pasó de los casos de uso a los componentes

Sirve para que puedas revisar o ampliar los diagramas sin depender de la IA. Son 6 reglas:

1. **Un módulo del Word = un diagrama.** Seguridad y acceso, Padrón, Aportes y finanzas, Documental, Comunicación y Trámites. Los servicios que usan varios módulos van aparte (diagrama 07).
2. **Cada caso de uso se convierte en uno o más componentes de lógica.** Se separa cuando el caso de uso tiene reglas distintas (por ejemplo, CU-08 “digitar aportes” y CU-09 “cerrar el mes”).
3. **Cada actor con pantallas propias da un componente de presentación.** La pantalla dice qué rol la usa. Los actores no se dibujan.
4. **Un `<<include>>` o un “continúa con CU-XX” se convierte en una flecha entre componentes con interfaz.** Ejemplo: CU-06 incluye CU-07 → PAD-02 usa `IBuscarDocente` de PAD-03.
5. **Lo que se guarda se convierte en un cilindro de datos.** Ejemplo: “Egresos”, “Meses cerrados”.
6. **Lo que varios módulos hacen igual se vuelve servicio.** Auditoría, avisos por correo y portal, y manejo de archivos aparecen en muchos casos de uso; por eso son SRV-01, SRV-02 y SRV-03.

Los procesos automáticos (cierre de sesión a los 15 minutos, respaldo diario) **no son actores**: son componentes (SEG-03, SEG-07). El servidor de correo es un **sistema externo**, no un actor.

---

## 3. Requisitos

1. **Antigravity** instalado, con sesión iniciada.
2. **Node.js LTS.** El servidor de draw.io se ejecuta con `npx`. Comprueba con `node -v` en una terminal.
3. **Un navegador** (Chrome, Edge o Firefox): los diagramas se abren en el editor de draw.io.
4. **Pandoc** (solo si cambias el Word): Windows `winget install JohnMacFarlane.Pandoc`; Mac `brew install pandoc`.

---

## 4. Preparar el proyecto

Si ya tienes la carpeta `aupfich-v1` de los casos de uso:

1. Copia dentro de ella lo nuevo:
   - La carpeta `docs/componentes/` completa.
   - `GUIA_Antigravity_componentes_drawio.md`.
   - `GEMINI.md` (**reemplaza** el anterior: trae todo lo de antes más la sección de componentes).
2. Crea la carpeta vacía `diagramas/componentes/`.
3. En Antigravity: **File → Open Folder** y elige `aupfich-v1` (la carpeta del proyecto, no una que la contenga). Así Antigravity encuentra `GEMINI.md`.

Si usas el ZIP completo `aupfich-v1-componentes.zip`, ya viene todo junto: descomprímelo y abre esa carpeta.

> Si tu versión de Antigravity no lee `GEMINI.md`, copia su contenido a `.agents/rules/aupfich.md` (o `.agent/rules/`), o pégalo en el panel **Customizations → Rules → + Workspace**.

---

## 5. Conectar el servidor MCP de draw.io

Se usa el servidor oficial `@drawio/mcp`. Corre en tu computadora y abre los diagramas en draw.io.

### 5.1 Agregar el servidor

Según tu versión de Antigravity:

| Versión | Dónde |
|---|---|
| **IDE** | Panel del agente → menú **…** (arriba) → **MCP Servers** → **Manage MCP Servers** → **View raw config**. |
| **App** | **Settings** (abajo a la izquierda) → **Customizations** → **Installed MCP Servers**. |
| **CLI** | Escribe `/mcp` en el panel y Enter, o edita el archivo. |

El archivo de configuración es `mcp_config.json`:

- **Global** (todos tus proyectos): `~/.gemini/config/mcp_config.json`
- **Solo este proyecto:** `<proyecto>/.agents/mcp_config.json`

El botón **View raw config** abre el correcto; no hace falta buscarlo.

### 5.2 Pegar la configuración

Mac / Linux (también está en `mcp_config.example.json`):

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

Windows, si el anterior no arranca (está en `mcp_config.windows.example.json`):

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

Si el archivo ya tiene otros servidores, **no borres nada**: agrega solo el bloque `"drawio": { … }` dentro de `mcpServers`, separado por coma. Guarda. Si no aparece, cierra y abre Antigravity.

### 5.3 Qué herramientas te da

| Herramienta | Para qué sirve |
|---|---|
| `open_drawio_mermaid` | Convierte un diagrama Mermaid en un diagrama editable de draw.io y lo abre en el navegador. |
| `open_drawio_xml` | Abre un diagrama escrito como XML de draw.io (formato `.drawio`). |
| `open_drawio_csv` | Abre un diagrama a partir de datos CSV. |
| `search_shapes` | Busca formas de draw.io por nombre (por ejemplo, “UML component”) para usarlas en el XML. |
| `list_pages`, `get_page`, `set_page` | Leen y escriben páginas dentro de un `.drawio` local. |

**Importante:** las herramientas `open_drawio_*` **no guardan archivos**; devuelven un enlace que abre draw.io en el navegador. Para tener el `.drawio` en `diagramas/componentes/` hay dos caminos (sección 7).

### 5.4 Comprobar que funciona

En el chat del agente:

```
Lista las herramientas del servidor MCP "drawio" y dime qué hace cada una.
```

Debe nombrar `open_drawio_mermaid`, `open_drawio_xml` y las demás. Luego una prueba rápida:

```
Con el MCP drawio y open_drawio_mermaid, abre este diagrama de prueba:
flowchart LR
  A["«componente» SEG-01 Autenticación"] --> B[("Cuentas, cargos y roles")]
```

Si se abre una pestaña del navegador con dos cajas unidas, la conexión funciona.

---

## 6. Conectar el Word con la IA

El Word no se edita ni se le pide nada a Antigravity directamente: se convierte a Markdown y la IA lee ese texto. Ya está hecho para tu versión actual del Word (`docs/historias/historias-alta-v1.md`), pero conviene que sepas cómo y cuándo repetirlo.

### 6.1 Cómo se conecta

1. El Word vive en `docs/fuente/AUPFICH_Historias_de_Usuario.docx`. **Solo se lee.**
2. `GEMINI.md` le dice a la IA cuáles son las fuentes de verdad y su orden: historias Alta → casos de uso → componentes.
3. Los `.md` de `docs/componentes/` enlazan cada componente con sus CU y HU. Así, cuando la IA dibuja, puede decirte de qué historia viene cada caja.

### 6.2 Comprobar que la IA entendió el alcance

Primer prompt, antes de dibujar nada:

```
Lee GEMINI.md, docs/historias/historias-alta-v1.md, docs/casos-de-uso/00-indice.md y docs/componentes/README.md.
Dime: cuántas historias Alta hay, cuántos casos de uso, cuántos diagramas de componentes y cuántos puntos de historia suman.
Después dime qué historias del Word NO están en la Versión 1.
No modifiques ningún archivo.
```

Respuesta esperada: **31 historias, 28 casos de uso, 8 diagramas, 107 PH.** Si da otros números, pídele que vuelva a leer.

### 6.3 Si cambias el Word

1. Guarda el Word nuevo en `docs/fuente/AUPFICH_Historias_de_Usuario.docx`.
2. En la terminal de la carpeta del proyecto:

```
pandoc docs/fuente/AUPFICH_Historias_de_Usuario.docx -t gfm --wrap=none -o docs/historias/historias-completas.md
```

3. Pídele a Antigravity que propague el cambio **en este orden** (cada paso depende del anterior):

```
El Word cambió y ya está convertido en docs/historias/historias-completas.md.
Paso 1: actualiza docs/historias/historias-alta-v1.md con solo las historias de prioridad Alta. Dime qué historias se agregaron, quitaron o cambiaron.
Paso 2: dime qué casos de uso de docs/casos-de-uso/ se ven afectados. No los modifiques todavía.
Paso 3: dime qué componentes de docs/componentes/ se ven afectados (por ID, por ejemplo FIN-07).
Espera mi aprobación antes de cambiar casos de uso o componentes.
```

---

## 7. Generar los diagramas

Hay dos rutas. Puedes usar la A para verlos rápido y la B para el resultado final.

| | Ruta A: desde Mermaid | Ruta B: XML de draw.io |
|---|---|---|
| Herramienta | `open_drawio_mermaid` | `open_drawio_xml` |
| Velocidad | Muy rápida | Más lenta |
| Orden de las cajas | Automático, a veces desordenado | Lo defines tú o la IA con la notación de `GEMINI.md` |
| Notación UML de componente | Cajas normales con el texto `«componente»` | Forma UML de componente |
| Guarda el `.drawio` | No: lo guardas tú desde el navegador | Sí: la IA lo escribe en `diagramas/componentes/` |
| Cuándo usarla | Primera revisión y edición manual | Entrega final |

### 7.1 Ruta A: desde Mermaid (la de cada `.md`)

Cada archivo `docs/componentes/NN-*.md` termina con su propio prompt. Es este:

```
Lee GEMINI.md y docs/componentes/01-seguridad-y-acceso.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```

Hazlos **uno por uno**, en este orden:

| Orden | Archivo | Por qué en ese orden |
|---|---|---|
| 1 | `02-padron-de-afiliados.md` | Es el más pequeño: sirve de prueba. |
| 2 | `01-seguridad-y-acceso.md` | Es la base de los demás. |
| 3 | `03-aportes-y-finanzas.md` | El más grande. |
| 4 | `04-gestion-documental.md` | |
| 5 | `05-comunicacion-institucional.md` | |
| 6 | `06-tramites-gremiales.md` | Depende de Aportes. |
| 7 | `07-servicios-transversales.md` | Cierra las flechas hacia los servicios. |
| 8 | `00-vista-general.md` | Se hace al final, cuando ya viste los módulos. |

Luego, en el navegador:

1. Revisa el diagrama y mueve lo que haga falta.
2. **File → Save as → Device**, nómbralo como el `.md` (por ejemplo `01-seguridad-y-acceso.drawio`) y guárdalo en `diagramas/componentes/`. El navegador no guarda en tu carpeta por sí solo.

### 7.2 Ruta B: XML con notación UML (entrega final)

Para que la IA escriba el `.drawio` por ti:

```
Lee GEMINI.md y docs/componentes/03-aportes-y-finanzas.md.
Dibuja el diagrama de componentes de ese archivo como XML de draw.io, siguiendo la notación de la sección "Diagramas de componentes" de GEMINI.md:
- Usa search_shapes con "UML component" para elegir la forma de los componentes.
- Tres contenedores: Capa de presentación, Capa de lógica y Datos; más un contenedor para los módulos y servicios de afuera.
- Un componente por fila de la tabla "Componentes" y una flecha por cada flecha del Mermaid, con la misma etiqueta.
- Colócalos para que no haya líneas cruzadas ni textos cortados.
Guarda el XML en diagramas/componentes/03-aportes-y-finanzas.drawio y ábrelo con open_drawio_xml.
No agregues componentes que no estén en el archivo. Al final dime cuántos componentes y cuántas flechas dibujaste.
```

Comprueba que el número que te dice la IA coincide con el del `.md` (por ejemplo, en el diagrama 03: 11 componentes propios, 5 de datos y 5 de afuera).

### 7.3 Diagrama general y servicios

Son diagramas aparte, con prompts parecidos:

```
Con el MCP drawio, abre el diagrama de docs/componentes/00-vista-general.md.
Es un diagrama con dos niveles de grupo: si alguna flecha que sale de un grupo no se importa, dímelo y la agregamos a mano.
```

### 7.4 Corregir un diagrama

```
En diagramas/componentes/03-aportes-y-finanzas.drawio hay líneas que se cruzan y textos cortados.
Reacomoda los elementos para que se lean bien, sin cambiar componentes ni flechas. Guárdalo y ábrelo de nuevo.
```

### 7.5 Revisar la cobertura (muy recomendable)

```
Compara docs/componentes/README.md (tabla de trazabilidad) con los 8 diagramas.
Dime si alguna de las 31 historias o de los 28 casos de uso no tiene componente, y si algún componente no viene de ningún caso de uso.
No modifiques nada.
```

La entrega actual ya cumple esto: las 31 historias y los 28 casos de uso están cubiertos y todos los componentes están en la matriz. El prompt sirve para repetir la comprobación después de cualquier cambio.

---

## 8. Exportar y mantener

1. **Para el informe:** en draw.io, **File → Export as → PNG** (o SVG o PDF).
2. **Para reabrir un `.drawio`:** en diagrams.net elige **Open → Device**, o instala la extensión “Draw.io Integration” en el editor de Antigravity (es compatible con VS Code) y ábrelo dentro del programa.
3. **Los `.md` son la fuente.** Si cambias un diagrama a mano en draw.io, actualiza también su `.md` (el Mermaid y la tabla), o la próxima vez que lo generes volverás a la versión anterior.

---

## 9. Problemas frecuentes

| Problema | Qué hacer |
|---|---|
| `drawio` no aparece en la lista de servidores | Revisa que el JSON sea válido (comas y llaves). Guarda, pulsa **Refresh** y reinicia Antigravity. |
| Error “`npx` no se reconoce” | Instala Node.js LTS, cierra y abre Antigravity. En Windows usa la variante con `cmd /c`. |
| El servidor arranca pero no se abre el navegador | Pide al agente que te muestre el enlace que devolvió la herramienta y ábrelo a mano. Revisa que el navegador no bloquee ventanas emergentes. |
| El primer arranque tarda mucho | `npx` descarga el paquete la primera vez. Espera unos minutos; las siguientes veces es rápido. |
| El diagrama Mermaid sale desordenado | Es normal en la Ruta A: ordena a mano o usa la Ruta B. |
| Una flecha entre grupos no se importa (diagrama 00) | Dibújala a mano en draw.io. También puedes usar la Ruta B. |
| La IA agrega componentes nuevos | Dile: “Usa solo los componentes de docs/componentes/NN-*.md. No agregues ninguno.” |
| La IA agrega actores o “Sistema” al diagrama | Dile: “Sigue GEMINI.md: en componentes no se dibujan actores y el sistema nunca es actor.” |
| La IA pone nombres de tecnologías (MySQL, React…) | Dile: “El Word no define tecnología. Quita esos nombres.” |
| Pierdes el diagrama al cerrar la pestaña | Las herramientas `open_drawio_*` no guardan. Usa **Save as → Device** o la Ruta B. |

---

## 10. Pendientes del Word que afectan los diagramas

Resuélvelos antes de entregar para que los diagramas no queden con huecos. El detalle está en `docs/componentes/README.md`.

1. **HU-47 (Media).** Sin ella, el docente no puede leer los comunicados aprobados: en V1 solo ve convocatorias en el calendario. Conviene subirla a Alta (2 PH).
2. **HU-54 (Media).** HU-50 y HU-55 hablan de trámites “Rechazados”, pero la historia que permite rechazar es Media. Conviene subirla a Alta (2 PH).
3. **Saldo de egresos.** HU-22 dice que el egreso “descuenta del saldo”, pero ninguna historia define de dónde sale el saldo.
4. **Verificación del QR.** CU-11 pide una página de verificación; confirma que sea pública (sin iniciar sesión).
5. **Auditoría sin pantalla.** HU-06 (consulta) es Media: en V1 la bitácora se llena pero no se puede ver.
6. **Contraseña olvidada (HU-05) y avisos en el portal.** HU-05 es Media; y CU-12 y CU-27 piden un aviso en el portal sin definir la pantalla.
7. **Totales del Word.** El encabezado dice 62 historias, pero HU-63 está en el cuerpo y falta en la tabla resumen. Actualiza los totales.
8. **Nombres de cargos.** El Word usa “Presidente” y “Secretario/a General”; el evaluador pidió nombres neutros por cargo. Los diagramas usan los nombres del Word.
