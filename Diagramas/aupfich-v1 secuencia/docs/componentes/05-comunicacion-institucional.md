# Diagrama de componentes 05: Comunicación institucional

| Campo | Detalle |
|---|---|
| **ID** | DC-05 |
| **Módulo** | Comunicación institucional |
| **Casos de uso** | CU-18, CU-19, CU-20 |
| **Historias (Alta)** | HU-38, HU-39, HU-44, HU-45, HU-46 |
| **Archivo draw.io** | `diagramas/componentes/05-comunicacion-institucional.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra el recorrido de un aviso: la Secretaría General lo redacta, Presidente lo aprueba o lo devuelve, y las convocatorias aprobadas aparecen en el calendario del docente. Ningún aviso se publica sin la aprobación de Presidente (RN-04).

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    COM_P1["«componente»<br/>COM-P1 Pantalla de redacción<br/>(comunicado o convocatoria)"]
    COM_P2["«componente»<br/>COM-P2 Pantalla de avisos pendientes<br/>(aprobar o devolver)"]
    COM_P3["«componente»<br/>COM-P3 Calendario institucional<br/>(vista mensual, adaptable al celular)"]
  end

  subgraph LOG["Capa de lógica: módulo Comunicación institucional"]
    COM_01["«componente»<br/>COM-01 Redacción de avisos"]
    COM_02["«componente»<br/>COM-02 Aprobación de avisos"]
    COM_03["«componente»<br/>COM-03 Calendario institucional"]
  end

  subgraph DAT["Datos"]
    COM_D1[("Avisos<br/>tipo, contenido, estado, observación")]
  end

  subgraph EXT["Servicios"]
    AUD["«servicio»<br/>SRV-01 Auditoría"]
    SEG_04["«módulo»<br/>SEG-04 Control de acceso por rol"]
  end

  COM_P1 -->|"guardar borrador / enviar a aprobación"| COM_01
  COM_P2 -->|"aprobar / devolver con observación"| COM_02
  COM_P3 -->|"elegir fecha"| COM_03

  COM_01 --> COM_D1
  COM_02 --> COM_D1
  COM_02 -.->|"INotificarAprobada: convocatoria"| COM_03
  COM_03 -->|"solo convocatorias aprobadas"| COM_D1

  COM_02 -.->|"decisión"| AUD
  COM_02 -.->|"solo Presidente"| SEG_04
  COM_01 -.->|"solo Secretario/a General"| SEG_04

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class COM_P1,COM_P2,COM_P3,COM_01,COM_02,COM_03 comp;
  class COM_D1 data;
  class AUD,SEG_04 ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre componentes o módulos; cilindro = datos; borde punteado = pertenece a otro módulo o servicio.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| COM-P1 | Pantalla de redacción | Formulario de comunicado (título y contenido) o de convocatoria (fecha, hora, lugar y orden del día). Rol: Secretario/a General. | CU-18 | HU-38, 39 |
| COM-P2 | Pantalla de avisos pendientes | Lista de avisos pendientes, vista del contenido y botones Aprobar y Devolver. Rol: Presidente. | CU-19 | HU-44, 45 |
| COM-P3 | Calendario institucional | Vista mensual con las convocatorias aprobadas. Al elegir una fecha muestra hora, lugar y orden del día. Rol: Docente Afiliado. | CU-20 | HU-46 |
| COM-01 | Redacción de avisos | Valida los campos obligatorios, permite guardar un comunicado como borrador y lo envía a aprobación (“Pendiente de aprobación”, sin publicar). Permite corregir un aviso devuelto. | CU-18 | HU-38, 39 |
| COM-02 | Aprobación de avisos | Aprueba (publica de inmediato) o devuelve con observación obligatoria. El aviso devuelto no se publica hasta ser aprobado. Solo Presidente. | CU-19 | HU-44, 45 |
| COM-03 | Calendario institucional | Entrega al calendario las convocatorias aprobadas, mes por mes. | CU-20 | HU-46 |
| COM-D1 | Avisos | Tipo, contenido, fecha, hora, lugar, orden del día, estado y observación. | CU-18 a 20 | HU-38 a 46 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| INotificarAprobada | COM-03 | COM-02 | Hacer aparecer la convocatoria aprobada en el calendario. |
| IRegistrarAuditoria | SRV-01 | COM-02 | Registrar la decisión de Presidente. |
| IControlAcceso | SEG-04 | COM-01, COM-02, COM-03 | Limitar cada pantalla a su rol. |

## Dependencias con otros módulos

- **Entra:** ninguno.
- **Sale:** auditoría y control de acceso.

## Supuestos y puntos a confirmar

1. **Comunicados sin pantalla de lectura.** En V1 un comunicado aprobado queda “publicado”, pero ninguna historia Alta crea la pantalla donde el docente lo lea: el calendario muestra solo convocatorias y el historial de comunicados (HU-47) es Media. Conviene subir HU-47 a Alta o aceptar que en V1 los comunicados se difundan por otro medio.
2. HU-44 menciona avisos programados (HU-41, Baja) y eventos (HU-40, Media). En V1 la publicación es inmediata y el calendario solo muestra convocatorias.
3. El diagrama no incluye envío por correo de los avisos: ninguna historia Alta lo pide.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/05-comunicacion-institucional.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
