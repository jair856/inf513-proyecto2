# Diagrama de componentes 06: Trámites gremiales

| Campo | Detalle |
|---|---|
| **ID** | DC-06 |
| **Módulo** | Trámites gremiales |
| **Casos de uso** | CU-21, CU-22, CU-23, CU-24, CU-25, CU-26, CU-27 |
| **Historias (Alta)** | HU-48, HU-49, HU-50, HU-51, HU-52, HU-53, HU-55 |
| **Archivo draw.io** | `diagramas/componentes/06-tramites-gremiales.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra cómo el docente solicita una certificación o registra un reclamo ante la DAF, cómo la Secretaría General lo recibe y lo resuelve, y cómo el docente se entera por correo y por el portal. Reutiliza la consulta de aportes y el certificado automático del módulo de aportes.

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    TRA_P1["«componente»<br/>TRA-P1 Pantallas del docente<br/>(solicitar, reclamar, mis trámites)"]
    TRA_P2["«componente»<br/>TRA-P2 Pantallas de Secretaría General<br/>(bandeja y resolución)"]
  end

  subgraph LOG["Capa de lógica: módulo Trámites gremiales"]
    TRA_02["«componente»<br/>TRA-02 Solicitud de certificación"]
    TRA_03["«componente»<br/>TRA-03 Registro de reclamo ante la DAF"]
    TRA_01["«componente»<br/>TRA-01 Seguimiento de trámites"]
    TRA_04["«componente»<br/>TRA-04 Bandeja de trámites"]
    TRA_05["«componente»<br/>TRA-05 Resolución de certificaciones"]
    TRA_06["«componente»<br/>TRA-06 Resolución de reclamos"]
    TRA_07["«componente»<br/>TRA-07 Notificación de resolución"]
  end

  subgraph DAT["Datos"]
    TRA_D1[("Trámites<br/>número de seguimiento, tipo, estado,<br/>respuesta, meses reclamados")]
  end

  subgraph EXT["Otros módulos y servicios"]
    FIN_03["«módulo»<br/>FIN-03 Consulta de aportes"]
    FIN_04["«módulo»<br/>FIN-04 Emisión de certificado con QR"]
    AVI["«servicio»<br/>SRV-02 Avisos y notificaciones"]
    ARC["«servicio»<br/>SRV-03 Gestión de archivos"]
    PAD[("«datos de otro módulo»<br/>PAD-D1 Padrón de afiliados")]
    SEG_04["«módulo»<br/>SEG-04 Control de acceso por rol"]
  end

  TRA_P1 --> TRA_02
  TRA_P1 --> TRA_03
  TRA_P1 --> TRA_01
  TRA_P2 --> TRA_04
  TRA_P2 --> TRA_05
  TRA_P2 --> TRA_06

  TRA_02 --> TRA_D1
  TRA_03 --> TRA_D1
  TRA_01 --> TRA_D1
  TRA_04 --> TRA_D1
  TRA_05 --> TRA_D1
  TRA_06 --> TRA_D1

  TRA_04 -.->|"continúa con CU-25 o CU-26"| TRA_05
  TRA_04 -.-> TRA_06

  TRA_02 -.->|"ICertificado: sugerir certificado automático"| FIN_04
  TRA_03 -.->|"IHistorialAportes: elegir meses"| FIN_03

  TRA_05 -->|"al resolver"| TRA_07
  TRA_06 -->|"al resolver"| TRA_07
  TRA_07 -.->|"IAvisar: correo y aviso en el portal"| AVI
  TRA_07 -.->|"correo registrado del docente"| PAD

  TRA_02 -.->|"respaldo opcional"| ARC
  TRA_03 -.->|"respaldo opcional"| ARC
  TRA_05 -.->|"PDF de la certificación"| ARC

  TRA_01 -.->|"solo trámites propios"| SEG_04

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class TRA_P1,TRA_P2,TRA_01,TRA_02,TRA_03,TRA_04,TRA_05,TRA_06,TRA_07 comp;
  class TRA_D1 data;
  class FIN_03,FIN_04,AVI,ARC,PAD,SEG_04 ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre componentes o módulos; cilindro = datos; borde punteado = pertenece a otro módulo o servicio.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| TRA-P1 | Pantallas del docente | Formularios de certificación y de reclamo, y la lista “Mis trámites”. Rol: Docente Afiliado. | CU-21, 22, 23 | HU-48, 49, 50 |
| TRA-P2 | Pantallas de Secretaría General | Bandeja con filtros y pantallas para resolver. Rol: Secretario/a General. | CU-24, 25, 26 | HU-51, 52, 53 |
| TRA-01 | Seguimiento de trámites | Lista los trámites del docente (número, tipo, fecha, estado) y muestra la respuesta o el motivo. Solo los propios. | CU-23 | HU-50 |
| TRA-02 | Solicitud de certificación | Toma nombre y código de la sesión (sin opción anónima). Pide tipo y motivo, admite respaldo. Sugiere el certificado automático si solo se acreditan aportes. Genera número de seguimiento con estado “Recibido”. | CU-21 | HU-48 |
| TRA-03 | Registro de reclamo ante la DAF | Muestra el historial de aportes para elegir meses. Exige descripción, admite respaldo. Genera número de seguimiento con estado “Recibido”. | CU-22 | HU-49 |
| TRA-04 | Bandeja de trámites | Ordena por antigüedad, filtra por tipo y estado. Al abrir un trámite nuevo lo pasa a “En revisión”. | CU-24 | HU-51 |
| TRA-05 | Resolución de certificaciones | Exige el PDF adjunto y cambia el estado a “Resuelto”. | CU-25 | HU-52 |
| TRA-06 | Resolución de reclamos | Exige el resultado (corregido o no procede) y la respuesta. Cambia el estado a “Resuelto”. | CU-26 | HU-53 |
| TRA-07 | Notificación de resolución | Cuando un trámite cambia de estado, pide el correo y el aviso en el portal con número de seguimiento, tipo y nuevo estado. Si el correo falla, el aviso del portal se muestra igual. | CU-27 | HU-55 |
| TRA-D1 | Trámites | Docente, tipo, estado, número de seguimiento, motivo o descripción, meses reclamados, resultado y respuesta. | CU-21 a 27 | HU-48 a 55 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IHistorialAportes | FIN-03 | TRA-03 | Elegir los meses afectados desde el historial del docente. |
| ICertificado | FIN-04 | TRA-02 | Llevar al docente al certificado automático. |
| IAvisar | SRV-02 | TRA-07 | Enviar el correo y mostrar el aviso en el portal. |
| IGuardarArchivo | SRV-03 | TRA-02, TRA-03, TRA-05 | Guardar respaldos y el PDF de la certificación. |
| IControlAcceso | SEG-04 | TRA-01 | Mostrar solo los trámites del docente. |

## Dependencias con otros módulos

- **Entra:** ninguno.
- **Sale:** Aportes y finanzas (consulta y certificado), avisos y notificaciones, archivos, padrón (correo) y control de acceso.

## Supuestos y puntos a confirmar

1. **Rechazo de trámites.** HU-50 y HU-55 hablan de trámites “Rechazados”, pero la historia que permite rechazar (HU-54) es Media. Con solo las Alta no hay componente que rechace. Conviene subirla a Alta (2 PH).
2. **Correo del docente.** HU-55 dice que llega a la dirección del perfil, y cambiarla (HU-12) es Media. En V1 es el correo registrado en CU-05.
3. La notificación (TRA-07) se muestra como componente propio porque CU-27 es un caso de uso incluido por CU-25 y CU-26; el envío real lo hace SRV-02.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/06-tramites-gremiales.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
