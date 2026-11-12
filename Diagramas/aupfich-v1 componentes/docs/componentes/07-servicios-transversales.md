# Diagrama de componentes 07: Servicios transversales

| Campo | Detalle |
|---|---|
| **ID** | DC-07 |
| **Módulo** | Servicios que usan varios módulos |
| **Casos de uso** | CU-01, 04, 08, 12, 13, 14, 15, 16, 19, 21, 22, 25, 27, 28 (como usuarios del servicio) |
| **Historias (Alta)** | HU-01, 04, 14, 20, 22, 23, 32, 44, 45, 48, 49, 52, 55, 63 |
| **Archivo draw.io** | `diagramas/componentes/07-servicios-transversales.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra los tres servicios que varios módulos comparten: auditoría, avisos y notificaciones, y gestión de archivos. Así los diagramas de cada módulo solo dibujan la flecha hacia el servicio y no repiten cómo funciona por dentro. El control de acceso por rol (SEG-04) también es transversal, pero se define en el diagrama 01.

## Diagrama

```mermaid
flowchart LR
  subgraph USO["Módulos que usan los servicios"]
    SEG["«módulo»<br/>Seguridad y acceso"]
    FIN["«módulo»<br/>Aportes y finanzas"]
    DOC["«módulo»<br/>Gestión documental"]
    COM["«módulo»<br/>Comunicación institucional"]
    TRA["«módulo»<br/>Trámites gremiales"]
  end

  subgraph SRV["Servicios transversales"]
    AUD["«componente»<br/>SRV-01 Auditoría<br/>(registro de eventos)"]
    AVI["«componente»<br/>SRV-02 Avisos y notificaciones"]
    ARC["«componente»<br/>SRV-03 Gestión de archivos"]
  end

  subgraph DAT["Datos"]
    SRV_D1[("Bitácora de auditoría")]
    SRV_D2[("Avisos del portal")]
    SRV_D3[("Almacén de archivos")]
  end

  CORREO["«sistema externo»<br/>Servidor de correo electrónico"]

  SEG -.->|"IRegistrarAuditoria<br/>ingresos, cuentas, copias"| AUD
  FIN -.->|"IRegistrarAuditoria<br/>aportes y egresos"| AUD
  DOC -.->|"IRegistrarAuditoria<br/>documentos reservados"| AUD
  COM -.->|"IRegistrarAuditoria<br/>aprobación de avisos"| AUD

  FIN -.->|"IAvisar<br/>solicitud de egreso"| AVI
  TRA -.->|"IAvisar<br/>trámite resuelto"| AVI

  FIN -.->|"IGuardarArchivo<br/>comprobantes"| ARC
  DOC -.->|"IGuardarArchivo<br/>PDF de documentos"| ARC
  TRA -.->|"IGuardarArchivo<br/>respaldos y certificaciones"| ARC
  SEG -.->|"IGuardarArchivo<br/>copias de seguridad"| ARC

  AUD --> SRV_D1
  AVI --> SRV_D2
  AVI -->|"envía correo"| CORREO
  ARC --> SRV_D3

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class AUD,AVI,ARC comp;
  class SRV_D1,SRV_D2,SRV_D3 data;
  class SEG,FIN,DOC,COM,TRA,CORREO ext;
```

Leyenda: línea continua = uso directo; línea punteada = un módulo usa un servicio (la etiqueta es la interfaz y el motivo); cilindro = datos; borde punteado = módulo o sistema externo.

## Componentes

| ID | Componente | Responsabilidad | Lo usan | HU |
|---|---|---|---|---|
| SRV-01 | Auditoría | Guarda cada evento con fecha, usuario o cargo responsable y acción (por ejemplo, ingreso exitoso o fallido, decisión sobre un egreso). | SEG, FIN, DOC, COM | HU-01, 04, 14, 22, 23, 32, 44, 45, 63 |
| SRV-02 | Avisos y notificaciones | Muestra avisos en el portal (por ejemplo, a Presidente o al docente) y envía correos. Si el correo falla, el aviso del portal se mantiene. | FIN, TRA | HU-20, 55 |
| SRV-03 | Gestión de archivos | Valida el tipo de archivo (PDF o imagen), lo guarda y permite descargarlo. | FIN, DOC, TRA, SEG | HU-20, 33, 34, 48, 49, 52, 63 |
| SRV-D1 | Bitácora de auditoría | Eventos registrados. | — | — |
| SRV-D2 | Avisos del portal | Avisos que se muestran en el portal a cada usuario. | — | — |
| SRV-D3 | Almacén de archivos | Comprobantes, PDF, respaldos y copias de seguridad. | — | — |
| Externo | Servidor de correo electrónico | Entrega los correos al docente. Es un sistema externo, no un actor. | SRV-02 | HU-55 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IRegistrarAuditoria | SRV-01 | SEG-01, SEG-05, SEG-06, SEG-07, FIN-01, FIN-07, DOC-04, COM-02 | Registrar un evento en la bitácora. |
| IAvisar | SRV-02 | FIN-06, TRA-07 | Crear un aviso en el portal y, si corresponde, enviar un correo. |
| IGuardarArchivo | SRV-03 | FIN-06, DOC-01, TRA-02, TRA-03, TRA-05, SEG-06 | Validar y guardar un archivo. |

## Supuestos y puntos a confirmar

1. **Auditoría sin pantalla.** Muchas historias Alta registran eventos en auditoría, pero la consulta de auditoría (HU-06) es Media. En V1 la bitácora se llena y no se puede ver desde el sistema.
2. **Un solo servicio de archivos.** Se dibuja uno compartido para no repetir el almacenamiento en cada módulo. Si el equipo decide separar los respaldos del resto, SEG-06 pasa a usar un almacén propio.
3. **Correo.** El Word no indica qué servicio de correo se usará. Se dibuja como sistema externo genérico.
4. **Avisos en el portal.** CU-12 y CU-27 piden un aviso visible en el portal. Ninguna historia Alta define la pantalla donde se lee (ni una campana ni una bandeja), así que se modela como parte de SRV-02. Confirmar dónde lo verá el usuario.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/07-servicios-transversales.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
