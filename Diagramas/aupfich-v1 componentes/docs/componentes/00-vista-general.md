# Diagrama de componentes 00: Vista general del sistema

| Campo | Detalle |
|---|---|
| **ID** | DC-00 |
| **Módulo** | Todo el sistema (Versión 1) |
| **Casos de uso** | CU-01 a CU-28 |
| **Historias (Alta)** | 31 historias, 107 PH |
| **Archivo draw.io** | `diagramas/componentes/00-vista-general.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Da la foto completa: la aplicación web, los 6 módulos, los 3 servicios que comparten, los datos y el único sistema externo (el correo). Los detalles de cada módulo están en los diagramas 01 a 06 y los servicios en el 07.

## Diagrama

```mermaid
flowchart TB
  NAV["«cliente»<br/>Navegador web<br/>(computador y celular)"]

  subgraph APP["Sistema AUPFICH: aplicación web"]
    WEB["«componente»<br/>GEN-01 Aplicación web<br/>menú y pantallas según el rol"]

    subgraph MOD["Módulos de negocio (Versión 1)"]
      M1["«módulo»<br/>M1 Seguridad y acceso<br/>CU-01 a 04 y 28"]
      M2["«módulo»<br/>M2 Padrón de afiliados<br/>CU-05 a 07"]
      M3["«módulo»<br/>M3 Aportes y finanzas<br/>CU-08 a 13"]
      M4["«módulo»<br/>M4 Gestión documental<br/>CU-14 a 17"]
      M5["«módulo»<br/>M5 Comunicación institucional<br/>CU-18 a 20"]
      M6["«módulo»<br/>M6 Trámites gremiales<br/>CU-21 a 27"]
    end

    subgraph SRV["Servicios transversales"]
      AUD["«componente»<br/>SRV-01 Auditoría"]
      AVI["«componente»<br/>SRV-02 Avisos y notificaciones"]
      ARC["«componente»<br/>SRV-03 Gestión de archivos"]
    end

    subgraph DAT["Datos"]
      BD[("Base de datos")]
      ALM[("Almacén de archivos")]
    end
  end

  CORREO["«sistema externo»<br/>Servidor de correo electrónico"]

  NAV --> WEB
  WEB -->|"pantallas de cada módulo"| MOD

  M2 -.->|"IControlAcceso · ICuentas"| M1
  M3 -.->|"IControlAcceso"| M1
  M4 -.->|"IControlAcceso"| M1
  M5 -.->|"IControlAcceso"| M1
  M6 -.->|"IControlAcceso"| M1

  M3 -.->|"IBuscarDocente"| M2
  M6 -.->|"IHistorialAportes · ICertificado"| M3

  M1 -.->|"IRegistrarAuditoria"| AUD
  M3 -.->|"IRegistrarAuditoria"| AUD
  M4 -.->|"IRegistrarAuditoria"| AUD
  M5 -.->|"IRegistrarAuditoria"| AUD

  M3 -.->|"IAvisar"| AVI
  M6 -.->|"IAvisar"| AVI

  M1 -.->|"IGuardarArchivo"| ARC
  M3 -.->|"IGuardarArchivo"| ARC
  M4 -.->|"IGuardarArchivo"| ARC
  M6 -.->|"IGuardarArchivo"| ARC

  AUD --> BD
  AVI --> BD
  AVI -->|"envía correo"| CORREO
  ARC --> ALM
  MOD -->|"cada módulo guarda sus datos"| BD

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class WEB,M1,M2,M3,M4,M5,M6,AUD,AVI,ARC comp;
  class BD,ALM data;
  class NAV,CORREO ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre módulos o con un servicio (la etiqueta es la interfaz); cilindro = datos; borde punteado = fuera del sistema.

## Elementos

| ID | Elemento | Qué es | Detalle en |
|---|---|---|---|
| GEN-01 | Aplicación web | Interfaz única con menú según el rol (Docente Afiliado, Secretario/a General, Secretario/a de Hacienda, Presidente). Se adapta al celular. | 01 a 06 |
| M1 | Seguridad y acceso | Ingreso, contraseñas, sesión, cuentas por cargo, control de acceso por rol y copias de seguridad. | 01 |
| M2 | Padrón de afiliados | Registro, estado de afiliación y búsqueda de docentes. | 02 |
| M3 | Aportes y finanzas | Planilla DAF, cierre de mes, aportes del docente, certificado con QR y egresos. | 03 |
| M4 | Gestión documental | Actas, resoluciones y balances en un repositorio único; documentos reservados. | 04 |
| M5 | Comunicación institucional | Comunicados y convocatorias con aprobación; calendario. | 05 |
| M6 | Trámites gremiales | Certificaciones y reclamos ante la DAF, con seguimiento y notificación. | 06 |
| SRV-01 | Auditoría | Bitácora de eventos. | 07 |
| SRV-02 | Avisos y notificaciones | Avisos en el portal y correo. | 07 |
| SRV-03 | Gestión de archivos | Validación y guardado de PDF e imágenes. | 07 |
| Datos | Base de datos y almacén de archivos | Datos de todos los módulos y archivos. | 01 a 07 |
| Externo | Servidor de correo electrónico | Entrega los correos de HU-55. No es un actor. | 07 |

## Dependencias entre módulos

| Origen | Destino | Interfaz | Caso de uso que la origina |
|---|---|---|---|
| M2, M3, M4, M5, M6 | M1 | IControlAcceso | CU-01 (rol y menú) |
| M2 | M1 | ICuentas | CU-05 crea la cuenta del docente |
| M3 | M2 | IBuscarDocente | CU-08 incluye CU-07 |
| M6 | M3 | IHistorialAportes | CU-22 incluye CU-10 |
| M6 | M3 | ICertificado | CU-21 sugiere CU-11 |
| M1, M3, M4, M5 | SRV-01 | IRegistrarAuditoria | CU-01, 04, 08, 13, 14, 19, 28 |
| M3, M6 | SRV-02 | IAvisar | CU-12 y CU-27 |
| M1, M3, M4, M6 | SRV-03 | IGuardarArchivo | CU-12, 15, 16, 21, 22, 25, 28 |

## Decisiones y puntos a confirmar

1. **Arquitectura lógica.** El Word no define tecnología (lenguaje, base de datos, servidor). Los diagramas muestran componentes lógicos; los nombres de tecnologías se agregan cuando el equipo las decida.
2. **La DAF no está conectada.** La planilla es impresa y la digita la Secretaría de Hacienda (CU-08). No hay integración con un sistema de la DAF.
3. **El correo es un sistema externo.** El sistema nunca es actor. El servidor de correo no es una persona que use el sistema, por eso aparece como elemento externo y no como actor.
4. **Auditoría sin pantalla.** En V1 la bitácora se llena, pero no se consulta (HU-06 es Media).
5. **Pendientes que afectan los diagramas** (detalle en cada archivo):
   - HU-47 (Media): sin ella el docente no puede leer los comunicados aprobados.
   - HU-54 (Media): sin ella no existe el rechazo de trámites que mencionan HU-50 y HU-55.
   - HU-05 (Media): sin ella no se puede restablecer una contraseña olvidada.
   - Origen del saldo de egresos y verificación pública del QR: confirmar.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/00-vista-general.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Si alguna flecha que sale de un grupo (por ejemplo, de «Módulos de negocio» a «Base de datos») no se importa, dímelo en vez de inventar otra.
```
