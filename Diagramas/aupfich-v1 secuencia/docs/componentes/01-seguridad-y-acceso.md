# Diagrama de componentes 01: Seguridad y acceso

| Campo | Detalle |
|---|---|
| **ID** | DC-01 |
| **Módulo** | Seguridad y acceso |
| **Casos de uso** | CU-01, CU-02, CU-03, CU-04, CU-28 |
| **Historias (Alta)** | HU-01, HU-02, HU-03, HU-04, HU-63 |
| **Archivo draw.io** | `diagramas/componentes/01-seguridad-y-acceso.drawio` |
| **Versión** | 1 (prioridad Alta) |

## Propósito

Muestra qué piezas del sistema permiten ingresar, cuidar la sesión, crear cuentas por cargo y respaldar la información. Es el módulo base: todos los demás módulos le piden validar el rol (SEG-04).

## Diagrama

```mermaid
flowchart TB
  subgraph PRES["Capa de presentación"]
    SEG_P1["«componente»<br/>SEG-P1 Pantalla de acceso<br/>(inicio de sesión y cambio de contraseña)"]
    SEG_P2["«componente»<br/>SEG-P2 Panel Usuarios y roles"]
    SEG_P3["«componente»<br/>SEG-P3 Panel Copia de seguridad"]
  end

  subgraph LOG["Capa de lógica: módulo Seguridad y acceso"]
    SEG_01["«componente»<br/>SEG-01 Autenticación"]
    SEG_02["«componente»<br/>SEG-02 Gestión de contraseñas"]
    SEG_03["«componente»<br/>SEG-03 Control de sesión"]
    SEG_04["«componente»<br/>SEG-04 Control de acceso por rol"]
    SEG_05["«componente»<br/>SEG-05 Gestión de cuentas y roles"]
    SEG_06["«componente»<br/>SEG-06 Gestión de copias de seguridad"]
    SEG_07["«componente»<br/>SEG-07 Planificador de respaldo automático"]
  end

  subgraph DAT["Datos"]
    SEG_D1[("Cuentas, cargos y roles")]
    SEG_D2[("Historial de copias de seguridad")]
    SEG_D3[("Almacén de copias .zip / .sql")]
  end

  subgraph CON["Módulos que usan este módulo"]
    PAD["«módulo»<br/>PAD-01 Registro de afiliados"]
    TODOS["«módulos»<br/>Todos los demás módulos"]
  end

  subgraph EXT["Servicios"]
    AUD["«servicio»<br/>SRV-01 Auditoría"]
  end

  SEG_P1 -->|"ingresar"| SEG_01
  SEG_P1 -->|"cambiar contraseña"| SEG_02
  SEG_P2 -->|"crear cuenta / reasignar rol"| SEG_05
  SEG_P3 -->|"generar, descargar, ver historial"| SEG_06

  SEG_01 -.->|"primer ingreso: exige cambio"| SEG_02
  SEG_03 -.->|"cierra sesión a los 15 min"| SEG_01
  SEG_03 -.->|"redirige al inicio de sesión"| SEG_P1
  SEG_01 -->|"rol del usuario"| SEG_04

  SEG_01 --> SEG_D1
  SEG_02 --> SEG_D1
  SEG_04 --> SEG_D1
  SEG_05 --> SEG_D1

  SEG_06 -.->|"confirma contraseña de Presidente"| SEG_01
  SEG_07 -.->|"ejecuta respaldo diario"| SEG_06
  SEG_06 --> SEG_D2
  SEG_06 --> SEG_D3

  SEG_01 -.->|"ingreso exitoso o fallido"| AUD
  SEG_05 -.->|"alta de cuenta y cambio de rol"| AUD
  SEG_06 -.->|"copia, descarga o error"| AUD

  PAD -.->|"ICuentas: crear cuenta de Docente Afiliado"| SEG_05
  TODOS -.->|"IControlAcceso"| SEG_04

  classDef comp fill:#ffffff,stroke:#000000,stroke-width:1.5px,color:#000000;
  classDef data fill:#eeeeee,stroke:#000000,color:#000000;
  classDef ext fill:#ffffff,stroke:#000000,stroke-dasharray:5 3,color:#000000;
  class SEG_P1,SEG_P2,SEG_P3,SEG_01,SEG_02,SEG_03,SEG_04,SEG_05,SEG_06,SEG_07 comp;
  class SEG_D1,SEG_D2,SEG_D3 data;
  class AUD,PAD,TODOS ext;
```

Leyenda: línea continua = el componente usa directamente al otro; línea punteada = dependencia entre componentes o módulos (la etiqueta es la interfaz o lo que se pide); cilindro = datos; borde punteado = pertenece a otro módulo.

## Componentes

| ID | Componente | Responsabilidad | CU | HU |
|---|---|---|---|---|
| SEG-P1 | Pantalla de acceso | Formulario de ingreso y de cambio de contraseña. Redirige al cambio obligatorio en el primer ingreso. | CU-01, CU-02 | HU-01, HU-02 |
| SEG-P2 | Panel Usuarios y roles | Pantalla de Presidente para crear cuentas de cargo y reasignar roles. | CU-04 | HU-04 |
| SEG-P3 | Panel Copia de seguridad | Pantalla de Presidente: copia manual, alcance, contraseña, descarga e historial. | CU-28 | HU-63 |
| SEG-01 | Autenticación | Valida usuario y contraseña. Si falla, muestra un error sin decir cuál dato falló. Detecta el primer ingreso. | CU-01 | HU-01 |
| SEG-02 | Gestión de contraseñas | Valida la contraseña actual, que las dos nuevas coincidan y que la nueva sea distinta de la temporal. Invalida la anterior. | CU-02 | HU-02 |
| SEG-03 | Control de sesión | Mide la inactividad, cierra la sesión a los 15 minutos y redirige al inicio de sesión. | CU-03 | HU-03 |
| SEG-04 | Control de acceso por rol | Arma el menú según el rol y niega cualquier acción fuera del rol. Lo usan todos los módulos. | CU-01 | HU-01 |
| SEG-05 | Gestión de cuentas y roles | Crea la cuenta de un cargo con contraseña temporal. Asigna o reasigna el rol al cargo y conserva el historial. Solo Presidente. | CU-04 | HU-04 |
| SEG-06 | Gestión de copias de seguridad | Genera copias manuales (diario, mensual, semestral, anual o por gestión) tras pedir la contraseña. Nombra el archivo, permite descargarlo y guarda el historial. | CU-28 | HU-63 |
| SEG-07 | Planificador de respaldo automático | Proceso programado que dispara la copia diaria (por ejemplo a las 00:00) sin interrumpir el sistema. No es un actor. | CU-28 | HU-63 |
| SEG-D1 | Cuentas, cargos y roles | Cuentas, contraseñas (guardadas de forma segura), cargo y rol asignado. | CU-01, 02, 04 | HU-01, 02, 04 |
| SEG-D2 | Historial de copias | Fecha y hora, tipo, período, tamaño, estado y responsable. | CU-28 | HU-63 |
| SEG-D3 | Almacén de copias | Archivos comprimidos `.zip` / `.sql` generados. | CU-28 | HU-63 |

## Interfaces

| Interfaz | La ofrece | La usan | Para qué |
|---|---|---|---|
| IControlAcceso | SEG-04 | Todos los módulos | Preguntar si el rol puede hacer la acción y obtener el menú. |
| ICuentas | SEG-05 | PAD-01 (CU-05) | Crear la cuenta del Docente Afiliado con contraseña temporal. |
| IAutenticar | SEG-01 | SEG-06 | Volver a validar la contraseña de Presidente antes de una copia manual. |
| IRegistrarAuditoria | SRV-01 | SEG-01, SEG-05, SEG-06, SEG-07 | Dejar el evento en la bitácora (ver diagrama 07). |

## Dependencias con otros módulos

- **Entra:** todos los módulos llaman a SEG-04. Padrón (CU-05) llama a SEG-05.
- **Sale:** auditoría (SRV-01).

## Supuestos y puntos a confirmar

1. La historia HU-63 remite a HU-06 (consulta de auditoría), que es Media. En V1 los eventos se registran, pero la pantalla para consultarlos queda fuera.
2. Restablecer contraseña (HU-05) es Media: en V1 un docente que olvide su clave no puede recuperarla desde el sistema.
3. La forma de guardar las contraseñas y el medio donde se guardan las copias se deciden en el diseño técnico; el Word no los define.

## Prompt para Antigravity

```
Lee GEMINI.md y docs/componentes/01-seguridad-y-acceso.md.
Con el MCP drawio, abre el diagrama Mermaid de la sección "Diagrama" usando la herramienta open_drawio_mermaid.
No cambies, agregues ni quites componentes ni flechas. Después dime si algo quedó cortado o encimado.
```
