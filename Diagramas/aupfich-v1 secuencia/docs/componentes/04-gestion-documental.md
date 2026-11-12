# Diagrama de componentes 04: Gestión documental

| Campo | Detalle |
|---|---|
| **ID** | DC-04 |
| **Módulo** | Gestión documental |
| **Casos de uso** | CU-14, CU-15, CU-16, CU-17 |
| **Historias (Alta)** | HU-32, HU-33, HU-34, HU-35 |
| **Archivo draw.io** | `diagramas/componentes/04-gestion-documental.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra cómo se publican actas, resoluciones y balances en un repositorio único con etiquetas, cómo Presidente reserva documentos y cómo el docente busca solo lo público. El núcleo es DOC-01: todos pasan por él para respetar la regla de visibilidad.

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    DOC_P1["«componente»<br/>DOC-P1 Pantalla de publicación<br/>(acta, resolución o balance)"]
    DOC_P2["«componente»<br/>DOC-P2 Pantalla de documentos reservados"]
    DOC_P3["«componente»<br/>DOC-P3 Buscador de documentos"]
  end

  subgraph LOG["Capa de lógica: módulo Gestión documental"]
    DOC_02["«componente»<br/>DOC-02 Publicación de actas y resoluciones"]
    DOC_03["«componente»<br/>DOC-03 Publicación de balances"]
    DOC_04["«componente»<br/>DOC-04 Restricción de documentos reservados"]
    DOC_05["«componente»<br/>DOC-05 Búsqueda de documentos públicos"]
    DOC_01["«componente»<br/>DOC-01 Repositorio documental<br/>(etiquetas y visibilidad)"]
  end

  subgraph DAT["Datos"]
    DOC_D1[("Datos de los documentos<br/>título, tipo, fecha, gestión, etiquetas,<br/>publicado, reservado, cargos habilitados")]
  end

  subgraph EXT["Otros módulos y servicios"]
    ARC["«servicio»<br/>SRV-03 Gestión de archivos"]
    AUD["«servicio»<br/>SRV-01 Auditoría"]
    SEG_04["«módulo»<br/>SEG-04 Control de acceso por rol"]
  end

  DOC_P1 -->|"acta o resolución"| DOC_02
  DOC_P1 -->|"balance"| DOC_03
  DOC_P2 --> DOC_04
  DOC_P3 --> DOC_05

  DOC_02 -->|"IRepositorio: guardar"| DOC_01
  DOC_03 -->|"IRepositorio: guardar"| DOC_01
  DOC_04 -->|"IRepositorio: marcar o liberar"| DOC_01
  DOC_05 -->|"IRepositorio: buscar solo públicos"| DOC_01
  DOC_01 --> DOC_D1

  DOC_01 -.->|"PDF"| ARC
  DOC_04 -.->|"cambio de condición"| AUD
  DOC_04 -.->|"solo Presidente"| SEG_04
  DOC_05 -.->|"rol Docente Afiliado"| SEG_04

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class DOC_P1,DOC_P2,DOC_P3,DOC_01,DOC_02,DOC_03,DOC_04,DOC_05 comp;
  class DOC_D1 data;
  class ARC,AUD,SEG_04 ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre componentes o módulos; cilindro = datos; borde punteado = pertenece a otro módulo o servicio.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| DOC-P1 | Pantalla de publicación | Formulario para subir el PDF con título, tipo, fecha, gestión y etiquetas. Paso final de confirmación. Secretario/a General (actas y resoluciones) y Secretario/a de Hacienda (balances). | CU-15, 16 | HU-33, 34 |
| DOC-P2 | Pantalla de documentos reservados | Lista de documentos y opción “Reservado” con los cargos habilitados. Solo Presidente. | CU-14 | HU-32 |
| DOC-P3 | Buscador de documentos | Búsqueda por palabra, tipo, fecha o etiqueta. Resultados del más reciente al más antiguo. Rol: Docente Afiliado. | CU-17 | HU-35 |
| DOC-01 | Repositorio documental | Repositorio único organizado con etiquetas, sin carpetas. Aplica la regla: un documento es visible para el docente solo si está publicado y no es reservado. | CU-14 a 17 | HU-32 a 35 |
| DOC-02 | Publicación de actas y resoluciones | Valida que el archivo sea PDF y que estén los campos. Publica solo tras la confirmación. | CU-15 | HU-33 |
| DOC-03 | Publicación de balances | Igual que DOC-02, con título, período y gestión. | CU-16 | HU-34 |
| DOC-04 | Restricción de documentos reservados | Marca o libera la condición de reservado. Permite habilitar cargos concretos. Solo Presidente. | CU-14 | HU-32 |
| DOC-05 | Búsqueda de documentos públicos | Filtra, ordena y devuelve solo documentos públicos, nunca los reservados. | CU-17 | HU-35 |
| DOC-D1 | Datos de los documentos | Metadatos, estado de publicación, condición de reservado y cargos habilitados. | CU-14 a 17 | HU-32 a 35 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IRepositorio | DOC-01 | DOC-02, DOC-03, DOC-04, DOC-05 | Guardar, marcar como reservado y buscar con la regla de visibilidad aplicada. |
| IGuardarArchivo | SRV-03 | DOC-01 | Guardar el PDF y validar su formato. |
| IRegistrarAuditoria | SRV-01 | DOC-04 | Registrar cada cambio de condición. |
| IControlAcceso | SEG-04 | DOC-04, DOC-05 | Limitar quién reserva y quién busca. |

## Dependencias con otros módulos

- **Entra:** ninguno.
- **Sale:** archivos, auditoría y control de acceso.

## Supuestos y puntos a confirmar

1. HU-32 habla de “correspondencia interna”, pero el registro de correspondencia (HU-29) es Media. En V1 la restricción aplica solo a actas y resoluciones.
2. HU-34 menciona exportar el balance desde un reporte económico (HU-27, Media). En V1 el balance se prepara fuera del sistema y se sube en PDF.
3. Descarga (HU-37) y lectura desde el celular (HU-36) quedan fuera. La búsqueda (CU-17) permite abrir el documento.
4. Los balances no están sujetos a la condición de reservado en las historias Alta; DOC-04 se aplica a los documentos del repositorio. Confirmar si un balance puede reservarse.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/04-gestion-documental.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
