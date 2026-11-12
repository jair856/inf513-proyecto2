# Diagrama de componentes 02: Padrón de afiliados

| Campo | Detalle |
|---|---|
| **ID** | DC-02 |
| **Módulo** | Padrón de afiliados |
| **Casos de uso** | CU-05, CU-06, CU-07 |
| **Historias (Alta)** | HU-07, HU-08, HU-10 |
| **Archivo draw.io** | `diagramas/componentes/02-padron-de-afiliados.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra cómo se registra un docente, cómo cambia su estado de afiliación y cómo lo encuentran la Secretaría General, la Secretaría de Hacienda y Presidente. La búsqueda (PAD-03) es la pieza compartida: la usan CU-06 y el módulo de aportes.

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    PAD_P1["«componente»<br/>PAD-P1 Pantallas del padrón<br/>(nuevo afiliado, cambio de estado)"]
    PAD_P2["«componente»<br/>PAD-P2 Buscador de docentes<br/>(autocompletado)"]
  end

  subgraph LOG["Capa de lógica: módulo Padrón de afiliados"]
    PAD_01["«componente»<br/>PAD-01 Registro de afiliados"]
    PAD_02["«componente»<br/>PAD-02 Estado de afiliación"]
    PAD_03["«componente»<br/>PAD-03 Búsqueda de docentes"]
  end

  subgraph DAT["Datos"]
    PAD_D1[("Padrón de afiliados")]
    PAD_D2[("Historial de estado de afiliación")]
  end

  subgraph CON["Módulo que usa este módulo"]
    FIN_01["«módulo»<br/>FIN-01 Planilla mensual DAF"]
  end

  subgraph EXT["Otros módulos"]
    SEG_05["«módulo»<br/>SEG-05 Gestión de cuentas y roles"]
    SEG_04["«módulo»<br/>SEG-04 Control de acceso por rol"]
  end

  PAD_P1 -->|"registrar docente"| PAD_01
  PAD_P1 -->|"cambiar estado"| PAD_02
  PAD_P2 -->|"escribir nombre, apellido o CI"| PAD_03

  PAD_02 -.->|"IBuscarDocente: elegir docente"| PAD_03
  PAD_01 --> PAD_D1
  PAD_02 --> PAD_D1
  PAD_02 --> PAD_D2
  PAD_03 --> PAD_D1

  PAD_01 -.->|"ICuentas: cuenta con rol Docente Afiliado"| SEG_05
  PAD_03 -.->|"IControlAcceso: niega al Docente Afiliado"| SEG_04
  FIN_01 -.->|"IBuscarDocente"| PAD_03

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class PAD_P1,PAD_P2,PAD_01,PAD_02,PAD_03 comp;
  class PAD_D1,PAD_D2 data;
  class SEG_05,SEG_04,FIN_01 ext;
```

Leyenda: línea continua = uso directo; línea punteada = dependencia entre componentes o módulos; cilindro = datos; borde punteado = pertenece a otro módulo.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| PAD-P1 | Pantallas del padrón | Formulario de nuevo afiliado y pantalla de cambio de estado (con confirmación). Rol: Secretario/a General. | CU-05, CU-06 | HU-07, HU-08 |
| PAD-P2 | Buscador de docentes | Cuadro de búsqueda con sugerencias desde el tercer carácter. Lo usan Secretario/a General, Secretario/a de Hacienda y Presidente. | CU-07 | HU-10 |
| PAD-01 | Registro de afiliados | Valida los campos obligatorios (nombres, apellidos, CI, código, carrera, celular, dirección, correo). Impide duplicar CI o código. Guarda al docente como “Activo” y pide crear su cuenta. | CU-05 | HU-07 |
| PAD-02 | Estado de afiliación | Cambia entre Activo e Inactivo con confirmación. Guarda fecha, estado anterior, nuevo estado y responsable. | CU-06 | HU-08 |
| PAD-03 | Búsqueda de docentes | Busca por nombre, apellido o CI desde el tercer carácter. Niega el uso al Docente Afiliado. | CU-07 | HU-10 |
| PAD-D1 | Padrón de afiliados | Datos personales, código de docente, carrera, contacto y estado actual. | CU-05, 06, 07 | HU-07, 08, 10 |
| PAD-D2 | Historial de estado | Un registro por cada cambio de estado. | CU-06 | HU-08 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IBuscarDocente | PAD-03 | PAD-02 (CU-06), FIN-01 (CU-08) | Elegir un docente. Devuelve el docente seleccionado. |
| ICuentas | SEG-05 | PAD-01 | Crear la cuenta del Docente Afiliado con contraseña temporal. |
| IControlAcceso | SEG-04 | PAD-03 | Negar la búsqueda al Docente Afiliado. |

## Dependencias con otros módulos

- **Entra:** Aportes y finanzas (CU-08) usa IBuscarDocente.
- **Sale:** Seguridad y acceso (crear cuenta y validar rol).
- **Datos que otros módulos leen:** el correo registrado (CU-05) lo usa Trámites gremiales para avisar al docente.

## Supuestos y puntos a confirmar

1. Las historias Alta de este módulo no piden auditoría; HU-08 guarda su propio historial de cambios, por eso no se dibuja flecha a SRV-01.
2. El Docente Afiliado “solo ve su propio perfil” (HU-10), pero no hay una historia Alta que cree esa pantalla. Actualizar datos propios (HU-12) es Media.
3. Alta y baja de interinos (HU-09), filtro del padrón (HU-11) e historial de datos (HU-13) son Media y quedan fuera.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/02-padron-de-afiliados.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
